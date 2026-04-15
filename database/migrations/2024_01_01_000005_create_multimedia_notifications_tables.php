<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SIMM - Multimedia, Notificaciones, Alertas, Activity Log
 */
class CreateMultimediaNotificationsTables extends Migration
{
    public function up()
    {
        // -------------------------------------------------------
        // CATEGORÍAS MULTIMEDIA
        // -------------------------------------------------------
        Schema::create('multimedia_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('icon', 50)->default('bi-folder');
            $table->string('color', 20)->default('#0d6efd');
            $table->tinyInteger('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // -------------------------------------------------------
        // MULTIMEDIA
        // -------------------------------------------------------
        Schema::create('multimedia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('multimedia_categories')->onDelete('set null');
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('cascade');
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->enum('type', ['image', 'pdf', 'video_link', 'testimony_link', 'other'])->default('image');
            $table->string('file_path', 500)->nullable();        // ruta archivo subido
            $table->string('external_url', 500)->nullable();     // enlace externo
            $table->text('share_text')->nullable();              // texto para compartir
            $table->string('thumbnail', 500)->nullable();
            // Relaciones opcionales
            $table->foreignId('product_id')->nullable()->constrained('products')->onDelete('set null');
            $table->foreignId('health_condition_id')->nullable()->constrained('health_conditions')->onDelete('set null');
            $table->foreignId('protocol_id')->nullable()->constrained('protocols')->onDelete('set null');
            $table->boolean('active')->default(true);
            $table->integer('view_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['category_id', 'type']);
        });

        // -------------------------------------------------------
        // MULTIMEDIA COMPARTIDA CON CONTACTOS
        // -------------------------------------------------------
        Schema::create('contact_multimedia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')->constrained('contacts')->onDelete('cascade');
            $table->foreignId('multimedia_id')->constrained('multimedia')->onDelete('cascade');
            $table->foreignId('shared_by')->constrained('users')->onDelete('cascade');
            $table->dateTime('shared_at');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // -------------------------------------------------------
        // NOTIFICACIONES DEL SISTEMA
        // -------------------------------------------------------
        Schema::create('system_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title', 200);
            $table->text('message');
            $table->enum('type', ['followup', 'product_depletion', 'protocol_end', 'repurchase', 'general'])->default('general');
            $table->string('action_url', 500)->nullable();
            $table->morphs('notifiable'); // polimórfico: contacto, venta, etc.
            $table->boolean('read')->default(false);
            $table->dateTime('read_at')->nullable();
            $table->enum('priority', ['baja', 'media', 'alta'])->default('media');
            $table->timestamps();

            $table->index(['user_id', 'read']);
        });

        // -------------------------------------------------------
        // ALERTAS DE AGOTAMIENTO DE PRODUCTOS
        // -------------------------------------------------------
        Schema::create('product_depletion_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')->constrained('contacts')->onDelete('cascade');
            $table->foreignId('contact_protocol_id')->nullable()->constrained('contact_protocols')->onDelete('set null');
            $table->foreignId('sale_id')->nullable()->constrained('sales')->onDelete('set null');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('estimated_depletion_date');
            $table->date('alert_date');                     // cuándo alertar (X días antes)
            $table->decimal('daily_consumption', 8, 2);     // consumo diario calculado
            $table->decimal('total_units_bought', 10, 2);
            $table->enum('status', ['activa', 'resuelta', 'ignorada'])->default('activa');
            $table->timestamps();

            $table->index(['user_id', 'alert_date', 'status']);
        });

        // -------------------------------------------------------
        // CONFIGURACIONES DEL SISTEMA
        // -------------------------------------------------------
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->string('group', 50)->default('general');
            $table->string('type', 20)->default('string'); // string, boolean, integer, json
            $table->string('description', 255)->nullable();
            $table->timestamps();
        });

        // -------------------------------------------------------
        // LOG DE ACTIVIDADES
        // -------------------------------------------------------
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('action', 100);
            $table->string('model_type', 100)->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->text('description')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['model_type', 'model_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('product_depletion_alerts');
        Schema::dropIfExists('system_notifications');
        Schema::dropIfExists('contact_multimedia');
        Schema::dropIfExists('multimedia');
        Schema::dropIfExists('multimedia_categories');
    }
}
