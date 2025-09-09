<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Esta migración documenta los nuevos tipos de acción agregados al sistema de historial:
     * - status_changed: Cambios de estado de páginas (publicada/borrador)
     * - page_updated: Actualizaciones de metadatos de páginas (nombre, slug, página principal)
     * - element_added, element_edited, element_deleted, element_moved, element_copied: Actividades granulares de elementos
     */
    public function up(): void
    {
        // No se requieren cambios en la estructura de la tabla
        // Los nuevos tipos de acción son compatibles con el campo string existente
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No se requieren cambios para revertir
    }
};
