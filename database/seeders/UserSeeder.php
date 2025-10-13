<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Sakila\Customer;
use App\Models\Sakila\Staff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear usuario Administrador vinculado al primer staff
        $adminStaff = Staff::where('active', true)->first();

        if ($adminStaff) {
            $admin = User::create([
                'name' => 'Administrador',
                'email' => 'admin@sakila.com',
                'password' => Hash::make('admin123'),
                'role' => 'administrador',
                'staff_id' => $adminStaff->staff_id,
                'store_id' => $adminStaff->store_id,
                'is_active' => true,
                'email_verified_at' => now(), // Admin ya verificado
            ]);

            // Actualizar staff con user_id
            $adminStaff->update(['user_id' => $admin->id]);

            $this->command->info('✓ Usuario Administrador creado');
        }

        // 2. Crear usuarios Empleados para todos los staff activos sin usuario
        $staffMembers = Staff::where('active', true)
            ->whereNull('user_id')
            ->get();

        foreach ($staffMembers as $staff) {
            $user = User::create([
                'name' => $staff->full_name,
                'email' => $staff->email,
                'password' => Hash::make('password123'),
                'role' => 'empleado',
                'staff_id' => $staff->staff_id,
                'store_id' => $staff->store_id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            $staff->update(['user_id' => $user->id]);
        }

        $this->command->info("✓ {$staffMembers->count()} usuarios Empleados creados");

        // 3. Crear usuarios Clientes para algunos customers activos
        $customers = Customer::where('active', true)
            ->whereNull('user_id')
            ->limit(50) // Limitar a los primeros 50 clientes
            ->get();

        foreach ($customers as $customer) {
            $user = User::create([
                'name' => $customer->full_name,
                'email' => $customer->email ?: "customer{$customer->customer_id}@sakila.com",
                'password' => Hash::make('password123'),
                'role' => 'cliente',
                'customer_id' => $customer->customer_id,
                'store_id' => $customer->store_id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            $customer->update(['user_id' => $user->id]);
        }

        $this->command->info("✓ {$customers->count()} usuarios Clientes creados");

        // 4. Crear usuario de prueba para cada rol
        User::create([
            'name' => 'Test Admin',
            'email' => 'test.admin@test.com',
            'password' => Hash::make('test123'),
            'role' => 'administrador',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Test Empleado',
            'email' => 'test.empleado@test.com',
            'password' => Hash::make('test123'),
            'role' => 'empleado',
            'store_id' => '1',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Test Cliente',
            'email' => 'test.cliente@test.com',
            'password' => Hash::make('test123'),
            'role' => 'cliente',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $this->command->info('✓ 3 usuarios de prueba creados');
        $this->command->info('==========================================');
        $this->command->info('Total usuarios creados: ' . User::count());
    }
}