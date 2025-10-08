<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            // Usuario que realiza la acción
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')
                ->onDelete('set null');

            // Tipo de acción
            $table->enum('action_type', [
                'login',
                'logout',
                'register',
                'password_reset',
                'rental_create',
                'rental_return',
                'payment_create',
                'user_update',
                'user_delete',
                'inventory_update',
                'other'
            ])->index();

            // Información de la acción
            $table->string('action_name', 100);
            $table->text('description')->nullable();

            // Modelo afectado (polimórfico)
            $table->string('loggable_type')->nullable();
            $table->unsignedBigInteger('loggable_id')->nullable();
            $table->index(['loggable_type', 'loggable_id']);

            // Datos adicionales (JSON)
            $table->json('properties')->nullable();

            // Información de la petición
            $table->ipAddress('ip_address')->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->string('url', 500)->nullable();
            $table->string('method', 10)->nullable();

            // Nivel de severidad
            $table->enum('severity', ['info', 'warning', 'error', 'critical'])
                ->default('info');

            $table->timestamps();

            // Índices para búsquedas rápidas
            $table->index('created_at');
            $table->index(['user_id', 'action_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};