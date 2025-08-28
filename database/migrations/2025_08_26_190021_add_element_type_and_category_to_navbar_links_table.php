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
            // Tipo de elemento: 'section' o 'element'
            if (!Schema::hasColumn('navbar_links', 'element_type')) {
                $table->enum('element_type', ['section', 'element'])->default('element')->after('name');
            }
            
            // Categoría: 'title' o 'button'
            if (!Schema::hasColumn('navbar_links', 'category')) {
                $table->enum('category', ['title', 'button'])->default('button')->after('element_type');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('navbar_links', function (Blueprint $table) {
            $table->dropColumn(['element_type', 'category']);
        });
    }
};
