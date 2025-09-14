<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Route;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_vehicles' => Vehicle::count(),
            'active_vehicles' => Vehicle::where('status', 'active')->count(),
            'maintenance_vehicles' => Vehicle::where('status', 'maintenance')->count(),
            'total_routes' => Route::count(),
            'active_routes' => Route::where('status', 'active')->count(),
            'completed_routes' => Route::where('status', 'completed')->count(),
            'total_attendances' => Attendance::count(),
            'confirmed_attendances' => Attendance::where('status', 'confirmed')->count(),
            'total_users' => User::count(),
            'total_liders' => User::where('role', 'lider')->count(),
        ];

        // Obtener rutas recientes
        $recent_routes = Route::with(['vehicle', 'lider'])
            ->latest()
            ->take(5)
            ->get();

        // Obtener vehículos recientes
        $recent_vehicles = Vehicle::latest()
            ->take(5)
            ->get();

        // Obtener asistencias recientes
        $recent_attendances = Attendance::with(['route'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recent_routes', 'recent_vehicles', 'recent_attendances'));
    }
}
