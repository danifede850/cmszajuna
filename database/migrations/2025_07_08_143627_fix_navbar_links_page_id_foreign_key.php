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
        Schema::table('navbar_links', function (Blueprint $table) {
            // Primero eliminar la restricción existente
            $table->dropForeign(['page_id']);
            
            // Crear la nueva restricción con cascade para que cuando se elimine 
            // una página, también se eliminen automáticamente sus enlaces de navegación
            $table->foreign('page_id')->references('id')->on('pages')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('navbar_links', function (Blueprint $table) {
            // Volver a la restricción anterior si es necesario hacer rollback
            $table->dropForeign(['page_id']);
            $table->foreign('page_id')->references('id')->on('pages')->onDelete('set null');
        });
    }
};
