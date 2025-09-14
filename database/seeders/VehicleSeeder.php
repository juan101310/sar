<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vehicle;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehicles = [
            [
                'plate' => 'ABC123',
                'brand' => 'Toyota',
                'model' => 'Hiace',
                'year' => 2020,
                'color' => 'Blanco',
                'capacity' => '15 pasajeros',
                'status' => 'active',
                'description' => 'Van para transporte de pasajeros',
            ],
            [
                'plate' => 'XYZ789',
                'brand' => 'Mercedes-Benz',
                'model' => 'Sprinter',
                'year' => 2021,
                'color' => 'Gris',
                'capacity' => '12 pasajeros',
                'status' => 'active',
                'description' => 'Van ejecutiva para rutas premium',
            ],
            [
                'plate' => 'DEF456',
                'brand' => 'Ford',
                'model' => 'Transit',
                'year' => 2019,
                'color' => 'Azul',
                'capacity' => '10 pasajeros',
                'status' => 'maintenance',
                'description' => 'Van en mantenimiento',
            ],
            [
                'plate' => 'GHI789',
                'brand' => 'Nissan',
                'model' => 'NV350',
                'year' => 2022,
                'color' => 'Negro',
                'capacity' => '14 pasajeros',
                'status' => 'active',
                'description' => 'Van nueva para rutas especiales',
            ],
            [
                'plate' => 'JKL012',
                'brand' => 'Chevrolet',
                'model' => 'Express',
                'year' => 2018,
                'color' => 'Rojo',
                'capacity' => '8 pasajeros',
                'status' => 'inactive',
                'description' => 'Van retirada del servicio',
            ],
        ];

        foreach ($vehicles as $vehicleData) {
            Vehicle::create($vehicleData);
        }

        $this->command->info('Vehículos de prueba creados exitosamente!');
    }
}
