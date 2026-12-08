<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('solent_stock_suppliers')) {
            Schema::create('solent_stock_suppliers', function (Blueprint $table): void {
                $table->id();
                $table->string('name', 120)->unique();
                $table->string('phone', 32)->nullable();
                $table->timestamps();
            });
        }

        Schema::create('solent_stock_receipts', function (Blueprint $table): void {
            $table->unsignedBigInteger('stock_movement_id')->primary();
            $table->foreign('stock_movement_id')->references('id')->on('solent_stock_movements')->restrictOnDelete();
            $table->foreignId('stock_supplier_id')->nullable()->constrained('solent_stock_suppliers')->restrictOnDelete();
            $table->string('receipt_reference', 80)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solent_stock_receipts');
        Schema::dropIfExists('solent_stock_suppliers');
    }
};
