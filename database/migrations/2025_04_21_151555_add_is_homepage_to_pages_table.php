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
        Schema::table('pages', function (Blueprint $table) {
            // Añadir columna booleana para marcar la página principal
            $table->boolean('is_homepage')->after('slug')->default(false)->index(); // Indexar puede ayudar a buscar la página principal
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // Eliminar la columna al revertir
            $table->dropColumn('is_homepage');
        });
    }
};
