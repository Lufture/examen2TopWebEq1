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

        $this->call([
            UserSeeder::class,          // Crear usuarios del sistema
            SakilaCatalogSeeder::class, // Importar catálogo desde Sakila
        ]);


        $this->command->info('==========================================');
        $this->command->info('  Seeding completado exitosamente!');
        $this->command->info('==========================================');
        $this->command->info('');
        $this->command->info('Credenciales de acceso:');
        $this->command->info('');
        $this->command->info('  Administrador:');
        $this->command->info('   Email: admin@sakila.com');
        $this->command->info('   Password: admin123');
        $this->command->info('');
        $this->command->info('  Usuarios de prueba:');
        $this->command->info('   Admin: test.admin@test.com / test123');
        $this->command->info('   Empleado: test.empleado@test.com / test123');
        $this->command->info('   Cliente: test.cliente@test.com / test123');
        $this->command->info('');
        $this->command->info('  Otros usuarios usan: password123');
        $this->command->info('==========================================');

        
    }
}
