<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SIMM - Tabla de contactos (prospectos, clientes, afiliados)
 */
class CreateContactsTable extends Migration
{
    public function up()
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();

            // Datos personales
            $table->string('first_name', 100);
            $table->string('last_name', 100)->nullable();
            $table->string('dni', 20)->nullable()->index();
            $table->string('phone', 20)->nullable()->index();
            $table->string('email', 150)->nullable();
            $table->date('birth_date')->nullable();
            $table->tinyInteger('age')->nullable();
            $table->enum('gender', ['M', 'F', 'otro'])->nullable();

            // Ubicación
            $table->string('country', 100)->default('Perú');
            $table->string('city', 100)->nullable();
            $table->string('district', 100)->nullable();
            $table->string('address', 255)->nullable();

            // Clasificación comercial
            $table->foreignId('contact_type_id')->nullable()->constrained('contact_types')->onDelete('set null');
            $table->foreignId('contact_status_id')->nullable()->constrained('contact_statuses')->onDelete('set null');
            $table->foreignId('interest_level_id')->nullable()->constrained('interest_levels')->onDelete('set null');

            // Historial de compras / afiliación
            $table->boolean('has_bought_before')->default(false);
            $table->boolean('has_used_products_before')->default(false);
            $table->boolean('is_client_affiliate')->default(false);
            $table->boolean('is_consultant_affiliate')->default(false);

            // Fechas clave
            $table->date('first_contact_date')->nullable();
            $table->date('last_contact_date')->nullable();
            $table->date('next_followup_date')->nullable()->index();

            // Textos de contexto
            $table->text('conversation_summary')->nullable();   // Resumen conversación
            $table->text('source_message')->nullable();         // Mensaje original (texto fuente)
            $table->text('observations')->nullable();           // Observaciones generales
            $table->text('internal_notes')->nullable();         // Notas internas

            // Referencia comercial
            $table->foreignId('assigned_user_id')->constrained('users')->onDelete('cascade'); // Consultor responsable
            $table->foreignId('referred_by_user_id')->nullable()->constrained('users')->onDelete('set null'); // Referido por

            // Metadata
            $table->string('source', 100)->nullable()->default('manual'); // origen del registro
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['assigned_user_id', 'contact_status_id']);
            $table->index(['assigned_user_id', 'next_followup_date']);
        });

        // -------------------------------------------------------
        // PROBLEMAS DE SALUD DEL CONTACTO (relación N:M)
        // -------------------------------------------------------
        Schema::create('contact_health_conditions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')->constrained('contacts')->onDelete('cascade');
            $table->foreignId('health_condition_id')->nullable()->constrained('health_conditions')->onDelete('set null');
            $table->string('custom_condition', 255)->nullable(); // Texto libre si no existe en catálogo
            $table->text('details')->nullable();                 // Detalles adicionales
            $table->boolean('is_primary')->default(false);       // Condición principal
            $table->timestamps();
        });

        // -------------------------------------------------------
        // HISTORIAL DE SEGUIMIENTOS
        // -------------------------------------------------------
        Schema::create('followups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')->constrained('contacts')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('action_type', [
                'escribir', 'llamar', 'enviar_informacion', 'enviar_testimonio',
                'enviar_promocion', 'cerrar_venta', 'invitar_evento', 'revisar_recompra', 'otro'
            ])->default('escribir');
            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->enum('status', ['pendiente', 'completado', 'cancelado', 'vencido'])->default('pendiente');
            $table->text('observations')->nullable();
            $table->text('result_notes')->nullable();
            $table->boolean('reminder_sent')->default(false);
            $table->timestamps();

            $table->index(['contact_id', 'status']);
            $table->index(['user_id', 'scheduled_at']);
        });

        // -------------------------------------------------------
        // NOTAS INTERNAS
        // -------------------------------------------------------
        Schema::create('contact_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')->constrained('contacts')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('content');
            $table->enum('type', ['nota', 'llamada', 'reunion', 'whatsapp', 'email', 'otro'])->default('nota');
            $table->boolean('is_pinned')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('contact_notes');
        Schema::dropIfExists('followups');
        Schema::dropIfExists('contact_health_conditions');
        Schema::dropIfExists('contacts');
    }
}
