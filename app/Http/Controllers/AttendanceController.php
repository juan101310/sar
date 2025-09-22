<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;  

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $attendances = Attendance::with(['route.vehicle', 'route.lider'])
        ->orderBy('created_at', 'desc')
        ->paginate(15);

    $users = User::all();   // 🔹 Necesario para el select de usuarios
    $routes = Route::all(); // 🔹 Necesario para el select de rutas

    return view('attendances.index', compact('attendances', 'users', 'routes'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $routes = Route::where('status', 'active')
            ->with(['vehicle', 'lider'])
            ->get();

        return view('attendances.create', compact('routes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'route_id' => 'required|exists:routes,id',
            'passenger_name' => 'required|string|max:255',
            'passenger_phone' => 'nullable|string|max:20',
            'passenger_email' => 'nullable|email|max:255',
            'notes' => 'nullable|string',
        ]);

        // Verificar capacidad de la ruta
        $route = Route::findOrFail($request->route_id);
        $currentAttendances = Attendance::where('route_id', $request->route_id)
            ->where('status', '!=', 'cancelled')
            ->count();

        if ($currentAttendances >= $route->capacity_limit) {
            return response()->json([
                'success' => false,
                'message' => 'La ruta ha alcanzado su capacidad máxima'
            ], 422);
        }

        $attendance = Attendance::create([
            'route_id' => $request->route_id,
            'passenger_name' => $request->passenger_name,
            'passenger_phone' => $request->passenger_phone,
            'passenger_email' => $request->passenger_email,
            'notes' => $request->notes,
            'status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Asistencia registrada exitosamente',
            'attendance' => $attendance->load('route.vehicle')
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $attendance = Attendance::with(['route.vehicle', 'route.lider'])
            ->findOrFail($id);

        return view('attendances.show', compact('attendance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $attendance = Attendance::findOrFail($id);
        $routes = Route::where('status', 'active')->get();

        return view('attendances.edit', compact('attendance', 'routes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'route_id' => 'required|exists:routes,id',
            'passenger_name' => 'required|string|max:255',
            'passenger_phone' => 'nullable|string|max:20',
            'passenger_email' => 'nullable|email|max:255',
            'status' => 'required|in:confirmed,pending,cancelled',
            'notes' => 'nullable|string',
        ]);

        $attendance = Attendance::findOrFail($id);
        $attendance->update($request->all());

        return redirect()->route('attendances.index')
            ->with('success', 'Asistencia actualizada exitosamente');
    }

    /**
     * Remove the resource from storage.
     */
    public function destroy(string $id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->delete();

        return response()->json([
            'success' => true,
            'message' => 'Asistencia eliminada exitosamente'
        ]);
    }

    /**
     * Mostrar asistencias del líder autenticado
     */
    public function myAttendances()
    {
        $user = Auth::user();
        
        if ($user->role !== 'lider') {
            abort(403, 'Acceso denegado');
        }

        // Obtener rutas asignadas al líder
        $myRoutes = Route::where('lider_id', $user->id)
            ->where('status', 'active')
            ->pluck('id');

        // Obtener asistencias de esas rutas
        $attendances = Attendance::whereIn('route_id', $myRoutes)
            ->with(['route.vehicle'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('attendances.my-attendances', compact('attendances'));
    }

    /**
     * Cambiar estado de asistencia
     */
    public function changeStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:confirmed,pending,cancelled'
        ]);

        $attendance = Attendance::findOrFail($id);
        $attendance->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Estado de asistencia actualizado exitosamente'
        ]);
    }

    /**
     * Registrar hora de abordaje
     */
    public function registerBoarding(Request $request, $id)
    {
        $request->validate([
            'boarding_time' => 'required|date_format:H:i'
        ]);

        $attendance = Attendance::findOrFail($id);
        $attendance->update(['boarding_time' => $request->boarding_time]);

        return response()->json([
            'success' => true,
            'message' => 'Hora de abordaje registrada exitosamente'
        ]);
    }

    /**
     * Registrar hora de llegada
     */
    public function registerArrival(Request $request, $id)
    {
        $request->validate([
            'arrival_time' => 'required|date_format:H:i'
        ]);

        $attendance = Attendance::findOrFail($id);
        $attendance->update(['arrival_time' => $request->arrival_time]);

        return response()->json([
            'success' => true,
            'message' => 'Hora de llegada registrada exitosamente'
        ]);
    }
}
