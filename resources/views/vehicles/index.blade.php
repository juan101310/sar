@extends('layouts.app')

@section('title', 'Gestión de Vehículos - Sistema SAR')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Gestión de Vehículos</h1>
            <p class="mt-2 text-gray-600">Administra la flota de vehículos del sistema</p>
        </div>
        <button class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150" 
                onclick="openAddVehicleModal()">
            <i class="fas fa-plus mr-2"></i>
            Agregar Vehículo
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Vehículos</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $vehicles->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-car text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Activos</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $vehicles->where('status', 'active')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">En Mantenimiento</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $vehicles->where('status', 'maintenance')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-tools text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Inactivos</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $vehicles->where('status', 'inactive')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-pause-circle text-gray-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Vehicles Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-list text-indigo-500 mr-2"></i>
                Lista de Vehículos
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Placa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Marca</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Modelo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Año</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Color</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Capacidad</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ruta Asignada</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($vehicles as $vehicle)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-semibold text-gray-900">{{ $vehicle->plate }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $vehicle->brand }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $vehicle->model }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $vehicle->year }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $vehicle->color }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $vehicle->capacity }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $vehicle->status == 'active' ? 'bg-green-100 text-green-800' : 
                                       ($vehicle->status == 'maintenance' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                    {{ ucfirst($vehicle->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($vehicle->routes->count() > 0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                        {{ $vehicle->routes->first()->name }}
                                    </span>
                                @else
                                    <span class="text-sm text-gray-500">Sin ruta asignada</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <button class="text-indigo-600 hover:text-indigo-900" 
                                            onclick="openAssignRouteModal({{ $vehicle->id }})"
                                            title="Asignar Ruta">
                                        <i class="fas fa-route"></i>
                                    </button>
                                    <button class="text-blue-600 hover:text-blue-900" 
                                            onclick="openEditVehicleModal({{ $vehicle->id }})"
                                            title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-600 hover:text-red-900" 
                                            onclick="deleteVehicle({{ $vehicle->id }})"
                                            title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-car text-gray-300 text-4xl mb-3"></i>
                                    <p class="text-gray-500">No hay vehículos registrados</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Vehicle Modal -->
<div id="addVehicleModal" class="fixed inset-0 bg-gray-600/50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-plus text-indigo-500 mr-2"></i>
                    Agregar Nuevo Vehículo
                </h3>
                <button onclick="closeAddVehicleModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="addVehicleForm" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="plate" class="block text-sm font-medium text-gray-700 mb-1">Placa *</label>
                        <input type="text" id="plate" name="plate" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="brand" class="block text-sm font-medium text-gray-700 mb-1">Marca *</label>
                        <input type="text" id="brand" name="brand" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="model" class="block text-sm font-medium text-gray-700 mb-1">Modelo *</label>
                        <input type="text" id="model" name="model" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="year" class="block text-sm font-medium text-gray-700 mb-1">Año *</label>
                        <input type="number" id="year" name="year" min="1900" max="{{ date('Y') + 1 }}" value="{{ date('Y') }}" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="color" class="block text-sm font-medium text-gray-700 mb-1">Color *</label>
                        <input type="text" id="color" name="color" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="capacity" class="block text-sm font-medium text-gray-700 mb-1">Capacidad *</label>
                        <input type="text" id="capacity" name="capacity" placeholder="Ej: 15 pasajeros" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
                
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                    <textarea id="description" name="description" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeAddVehicleModal()" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <i class="fas fa-save mr-2"></i>
                        Guardar Vehículo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Modal functions
    function openAddVehicleModal() {
        document.getElementById('addVehicleModal').classList.remove('hidden');
    }
    
    function closeAddVehicleModal() {
        document.getElementById('addVehicleModal').classList.add('hidden');
    }
    
    function openAssignRouteModal(vehicleId) {
        // Implement assign route modal
        alert('Funcionalidad de asignar ruta en desarrollo');
    }
    
    function openEditVehicleModal(vehicleId) {
        // Implement edit vehicle modal
        alert('Funcionalidad de editar vehículo en desarrollo');
    }
    
    function deleteVehicle(vehicleId) {
        if (confirm('¿Estás seguro de que deseas eliminar este vehículo?')) {
            // Implement delete functionality
            alert('Funcionalidad de eliminar vehículo en desarrollo');
        }
    }
    
    // Form submission
    document.getElementById('addVehicleForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Implement form submission
        alert('Funcionalidad de guardar vehículo en desarrollo');
    });
    
    // Close modal when clicking outside
    document.getElementById('addVehicleModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeAddVehicleModal();
        }
    });
</script>
@endsection 