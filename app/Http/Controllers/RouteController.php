<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Route;
use App\Models\Vehicle;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

class RouteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $routes = Route::with(['vehicle', 'lider'])->orderBy('created_at', 'desc')->get();
        $vehicles = Vehicle::where('status', 'active')->get();
        $liders = User::where('role', 'lider')->where('is_active', true)->get();
        
        return view('routes.index', compact('routes', 'vehicles', 'liders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vehicles = Vehicle::where('status', 'active')->get();
        $liders = User::where('role', 'lider')->where('is_active', true)->get();
        
        return view('routes.create', compact('vehicles', 'liders'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:routes,name',
            'description' => 'nullable|string|max:500',
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i|after:departure_time',
            'vehicle_id' => 'required|exists:vehicles,id',
            'lider_id' => 'required|exists:users,id',
            'date' => 'required|date|after_or_equal:today',
            'capacity_limit' => 'required|integer|min:1',
            'price' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Verificar que el vehículo no esté asignado a otra ruta en la misma fecha
            $existingRoute = Route::where('vehicle_id', $request->vehicle_id)
                ->where('date', $request->date)
                ->where('status', 'active')
                ->first();

            if ($existingRoute) {
                return response()->json([
                    'success' => false,
                    'message' => 'El vehículo ya está asignado a otra ruta en esta fecha'
                ], 400);
            }

            $route = Route::create($request->all());
            
            return response()->json([
                'success' => true,
                'message' => 'Ruta creada exitosamente',
                'route' => $route->load(['vehicle', 'lider'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la ruta: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $route = Route::with(['vehicle', 'lider', 'attendances'])->findOrFail($id);
        return view('routes.show', compact('route'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $route = Route::findOrFail($id);
        $vehicles = Vehicle::where('status', 'active')->get();
        $liders = User::where('role', 'lider')->where('is_active', true)->get();
        
        return view('routes.edit', compact('route', 'vehicles', 'liders'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $route = Route::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:routes,name,' . $id,
            'description' => 'nullable|string|max:500',
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i|after:departure_time',
            'vehicle_id' => 'required|exists:vehicles,id',
            'lider_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'capacity_limit' => 'required|integer|min:1',
            'status' => 'required|in:active,completed,cancelled',
            'price' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Verificar que el vehículo no esté asignado a otra ruta en la misma fecha
        $existingRoute = Route::where('vehicle_id', $request->vehicle_id)
            ->where('date', $request->date)
            ->where('status', 'active')
            ->where('id', '!=', $id)
            ->first();

        if ($existingRoute) {
            return back()->withErrors(['vehicle_id' => 'El vehículo ya está asignado a otra ruta en esta fecha'])->withInput();
        }

        $route->update($request->all());
        
        return redirect()->route('routes.index')->with('success', 'Ruta actualizada exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $route = Route::findOrFail($id);
            
            // Verificar si la ruta tiene asistencias
            if ($route->attendances()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar la ruta porque tiene asistencias registradas'
                ], 400);
            }
            
            $route->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Ruta eliminada exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la ruta: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mostrar rutas del líder actual
     */
    public function myRoutes()
    {
        $user = auth()->user();
        $routes = Route::where('lider_id', $user->id)
            ->with(['vehicle', 'attendances'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('routes.my-routes', compact('routes'));
    }

    /**
     * Asignar líder a una ruta
     */
    public function assignLider(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'lider_id' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Líder no válido'
            ], 422);
        }

        try {
            $route = Route::findOrFail($id);
            $lider = User::findOrFail($request->lider_id);
            
            if ($lider->role !== 'lider' || !$lider->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'El usuario seleccionado no es un líder válido'
                ], 400);
            }

            $route->update(['lider_id' => $request->lider_id]);
            
            return response()->json([
                'success' => true,
                'message' => 'Líder asignado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al asignar el líder: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cambiar estado de la ruta
     */
    public function changeStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:active,completed,cancelled'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Estado no válido'
            ], 422);
        }

        try {
            $route = Route::findOrFail($id);
            $route->update(['status' => $request->status]);
            
            return response()->json([
                'success' => true,
                'message' => 'Estado de la ruta actualizado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el estado: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener rutas disponibles para asignar a un vehículo
     */
    public function getAvailableRoutes()
    {
        $routes = Route::where('status', 'active')
            ->whereDoesntHave('vehicle')
            ->get(['id', 'name', 'origin', 'destination']);
            
        return response()->json($routes);
    }
}
