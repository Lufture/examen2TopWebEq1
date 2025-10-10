<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('==========================================');
        $this->command->info('Iniciando proceso de seeding...');
        $this->command->info('==========================================');

        // Nota: Asume que Sakila ya está importada
        $this->command->info('ℹ️  Se asume que la base de datos Sakila ya está importada');

        // Crear usuarios del sistema
        $this->call([
            UserSeeder::class,
        ]);
    }
}