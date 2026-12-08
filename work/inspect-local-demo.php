<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$db = Illuminate\Support\Facades\DB::connection();
$context = App\Support\Tenancy\TenantContext::local('solent.test', $db->getDatabaseName());
$service = app(App\Support\Tenancy\TenantDemoDatabase::class);
$schemas = $db->select("SELECT SCHEMA_NAME AS name FROM information_schema.SCHEMATA WHERE SCHEMA_NAME LIKE '%demo%' OR SCHEMA_NAME LIKE 'solent_preview_%'");
echo json_encode(['environment'=>app()->environment(),'localServer'=>in_array($db->getConfig('host'), ['localhost','127.0.0.1','::1']), 'realDatabase'=>$context->database,'previewDatabase'=>$service->databaseName($context),'ready'=>$service->isReady($context),'sampleTemplateConfigured'=>(bool)config('domain_context.demo.database'),'candidateSchemas'=>array_column($schemas,'name')], JSON_PRETTY_PRINT);
