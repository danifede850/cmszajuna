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
        // Verificar si la migración ya fue aplicada manualmente
        $hasNewEnum = $this->hasNewEnumValues();
        if ($hasNewEnum) {
            // Si ya tiene los nuevos valores, no hacer nada
            return;
        }

        // Para SQLite necesitamos un enfoque diferente
        if (DB::getDriverName() === 'sqlite') {
            $this->handleSQLiteUpdate();
        } else {
            $this->handleOtherDatabaseUpdate();
        }
    }

    private function hasNewEnumValues(): bool
    {
        try {
            // Intentar insertar y eliminar un registro de prueba con los nuevos valores
            $testId = DB::table('users')->insertGetId([
                'name' => 'test_migration_check',
                'email' => 'test_migration_' . time() . '@example.com',
                'document_type' => 'CC',
                'document_number' => '12345678',
                'password' => 'test',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            // Si llegamos aquí, los nuevos valores ya están soportados
            DB::table('users')->where('id', $testId)->delete();
            return true;
        } catch (\Exception $e) {
            // Si falla, significa que necesitamos hacer la migración
            return false;
        }
    }

    private function handleSQLiteUpdate(): void
    {
        try {
            // Eliminar restricción unique si existe
            try {
                Schema::table('users', function (Blueprint $table) {
                    $table->dropUnique('unique_document');
                });
            } catch (\Exception $e) {
                // Si no existe la restricción, continuamos
            }

            // Para SQLite, recreamos la tabla completa
            $this->recreateUsersTableForSQLite();
        } catch (\Exception $e) {
            // Si falla, intentar con el comando personalizado
            throw new \Exception("SQLite migration failed. Please run: php artisan fix:document-type --force");
        }
    }

    private function handleOtherDatabaseUpdate(): void
    {
        // Eliminar restricción unique
        try {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique('unique_document');
            });
        } catch (\Exception $e) {
            // Si no existe, continuamos
        }

        // Actualizar los valores existentes a los nuevos formatos
        DB::table('users')->where('document_type', 'cedula')->update(['document_type' => 'CC']);
        DB::table('users')->where('document_type', 'tarjeta_identidad')->update(['document_type' => 'TI']);
        DB::table('users')->where('document_type', 'cedula_extranjeria')->update(['document_type' => 'CE']);
        DB::table('users')->where('document_type', 'pasaporte')->update(['document_type' => 'PEP']);

        // Modificar la columna para el nuevo enum
        Schema::table('users', function (Blueprint $table) {
            $table->enum('document_type', ['CC', 'TI', 'CE', 'PEP', 'PPT'])
                  ->nullable()
                  ->change()
                  ->comment('Tipo de documento de identidad');
        });

        // Recrear la restricción unique
        try {
            Schema::table('users', function (Blueprint $table) {
                $table->unique(['document_type', 'document_number'], 'unique_document');
            });
        } catch (\Exception $e) {
            // Si ya existe, continuamos
        }
    }

    private function recreateUsersTableForSQLite(): void
    {
        // Obtener todos los usuarios existentes
        $users = DB::table('users')->get();

        // Crear tabla temporal con la nueva estructura
        Schema::create('users_temp', function (Blueprint $table) {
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

        // Migrar datos con conversión de valores
        foreach ($users as $user) {
            // Convertir valores antiguos a nuevos
            $newDocumentType = match($user->document_type ?? '') {
                'cedula' => 'CC',
                'tarjeta_identidad' => 'TI',
                'cedula_extranjeria' => 'CE',
                'pasaporte' => 'PEP',
                'CC', 'TI', 'CE', 'PEP', 'PPT' => $user->document_type, // Ya son valores nuevos
                default => null
            };

            DB::table('users_temp')->insert([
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

        // Eliminar tabla original
        Schema::drop('users');

        // Renombrar tabla temporal
        Schema::rename('users_temp', 'users');

        // Crear el índice único después de recrear la tabla
        try {
            Schema::table('users', function (Blueprint $table) {
                $table->unique(['document_type', 'document_number'], 'unique_document');
            });
        } catch (\Exception $e) {
            // Si falla, continuar sin el índice
        }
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
