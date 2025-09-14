@extends('layouts.app')

@section('title', 'Gestión de Rutas - Sistema SAR')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Gestión de Rutas</h1>
            <p class="mt-2 text-gray-600">Administra las rutas del sistema</p>
        </div>
        <button class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150" 
                onclick="openAddRouteModal()">
            <i class="fas fa-plus mr-2"></i>
            Crear Nueva Ruta
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Rutas</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $routes->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-route text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Activas</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $routes->where('status', 'active')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Completadas</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $routes->where('status', 'completed')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-flag-checkered text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Canceladas</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $routes->where('status', 'cancelled')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-times-circle text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Routes Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($routes as $route)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200">
                <!-- Card Header -->
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-route text-indigo-500 mr-2"></i>
                        {{ $route->name }}
                    </h3>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        {{ $route->status == 'active' ? 'bg-green-100 text-green-800' : 
                           ($route->status == 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800') }}">
                        {{ ucfirst($route->status) }}
                    </span>
                </div>
                
                <!-- Card Body -->
                <div class="p-6 space-y-3">
                    <div class="flex items-center text-sm">
                        <i class="fas fa-map-marker-alt text-green-500 mr-3 w-4"></i>
                        <span class="text-gray-600">Origen:</span>
                        <span class="ml-2 font-medium text-gray-900">{{ $route->origin }}</span>
                    </div>
                    
                    <div class="flex items-center text-sm">
                        <i class="fas fa-map-marker-alt text-red-500 mr-3 w-4"></i>
                        <span class="text-gray-600">Destino:</span>
                        <span class="ml-2 font-medium text-gray-900">{{ $route->destination }}</span>
                    </div>
                    
                    <div class="flex items-center text-sm">
                        <i class="fas fa-calendar text-blue-500 mr-3 w-4"></i>
                        <span class="text-gray-600">Fecha:</span>
                        <span class="ml-2 font-medium text-gray-900">{{ \Carbon\Carbon::parse($route->date)->format('d/m/Y') }}</span>
                    </div>
                    
                    <div class="flex items-center text-sm">
                        <i class="fas fa-clock text-purple-500 mr-3 w-4"></i>
                        <span class="text-gray-600">Horario:</span>
                        <span class="ml-2 font-medium text-gray-900">
                            {{ \Carbon\Carbon::parse($route->departure_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($route->arrival_time)->format('H:i') }}
                        </span>
                    </div>
                    
                    <div class="flex items-center text-sm">
                        <i class="fas fa-car text-indigo-500 mr-3 w-4"></i>
                        <span class="text-gray-600">Vehículo:</span>
                        <span class="ml-2 font-medium text-gray-900">{{ $route->vehicle ? $route->vehicle->plate : 'Sin asignar' }}</span>
                    </div>
                    
                    <div class="flex items-center text-sm">
                        <i class="fas fa-user text-yellow-500 mr-3 w-4"></i>
                        <span class="text-gray-600">Líder:</span>
                        <span class="ml-2 font-medium text-gray-900">{{ $route->lider ? $route->lider->name : 'Sin asignar' }}</span>
                    </div>
                    
                    <div class="flex items-center text-sm">
                        <i class="fas fa-users text-pink-500 mr-3 w-4"></i>
                        <span class="text-gray-600">Capacidad:</span>
                        <span class="ml-2 font-medium text-gray-900">{{ $route->capacity_limit }} pasajeros</span>
                    </div>
                    
                    @if($route->price)
                        <div class="flex items-center text-sm">
                            <i class="fas fa-dollar-sign text-green-500 mr-3 w-4"></i>
                            <span class="text-gray-600">Precio:</span>
                            <span class="ml-2 font-medium text-gray-900">${{ number_format($route->price, 2) }}</span>
                        </div>
                    @endif
                    
                    @if($route->description)
                        <div class="pt-2 border-t border-gray-100">
                            <p class="text-sm text-gray-600">{{ $route->description }}</p>
                        </div>
                    @endif
                </div>
                
                <!-- Card Footer -->
                <div class="px-6 py-4 border-t border-gray-200">
                    <div class="flex space-x-2">
                        <button class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200"
                                onclick="openAssignLiderModal({{ $route->id }})"
                                title="Asignar Líder">
                            <i class="fas fa-user-plus mr-1"></i>
                            Líder
                        </button>
                        <button class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200"
                                onclick="openChangeStatusModal({{ $route->id }})"
                                title="Cambiar Estado">
                            <i class="fas fa-edit mr-1"></i>
                            Estado
                        </button>
                        <button class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200"
                                onclick="deleteRoute({{ $route->id }})"
                                title="Eliminar">
                            <i class="fas fa-trash mr-1"></i>
                            Eliminar
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                    <i class="fas fa-route text-gray-300 text-6xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No hay rutas registradas</h3>
                    <p class="text-gray-500">Comienza creando tu primera ruta</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<!-- Add Route Modal -->
<div id="addRouteModal" class="fixed inset-0 bg-gray-600/50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-2/3 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-plus text-indigo-500 mr-2"></i>
                    Crear Nueva Ruta
                </h3>
                <button onclick="closeAddRouteModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="addRouteForm" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nombre de la Ruta *</label>
                        <input type="text" id="name" name="name" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Fecha *</label>
                        <input type="date" id="date" name="date" min="{{ date('Y-m-d') }}" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="origin" class="block text-sm font-medium text-gray-700 mb-1">Origen *</label>
                        <input type="text" id="origin" name="origin" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="destination" class="block text-sm font-medium text-gray-700 mb-1">Destino *</label>
                        <input type="text" id="destination" name="destination" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="departure_time" class="block text-sm font-medium text-gray-700 mb-1">Hora de Salida *</label>
                        <input type="time" id="departure_time" name="departure_time" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="arrival_time" class="block text-sm font-medium text-gray-700 mb-1">Hora de Llegada *</label>
                        <input type="time" id="arrival_time" name="arrival_time" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="vehicle_id" class="block text-sm font-medium text-gray-700 mb-1">Vehículo *</label>
                        <select id="vehicle_id" name="vehicle_id" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione un vehículo...</option>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}">{{ $vehicle->plate }} - {{ $vehicle->brand }} {{ $vehicle->model }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="lider_id" class="block text-sm font-medium text-gray-700 mb-1">Líder *</label>
                        <select id="lider_id" name="lider_id" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Seleccione un líder...</option>
                            @foreach($liders as $lider)
                                <option value="{{ $lider->id }}">{{ $lider->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="capacity_limit" class="block text-sm font-medium text-gray-700 mb-1">Límite de Capacidad *</label>
                        <input type="number" id="capacity_limit" name="capacity_limit" min="1" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Precio</label>
                        <input type="number" id="price" name="price" min="0" step="0.01" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
                
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                    <textarea id="description" name="description" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeAddRouteModal()" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <i class="fas fa-save mr-2"></i>
                        Crear Ruta
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Modal functions
    function openAddRouteModal() {
        document.getElementById('addRouteModal').classList.remove('hidden');
    }
    
    function closeAddRouteModal() {
        document.getElementById('addRouteModal').classList.add('hidden');
    }
    
    function openAssignLiderModal(routeId) {
        // Implement assign lider modal
        alert('Funcionalidad de asignar líder en desarrollo');
    }
    
    function openChangeStatusModal(routeId) {
        // Implement change status modal
        alert('Funcionalidad de cambiar estado en desarrollo');
    }
    
    function deleteRoute(routeId) {
        if (confirm('¿Estás seguro de que deseas eliminar esta ruta?')) {
            // Implement delete functionality
            alert('Funcionalidad de eliminar ruta en desarrollo');
        }
    }
    
    // Form submission
    document.getElementById('addRouteForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Implement form submission
        alert('Funcionalidad de crear ruta en desarrollo');
    });
    
    // Close modal when clicking outside
    document.getElementById('addRouteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeAddRouteModal();
        }
    });
</script>
@endsection 