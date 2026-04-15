<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SIMM - Módulo de Protocolos
 * Estructura: Protocolo → Fases → Items (mañana/tarde/noche × producto × cantidad)
 */
class CreateProtocolsTable extends Migration
{
    public function up()
    {
        // -------------------------------------------------------
        // PROTOCOLOS BASE
        // -------------------------------------------------------
        Schema::create('protocols', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->string('objective', 255)->nullable();
            $table->text('description')->nullable();
            $table->text('observations')->nullable();
            $table->boolean('active')->default(true);
            $table->boolean('is_template')->default(true); // true = base, false = personalizado
            $table->foreignId('base_protocol_id')->nullable()->constrained('protocols')->onDelete('set null');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });

        // -------------------------------------------------------
        // FASES DEL PROTOCOLO
        // -------------------------------------------------------
        Schema::create('protocol_phases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('protocol_id')->constrained('protocols')->onDelete('cascade');
            $table->string('name', 100);            // Ej: "Fase Inicial", "Mantenimiento"
            $table->integer('day_from');             // Día de inicio de la fase
            $table->integer('day_to')->nullable();   // Día de fin (null = indefinido)
            $table->text('notes')->nullable();
            $table->tinyInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // -------------------------------------------------------
        // ITEMS DE CADA FASE (mañana / tarde / noche)
        // -------------------------------------------------------
        Schema::create('protocol_phase_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('phase_id')->constrained('protocol_phases')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->enum('time_slot', ['manana', 'tarde', 'noche']); // franja horaria
            $table->decimal('quantity', 8, 2);                        // cantidad exacta
            $table->string('unit', 50);                               // sobre, cápsula, ml, etc.
            $table->text('instructions')->nullable();                 // instrucciones específicas
            $table->tinyInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['phase_id', 'time_slot']);
        });

        // -------------------------------------------------------
        // ASIGNACIÓN DE PROTOCOLOS A CONTACTOS
        // -------------------------------------------------------
        Schema::create('contact_protocols', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')->constrained('contacts')->onDelete('cascade');
            $table->foreignId('protocol_id')->constrained('protocols')->onDelete('cascade');
            $table->foreignId('assigned_by')->constrained('users')->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->enum('status', ['activo', 'completado', 'pausado', 'cancelado'])->default('activo');
            $table->text('notes')->nullable();
            $table->boolean('is_customized')->default(false); // tiene personalización
            $table->timestamps();

            $table->index(['contact_id', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('contact_protocols');
        Schema::dropIfExists('protocol_phase_items');
        Schema::dropIfExists('protocol_phases');
        Schema::dropIfExists('protocols');
    }
}
