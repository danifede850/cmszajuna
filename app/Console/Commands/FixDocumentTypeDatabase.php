<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class FixDocumentTypeDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:document-type {--force : Force the operation without confirmation}';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Fix document_type database constraint issue by recreating the table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->option('force') && !$this->confirm('This will recreate the users table. BACKUP YOUR DATA FIRST! Continue?')) {
            $this->info('Operation cancelled.');
            return 0;
        }

        $this->info('Starting document_type database fix...');

        try {
            // Verificar si hay usuarios
            $users = DB::table('users')->get();
            $this->info("Found {$users->count()} users to migrate.");

            if ($users->count() > 0) {
                $this->info('Current users data:');
                foreach ($users as $user) {
                    $this->line("- {$user->name} ({$user->email}) - document_type: {$user->document_type}");
                }
            }

            // Crear tabla temporal con la nueva estructura
            $this->info('Creating temporary table with new structure...');
            Schema::create('users_new', function (Blueprint $table) {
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
            $this->info('Migrating user data with value conversion...');
            foreach ($users as $user) {
                // Convertir valores antiguos a nuevos
                $newDocumentType = match($user->document_type) {
                    'cedula' => 'CC',
                    'tarjeta_identidad' => 'TI',
                    'cedula_extranjeria' => 'CE',
                    'pasaporte' => 'PEP',
                    default => $user->document_type
                };

                DB::table('users_new')->insert([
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

                $this->line("Migrated: {$user->name} - {$user->document_type} → {$newDocumentType}");
            }

            // Eliminar tabla original
            $this->info('Dropping original users table...');
            Schema::drop('users');

            // Renombrar tabla temporal
            $this->info('Renaming temporary table to users...');
            Schema::rename('users_new', 'users');

            // Crear índice único
            $this->info('Creating unique index...');
            try {
                Schema::table('users', function (Blueprint $table) {
                    $table->unique(['document_type', 'document_number'], 'unique_document');
                });
                $this->info('Unique index created successfully.');
            } catch (\Exception $e) {
                $this->warn('Could not create unique index: ' . $e->getMessage());
            }

            // Marcar migraciones como ejecutadas
            $this->info('Updating migration status...');
            
            // Marcar la migración problemática como ejecutada
            $migrationName = '2025_09_09_213842_update_document_type_enum_in_users_table';
            $migrationExists = DB::table('migrations')
                ->where('migration', $migrationName)
                ->exists();

            if (!$migrationExists) {
                DB::table('migrations')->insert([
                    'migration' => $migrationName,
                    'batch' => DB::table('migrations')->max('batch') + 1
                ]);
                $this->info('Migration marked as executed.');
            }

            $this->info('✅ Document type database fix completed successfully!');
            
            // Mostrar estado final
            $finalUsers = DB::table('users')->get();
            $this->info('Final user data:');
            foreach ($finalUsers as $user) {
                $this->line("- {$user->name} ({$user->email}) - document_type: {$user->document_type}");
            }

            $this->info('✅ You can now register users with the new document types: CC, TI, CE, PEP, PPT');

            return 0;

        } catch (\Exception $e) {
            $this->error('❌ Error during database fix: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
            
            // Limpiar tabla temporal si existe
            if (Schema::hasTable('users_new')) {
                Schema::drop('users_new');
                $this->info('Cleaned up temporary table.');
            }
            
            return 1;
        }
    }
}
