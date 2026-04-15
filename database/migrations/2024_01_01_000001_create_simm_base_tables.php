<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SIMM - Migración base: tablas de catálogos, usuarios extendidos, contactos
 */
class CreateSimmBaseTables extends Migration
{
    public function up()
    {
        // -------------------------------------------------------
        // CATÁLOGO: TIPOS DE CONTACTO
        // -------------------------------------------------------
        Schema::create('contact_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('color', 20)->default('#6c757d');
            $table->tinyInteger('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // -------------------------------------------------------
        // CATÁLOGO: ESTADOS COMERCIALES
        // -------------------------------------------------------
        Schema::create('contact_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('color', 20)->default('#6c757d');
            $table->string('icon', 50)->nullable();
            $table->tinyInteger('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // -------------------------------------------------------
        // CATÁLOGO: NIVELES DE INTERÉS
        // -------------------------------------------------------
        Schema::create('interest_levels', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->string('slug', 50)->unique();
            $table->string('color', 20)->default('#6c757d');
            $table->string('icon', 50)->nullable();
            $table->tinyInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // -------------------------------------------------------
        // CATÁLOGO: CATEGORÍAS DE PROBLEMAS DE SALUD
        // -------------------------------------------------------
        Schema::create('health_condition_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('icon', 50)->nullable();
            $table->tinyInteger('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // -------------------------------------------------------
        // CATÁLOGO: PROBLEMAS DE SALUD
        // -------------------------------------------------------
        Schema::create('health_conditions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('health_condition_categories')->onDelete('cascade');
            $table->string('name', 150);
            $table->string('slug', 150)->unique();
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // -------------------------------------------------------
        // CATÁLOGO: CATEGORÍAS DE PRODUCTOS
        // -------------------------------------------------------
        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('color', 20)->default('#0d6efd');
            $table->tinyInteger('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // -------------------------------------------------------
        // PRODUCTOS
        // -------------------------------------------------------
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('product_categories')->onDelete('set null');
            $table->string('name', 200);
            $table->string('sku', 50)->nullable()->unique();
            $table->text('description')->nullable();
            $table->text('benefits_summary')->nullable();        // Resumen de beneficios
            $table->text('whatsapp_text')->nullable();           // Texto listo para compartir
            $table->string('presentation', 100)->nullable();     // Ej: Caja, Frasco
            $table->integer('units_per_package')->default(1);    // Unidades por envase
            $table->string('unit_type', 50)->default('unidad');  // sobre, cápsula, ml, etc.
            $table->decimal('price_normal', 10, 2)->default(0);
            $table->decimal('price_client', 10, 2)->default(0);  // 25% descuento
            $table->decimal('price_consultant', 10, 2)->default(0); // 30% descuento
            $table->decimal('vp', 8, 2)->default(0);             // Valor de Puntos
            $table->decimal('vc', 8, 2)->default(0);             // Volumen de Calificación
            $table->string('sanitary_registry', 100)->nullable(); // Registro sanitario
            $table->string('image', 255)->nullable();
            $table->boolean('active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_categories');
        Schema::dropIfExists('health_conditions');
        Schema::dropIfExists('health_condition_categories');
        Schema::dropIfExists('interest_levels');
        Schema::dropIfExists('contact_statuses');
        Schema::dropIfExists('contact_types');
    }
}
