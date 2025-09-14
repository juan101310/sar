<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Route;
use App\Models\Vehicle;
use App\Models\User;

class RouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehicles = Vehicle::all();
        $liders = User::where('role', 'lider')->get();

        if ($vehicles->count() === 0 || $liders->count() === 0) {
            $this->command->warn('No hay vehículos o líderes disponibles para crear rutas');
            return;
        }

        $routes = [
            [
                'name' => 'Ruta Centro - Norte',
                'description' => 'Ruta que conecta el centro de la ciudad con la zona norte',
                'origin' => 'Centro Comercial Plaza Central',
                'destination' => 'Universidad del Norte',
                'departure_time' => '07:00:00',
                'arrival_time' => '08:30:00',
                'date' => now()->addDays(2)->format('Y-m-d'),
                'capacity_limit' => 15,
                'price' => 25.00,
                'status' => 'active'
            ],
            [
                'name' => 'Ruta Sur - Este',
                'description' => 'Ruta que conecta la zona sur con la zona este de la ciudad',
                'origin' => 'Terminal de Buses Sur',
                'destination' => 'Centro Comercial Mega Plaza',
                'departure_time' => '08:30:00',
                'arrival_time' => '10:00:00',
                'date' => now()->addDays(3)->format('Y-m-d'),
                'capacity_limit' => 12,
                'price' => 20.00,
                'status' => 'active'
            ],
            [
                'name' => 'Ruta Oeste - Centro',
                'description' => 'Ruta que conecta la zona oeste con el centro de la ciudad',
                'origin' => 'Parque Industrial Oeste',
                'destination' => 'Plaza Mayor',
                'departure_time' => '06:00:00',
                'arrival_time' => '07:15:00',
                'date' => now()->addDays(1)->format('Y-m-d'),
                'capacity_limit' => 18,
                'price' => 30.00,
                'status' => 'active'
            ],
            [
                'name' => 'Ruta Norte - Sur',
                'description' => 'Ruta que conecta la zona norte con la zona sur',
                'origin' => 'Centro Comercial Norte',
                'destination' => 'Aeropuerto Internacional',
                'departure_time' => '09:00:00',
                'arrival_time' => '10:45:00',
                'date' => now()->addDays(4)->format('Y-m-d'),
                'capacity_limit' => 20,
                'price' => 35.00,
                'status' => 'active'
            ],
            [
                'name' => 'Ruta Este - Oeste',
                'description' => 'Ruta que conecta la zona este con la zona oeste',
                'origin' => 'Centro Médico Este',
                'destination' => 'Estadio Municipal',
                'departure_time' => '14:00:00',
                'arrival_time' => '15:30:00',
                'date' => now()->addDays(5)->format('Y-m-d'),
                'capacity_limit' => 16,
                'price' => 22.00,
                'status' => 'active'
            ]
        ];

        foreach ($routes as $routeData) {
            $route = Route::create([
                'name' => $routeData['name'],
                'description' => $routeData['description'],
                'origin' => $routeData['origin'],
                'destination' => $routeData['destination'],
                'departure_time' => $routeData['departure_time'],
                'arrival_time' => $routeData['arrival_time'],
                'vehicle_id' => $vehicles->random()->id,
                'lider_id' => $liders->random()->id,
                'date' => $routeData['date'],
                'capacity_limit' => $routeData['capacity_limit'],
                'price' => $routeData['price'],
                'status' => $routeData['status']
            ]);
        }

        $this->command->info('Rutas de prueba creadas exitosamente');
    }
} 