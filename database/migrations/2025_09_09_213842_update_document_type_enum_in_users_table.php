<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Primero, eliminar la restricción unique si existe
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('unique_document');
        });

        // Actualizar los valores existentes a los nuevos formatos
        DB::table('users')->where('document_type', 'cedula')->update(['document_type' => 'CC']);
        DB::table('users')->where('document_type', 'tarjeta_identidad')->update(['document_type' => 'TI']);
        DB::table('users')->where('document_type', 'cedula_extranjeria')->update(['document_type' => 'CE']);
        DB::table('users')->where('document_type', 'pasaporte')->update(['document_type' => 'PEP']);

        // Eliminar la columna document_type
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('document_type');
        });

        // Agregar la nueva columna document_type con los nuevos valores
        Schema::table('users', function (Blueprint $table) {
            $table->enum('document_type', ['CC', 'TI', 'CE', 'PEP', 'PPT'])
                  ->nullable()
                  ->after('email')
                  ->comment('Tipo de documento de identidad');
        });

        // Recrear la restricción unique
        Schema::table('users', function (Blueprint $table) {
            $table->unique(['document_type', 'document_number'], 'unique_document');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Eliminar la restricción unique
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('unique_document');
        });

        // Revertir los valores a los formatos antiguos
        DB::table('users')->where('document_type', 'CC')->update(['document_type' => 'cedula']);
        DB::table('users')->where('document_type', 'TI')->update(['document_type' => 'tarjeta_identidad']);
        DB::table('users')->where('document_type', 'CE')->update(['document_type' => 'cedula_extranjeria']);
        DB::table('users')->where('document_type', 'PEP')->update(['document_type' => 'pasaporte']);
        DB::table('users')->where('document_type', 'PPT')->update(['document_type' => null]);

        // Eliminar la columna document_type
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('document_type');
        });

        // Agregar la columna document_type con los valores antiguos
        Schema::table('users', function (Blueprint $table) {
            $table->enum('document_type', ['cedula', 'cedula_extranjeria', 'pasaporte', 'tarjeta_identidad'])
                  ->nullable()
                  ->after('email')
                  ->comment('Tipo de documento de identidad');
        });

        // Recrear la restricción unique
        Schema::table('users', function (Blueprint $table) {
            $table->unique(['document_type', 'document_number'], 'unique_document');
        });
    }
};
