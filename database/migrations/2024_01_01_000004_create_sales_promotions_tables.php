<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SIMM - Ventas, Promociones, Paquetes, Afiliaciones
 */
class CreateSalesPromotionsTables extends Migration
{
    public function up()
    {
        // -------------------------------------------------------
        // VENTAS
        // -------------------------------------------------------
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')->constrained('contacts')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // consultor
            $table->string('sale_number', 50)->nullable()->unique();
            $table->date('sale_date');
            $table->enum('price_type', ['normal', 'cliente', 'consultor'])->default('cliente');
            $table->enum('delivery_type', ['delivery', 'motorizado', 'recojo', 'otro'])->default('recojo');
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->decimal('total_vp', 10, 2)->default(0);
            $table->decimal('total_vc', 10, 2)->default(0);
            $table->enum('status', ['pendiente', 'completada', 'cancelada'])->default('completada');
            $table->text('observations')->nullable();
            $table->string('delivery_address', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['contact_id', 'sale_date']);
            $table->index(['user_id', 'sale_date']);
        });

        // -------------------------------------------------------
        // ITEMS DE VENTA
        // -------------------------------------------------------
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sales')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->decimal('quantity', 8, 2)->default(1);
            $table->decimal('unit_price', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->decimal('vp', 8, 2)->default(0);
            $table->decimal('vc', 8, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // -------------------------------------------------------
        // CATEGORÍAS DE PROMOCIONES
        // -------------------------------------------------------
        Schema::create('promotion_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->timestamps();
        });

        // -------------------------------------------------------
        // PROMOCIONES Y PAQUETES
        // -------------------------------------------------------
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('promotion_categories')->onDelete('set null');
            $table->string('name', 200);
            $table->enum('type', ['promocion_cliente', 'promocion_consultor', 'paquete_afiliacion', 'otro'])->default('otro');
            $table->text('description')->nullable();
            $table->text('conditions')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('min_vp_required', 10, 2)->default(0);
            $table->decimal('vc_associated', 10, 2)->default(0);
            $table->decimal('special_price', 10, 2)->nullable();
            $table->decimal('vp', 10, 2)->default(0);
            $table->decimal('vc', 10, 2)->default(0);
            $table->boolean('active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // -------------------------------------------------------
        // PRODUCTOS EN PROMOCIÓN
        // -------------------------------------------------------
        Schema::create('promotion_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promotion_id')->constrained('promotions')->onDelete('cascade');
            $table->foreignId('product_id')->nullable()->constrained('products')->onDelete('set null');
            $table->decimal('quantity', 8, 2)->default(1);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // -------------------------------------------------------
        // AFILIACIONES
        // -------------------------------------------------------
        Schema::create('affiliations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')->constrained('contacts')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // consultor
            $table->foreignId('promotion_id')->nullable()->constrained('promotions')->onDelete('set null');
            $table->enum('affiliation_type', ['cliente', 'consultor'])->default('cliente');
            $table->date('affiliation_date');
            $table->decimal('vp', 10, 2)->default(0);
            $table->decimal('vc', 10, 2)->default(0);
            $table->enum('status', ['activa', 'inactiva', 'cancelada'])->default('activa');
            $table->text('observations')->nullable();
            $table->string('immunotec_id', 100)->nullable(); // ID en sistema Immunotec
            $table->timestamps();

            $table->index(['contact_id']);
            $table->index(['user_id', 'affiliation_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('affiliations');
        Schema::dropIfExists('promotion_items');
        Schema::dropIfExists('promotions');
        Schema::dropIfExists('promotion_categories');
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
    }
}
