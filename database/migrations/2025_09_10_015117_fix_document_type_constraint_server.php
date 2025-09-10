<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Esta migración es un respaldo para servidores donde la migración principal falla
     */
    public function up(): void
    {
        // Solo ejecutar si la migración principal no se aplicó correctamente
        if (!$this->hasCorrectDocumentTypeStructure()) {
            $this->fixDocumentTypeStructure();
        }
    }

    private function hasCorrectDocumentTypeStructure(): bool
    {
        try {
            // Intentar crear un usuario de prueba con los nuevos valores
            $testId = DB::table('users')->insertGetId([
                'name' => 'migration_test_' . time(),
                'email' => 'migration_test_' . time() . '@example.com',
                'document_type' => 'CC',
                'document_number' => '12345678',
                'password' => bcrypt('test'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            // Si llegamos aquí, la estructura es correcta
            DB::table('users')->where('id', $testId)->delete();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function fixDocumentTypeStructure(): void
    {
        // Obtener todos los usuarios
        $users = DB::table('users')->get();
        
        // Crear nueva tabla con estructura correcta
        Schema::create('users_fixed', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->enum('document_type', ['CC', 'TI', 'CE', 'PEP', 'PPT'])
                  ->nullable()
                  ->comment('Tipo de documento de identidad');
            $table->string('document_number')->nullable();
            $table->string('phone')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        // Migrar datos con conversión
        foreach ($users as $user) {
            $newDocumentType = match($user->document_type ?? '') {
                'cedula' => 'CC',
                'tarjeta_identidad' => 'TI', 
                'cedula_extranjeria' => 'CE',
                'pasaporte' => 'PEP',
                'CC', 'TI', 'CE', 'PEP', 'PPT' => $user->document_type,
                default => null
            };

            DB::table('users_fixed')->insert([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'document_type' => $newDocumentType,
                'document_number' => $user->document_number,
                'phone' => $user->phone,
                'email_verified_at' => $user->email_verified_at,
                'password' => $user->password,
                'remember_token' => $user->remember_token,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ]);
        }

        // Reemplazar tabla original
        Schema::drop('users');
        Schema::rename('users_fixed', 'users');

        // Crear índice único
        try {
            Schema::table('users', function (Blueprint $table) {
                $table->unique(['document_type', 'document_number'], 'unique_document');
            });
        } catch (\Exception $e) {
            // Si falla, continuar
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No hacer nada en el rollback para evitar problemas
    }
};
