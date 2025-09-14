<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario administrador
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@sar.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '3001234567',
            'is_active' => true,
        ]);

        // Crear usuario líder
        User::create([
            'name' => 'Líder Ejemplo',
            'email' => 'lider@sar.com',
            'password' => Hash::make('password'),
            'role' => 'lider',
            'phone' => '3009876543',
            'is_active' => true,
        ]);

        $this->command->info('Usuarios de prueba creados exitosamente!');
        $this->command->info('Admin: admin@sar.com / password');
        $this->command->info('Líder: lider@sar.com / password');
    }
}
