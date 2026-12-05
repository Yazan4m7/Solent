<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cases', function (Blueprint $table): void {
            $table->string('clinic_name', 160)->nullable();
            $table->string('patient_file_number', 80)->nullable();
            $table->date('received_on')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('cases', function (Blueprint $table): void {
            $table->dropColumn(['clinic_name', 'patient_file_number', 'received_on']);
        });
    }
};
