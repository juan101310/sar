<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\Route;
use Illuminate\Support\Facades\Validator;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehicles = Vehicle::with('routes')->orderBy('created_at', 'desc')->get();
        return view('vehicles.index', compact('vehicles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vehicles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'plate' => 'required|string|max:20|unique:vehicles,plate',
            'brand' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'color' => 'required|string|max:50',
            'capacity' => 'required|string|max:50',
            'description' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $vehicle = Vehicle::create($request->all());
            
            return response()->json([
                'success' => true,
                'message' => 'Vehículo registrado exitosamente',
                'vehicle' => $vehicle
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar el vehículo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $vehicle = Vehicle::with('routes')->findOrFail($id);
        return view('vehicles.show', compact('vehicle'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $vehicle = Vehicle::findOrFail($id);
        return view('vehicles.edit', compact('vehicle'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $vehicle = Vehicle::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'plate' => 'required|string|max:20|unique:vehicles,plate,' . $id,
            'brand' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'color' => 'required|string|max:50',
            'capacity' => 'required|string|max:50',
            'status' => 'required|in:active,maintenance,inactive',
            'description' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $vehicle->update($request->all());
        
        return redirect()->route('vehicles.index')->with('success', 'Vehículo actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $vehicle = Vehicle::findOrFail($id);
            
            // Verificar si el vehículo tiene rutas asignadas
            if ($vehicle->routes()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar el vehículo porque tiene rutas asignadas'
                ], 400);
            }
            
            $vehicle->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Vehículo eliminado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el vehículo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Asignar ruta a un vehículo
     */
    public function assignRoute(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'route_id' => 'required|exists:routes,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Ruta no válida'
            ], 422);
        }

        try {
            $vehicle = Vehicle::findOrFail($id);
            $routeId = $request->route_id;

            // Verificar si la ruta ya está asignada a otro vehículo
            $existingVehicle = Vehicle::whereHas('routes', function($query) use ($routeId) {
                $query->where('routes.id', $routeId);
            })->where('id', '!=', $id)->first();

            if ($existingVehicle) {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta ruta ya está asignada a otro vehículo'
                ], 400);
            }

            // Asignar la ruta al vehículo
            $vehicle->routes()->sync([$routeId]);
            
            return response()->json([
                'success' => true,
                'message' => 'Ruta asignada exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al asignar la ruta: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener vehículos disponibles para asignar a una ruta
     */
    public function getAvailableVehicles()
    {
        $vehicles = Vehicle::where('status', 'active')
            ->whereDoesntHave('routes')
            ->get(['id', 'plate', 'brand', 'model']);
            
        return response()->json($vehicles);
    }

    /**
     * Cambiar estado del vehículo
     */
    public function changeStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:active,maintenance,inactive'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Estado no válido'
            ], 422);
        }

        try {
            $vehicle = Vehicle::findOrFail($id);
            $vehicle->update(['status' => $request->status]);
            
            return response()->json([
                'success' => true,
                'message' => 'Estado del vehículo actualizado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el estado: ' . $e->getMessage()
            ], 500);
        }
    }
}
