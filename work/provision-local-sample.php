<?php

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Support\Tenancy\TenantContext;
use App\Support\Tenancy\TenantDemoDatabase;
use Illuminate\Support\Facades\DB;

$real = DB::connection();
if (! app()->environment('local') || $real->getDriverName() !== 'mysql'
    || ! in_array($real->getConfig('host'), ['127.0.0.1', 'localhost', '::1'], true)) {
    throw new RuntimeException('This helper only prepares an isolated preview on local MySQL.');
}
$context = TenantContext::local('solent.test', $real->getDatabaseName());
$service = app(TenantDemoDatabase::class);
$target = $service->databaseName($context);
$quote = function ($name) {
    if (! preg_match('/^[a-zA-Z0-9_]{1,64}$/D', $name)) throw new RuntimeException('Invalid identifier.');
    return '`'.$name.'`';
};
$baseline = function () use ($real, $quote, $context) {
    $tables = array_map(fn ($table) => $quote($context->database).'.'.$quote($table), ['cases','jobs','clients','invoices','payments','users']);
    return hash('sha256', json_encode($real->select('CHECKSUM TABLE '.implode(',', $tables).' EXTENDED')));
};
if (! in_array('--apply', $argv, true)) {
    echo json_encode(['preview'=>$target, 'ready'=>$service->isReady($context), 'changesMade'=>false]);
    exit;
}
$before = $baseline();
if ($service->isReady($context) && ! in_array('--recent', $argv, true)) {
    echo json_encode(['ready'=>true, 'changesMade'=>false]);
    exit;
}
$exists = $real->selectOne('SELECT SCHEMA_NAME FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = ?', [$target]);
$configuration = $real->getConfig();
$configuration['url'] = null;
$configuration['database'] = $target;
unset($configuration['read'], $configuration['write'], $configuration['name']);
config(['database.connections.local_sample_setup'=>$configuration]);
if (! $exists) {
    $real->statement('CREATE DATABASE '.$quote($target).' CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    DB::connection('local_sample_setup')->statement('CREATE TABLE local_sample_setup_identity (tenant_uuid VARCHAR(191), real_database VARCHAR(191))');
    DB::connection('local_sample_setup')->table('local_sample_setup_identity')->insert(['tenant_uuid'=>$context->uuid,'real_database'=>$context->database]);
}
$sample = DB::connection('local_sample_setup');
$owner = $sample->table('local_sample_setup_identity')->first();
if (! $owner || $owner->tenant_uuid !== $context->uuid || $owner->real_database !== $context->database) {
    throw new RuntimeException('Existing database was not created for this local preview; refusing changes.');
}
// Reuse table definitions only. No real records, uploads, credentials or sessions are copied.
$tables = $real->select('SELECT TABLE_NAME AS name FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_TYPE = ?', [$context->database, 'BASE TABLE']);
foreach ($tables as $table) {
    $sample->statement('CREATE TABLE IF NOT EXISTS '.$quote($table->name).' LIKE '.$quote($context->database).'.'.$quote($table->name));
}
$originalConnection = DB::getDefaultConnection();
$originalDemoDatabase = config('domain_context.demo.database');
// Older local schemas predate doctor portal usernames; seed identifiers live only here.
if (! Illuminate\Support\Facades\Schema::connection('local_sample_setup')->hasColumn('clients', 'username')) {
    Illuminate\Support\Facades\Schema::connection('local_sample_setup')->table('clients', function ($table) {
        $table->string('username')->nullable()->unique();
    });
}
try {
    DB::setDefaultConnection('local_sample_setup');
    config(['domain_context.demo.database'=>$target]);
    foreach ([
        '2026_05_16_000001_seed_demo_foundation_data.php'=>'SeedDemoFoundationData',
        '2026_05_30_001800_seed_demo_doctors_and_clinical_cases.php'=>'SeedDemoDoctorsAndClinicalCases',
        '2026_07_19_000001_expand_demo_clinical_dataset.php'=>'ExpandDemoClinicalDataset',
    ] as $file=>$class) {
        require_once database_path('migrations/'.$file);
        (new $class())->up();
    }
    if (in_array('--recent', $argv, true)) {
        // The existing synthetic-activity command must use the already-verified local server.
        config(['database.connections.local_sample_template'=>$real->getConfig(), 'tenancy.tenant_connection_template'=>'local_sample_template']);
        // This command compares the normal default database against its separate demo connection.
        DB::setDefaultConnection($originalConnection);
        try {
            $exit = Illuminate\Support\Facades\Artisan::call('demo:data', ['--apply'=>true]);
        } finally {
            DB::setDefaultConnection('local_sample_setup');
        }
        if ($exit !== 0) throw new RuntimeException(Illuminate\Support\Facades\Artisan::output());
    }
    if (! $sample->table('cases')->exists()) throw new RuntimeException('Synthetic sample generation did not populate cases.');
    $sample->statement('CREATE TABLE IF NOT EXISTS '.$quote(TenantDemoDatabase::MARKER).' (tenant_uuid VARCHAR(191), real_database VARCHAR(191), prepared_at TIMESTAMP)');
    $sample->table(TenantDemoDatabase::MARKER)->updateOrInsert(['tenant_uuid'=>$context->uuid], ['real_database'=>$context->database,'prepared_at'=>now()]);
} finally {
    DB::setDefaultConnection($originalConnection);
    config(['domain_context.demo.database'=>$originalDemoDatabase]);
}
$after = $baseline();
if ($before !== $after) throw new RuntimeException('Real-data checksum changed during local setup.');
echo json_encode(['ready'=>$service->isReady($context),'sampleCases'=>$sample->table('cases')->count(),'sampleDoctors'=>$sample->table('clients')->count(),'realRecordsUnchanged'=>true], JSON_PRETTY_PRINT);
