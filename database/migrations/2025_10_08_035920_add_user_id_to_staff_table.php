<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            // Agregar campo para vincular con users (si no existe)
            if (!Schema::hasColumn('staff', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('staff_id');
                $table->foreign('user_id')->references('id')->on('users')
                    ->onDelete('set null');
                $table->unique('user_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            if (Schema::hasColumn('staff', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
        });
    }
};