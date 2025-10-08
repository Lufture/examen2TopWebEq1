<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Roles: cliente, empleado, administrador
            $table->enum('role', ['cliente', 'empleado', 'administrador'])
                ->default('cliente')
                ->after('password');

            // Referencias a tablas Sakila
            $table->unsignedSmallInteger('customer_id')->nullable()->after('role');
            $table->unsignedTinyInteger('staff_id')->nullable()->after('customer_id');

            // Relación con sucursales
            $table->unsignedTinyInteger('store_id')->nullable()->after('staff_id');

            // Estado y último acceso
            $table->boolean('is_active')->default(true)->after('store_id');
            $table->timestamp('last_login_at')->nullable()->after('is_active');

            // Foreign keys
            $table->foreign('customer_id')->references('customer_id')->on('customer')
                ->onDelete('set null');
            $table->foreign('staff_id')->references('staff_id')->on('staff')
                ->onDelete('set null');
            $table->foreign('store_id')->references('store_id')->on('store')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropForeign(['staff_id']);
            $table->dropForeign(['store_id']);
            $table->dropColumn([
                'role',
                'customer_id',
                'staff_id',
                'store_id',
                'is_active',
                'last_login_at'
            ]);
        });
    }
};
