<?php

use App\Modules\Stock\StockAccess;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $permission = DB::table('permissions')->find(StockAccess::MANAGE_PERMISSION);
        if ($permission && $permission->name !== StockAccess::MANAGE_PERMISSION_NAME) {
            throw new RuntimeException('Permission 134 is already in use in this workspace.');
        }

        if (! Schema::hasTable('solent_stock_materials')) {
            Schema::create('solent_stock_materials', function (Blueprint $table): void {
                $table->id();
                $table->string('code', 40)->unique();
                $table->string('name', 120);
                $table->string('unit', 24);
                $table->unsignedBigInteger('quantity')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('solent_stock_movements')) {
            Schema::create('solent_stock_movements', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('stock_material_id')->constrained('solent_stock_materials')->restrictOnDelete();
                $table->unsignedBigInteger('user_id');
                $table->string('type', 10);
                $table->unsignedBigInteger('quantity');
                $table->string('notes', 500)->nullable();
                $table->uuid('request_id');
                $table->timestamp('created_at');
                $table->unique(['stock_material_id', 'request_id']);
            });
        }

        DB::table('permissions')->updateOrInsert(['id' => StockAccess::MANAGE_PERMISSION], [
            'name' => StockAccess::MANAGE_PERMISSION_NAME,
            'deleted_at' => null,
            'created_at' => $permission->created_at ?? now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('user_permissions')->where('permission_id', StockAccess::MANAGE_PERMISSION)->delete();
        DB::table('permissions')->where('id', StockAccess::MANAGE_PERMISSION)
            ->where('name', StockAccess::MANAGE_PERMISSION_NAME)->delete();
        Schema::dropIfExists('solent_stock_movements');
        Schema::dropIfExists('solent_stock_materials');
    }
};
