<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class ResetDocumentTypeMigration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migration:reset-document-type {--force : Force the operation without confirmation}';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Reset the document_type migration to fix enum values';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->option('force') && !$this->confirm('This will modify the users table structure. Do you want to continue?')) {
            $this->info('Operation cancelled.');
            return 0;
        }

        $this->info('Starting document_type migration reset...');

        try {
            // Verificar si la tabla users existe
            if (!Schema::hasTable('users')) {
                $this->error('Users table does not exist!');
                return 1;
            }

            // Verificar la estructura actual
            $this->info('Checking current table structure...');
            
            // Obtener información de la columna document_type
            $columns = DB::select("PRAGMA table_info(users)");
            $documentTypeColumn = collect($columns)->firstWhere('name', 'document_type');
            
            if (!$documentTypeColumn) {
                $this->error('document_type column does not exist!');
                return 1;
            }

            $this->info("Current document_type column type: {$documentTypeColumn->type}");

            // Verificar si hay datos en la tabla
            $userCount = DB::table('users')->count();
            $this->info("Found {$userCount} users in the table.");

            if ($userCount > 0) {
                // Mostrar los tipos de documento actuales
                $currentTypes = DB::table('users')
                    ->select('document_type')
                    ->whereNotNull('document_type')
                    ->groupBy('document_type')
                    ->pluck('document_type');
                
                $this->info('Current document types in use: ' . $currentTypes->implode(', '));
            }

            // Realizar la migración
            $this->info('Updating document_type values...');

            // Primero, actualizar los valores existentes
            $updates = [
                'cedula' => 'CC',
                'tarjeta_identidad' => 'TI',
                'cedula_extranjeria' => 'CE',
                'pasaporte' => 'PEP'
            ];

            foreach ($updates as $old => $new) {
                $affected = DB::table('users')
                    ->where('document_type', $old)
                    ->update(['document_type' => $new]);
                
                if ($affected > 0) {
                    $this->info("Updated {$affected} records from '{$old}' to '{$new}'");
                }
            }

            // Para SQLite, necesitamos recrear la tabla
            if (DB::getDriverName() === 'sqlite') {
                $this->info('Recreating table for SQLite...');
                $this->recreateUsersTableForSQLite();
            } else {
                $this->info('Modifying column for other database engines...');
                // Para otros motores, modificar la columna directamente
                Schema::table('users', function (Blueprint $table) {
                    $table->enum('document_type', ['CC', 'TI', 'CE', 'PEP', 'PPT'])
                          ->nullable()
                          ->change();
                });
            }

            // Marcar la migración como ejecutada si no está marcada
            $migrationName = '2025_09_09_213842_update_document_type_enum_in_users_table';
            $migrationExists = DB::table('migrations')
                ->where('migration', $migrationName)
                ->exists();

            if (!$migrationExists) {
                DB::table('migrations')->insert([
                    'migration' => $migrationName,
                    'batch' => DB::table('migrations')->max('batch') + 1
                ]);
                $this->info('Migration marked as executed in migrations table.');
            }

            $this->info('Document type migration reset completed successfully!');
            
            // Mostrar el estado final
            $finalTypes = DB::table('users')
                ->select('document_type')
                ->whereNotNull('document_type')
                ->groupBy('document_type')
                ->pluck('document_type');
            
            $this->info('Final document types: ' . $finalTypes->implode(', '));

            return 0;

        } catch (\Exception $e) {
            $this->error('Error during migration reset: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
            return 1;
        }
    }

    private function recreateUsersTableForSQLite(): void
    {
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

        // Copiar datos de la tabla original a la temporal
        DB::statement('INSERT INTO users_temp (id, name, email, document_type, document_number, phone, email_verified_at, password, remember_token, created_at, updated_at) 
                      SELECT id, name, email, document_type, document_number, phone, email_verified_at, password, remember_token, created_at, updated_at 
                      FROM users');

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
            $this->warn('Could not create unique index: ' . $e->getMessage());
        }
    }
}