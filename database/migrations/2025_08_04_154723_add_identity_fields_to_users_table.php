<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('document_type', ['cedula', 'cedula_extranjeria', 'pasaporte', 'tarjeta_identidad'])
                  ->nullable()
                  ->after('email')
                  ->comment('Tipo de documento de identidad');
            
            $table->string('document_number', 20)
                  ->nullable()
                  ->after('document_type')
                  ->comment('Número de documento de identidad');
            
            $table->string('phone', 15)
                  ->nullable()
                  ->after('document_number')
                  ->comment('Número de teléfono');
            
            // Índice único para documento (si se proporciona)
            $table->unique(['document_type', 'document_number'], 'unique_document');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('unique_document');
            $table->dropColumn(['document_type', 'document_number', 'phone']);
        });
    }
};
