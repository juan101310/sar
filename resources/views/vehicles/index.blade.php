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
        <button class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-green-500 border border-transparent rounded-md font-medium text-sm text-black hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors" 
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
                <i class="fas fa-list text-black mr-2"></i>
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
                        <tr class="hover:bg-gray-50" data-vehicle-id="{{ $vehicle->id }}">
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
                                    {{ $vehicle->status == 'active' ? 'Activo' : ($vehicle->status == 'maintenance' ? 'Mantenimiento' : 'Inactivo') }}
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
                                    <button class="text-black hover:text-gray-800" 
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
                                            onclick="confirmDeleteVehicle({{ $vehicle->id }})"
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
    <div class="relative top-10 bottom-10 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white min-h-fit max-h-[90vh] overflow-y-auto">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-plus text-black mr-2"></i>
                    Agregar Nuevo Vehículo
                </h3>
                <button onclick="closeAddVehicleModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="addVehicleForm" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="plate" class="block text-sm font-medium text-gray-700 mb-1">Placa *</label>
                        <input type="text" id="plate" name="plate" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                    </div>
                    <div>
                        <label for="brand" class="block text-sm font-medium text-gray-700 mb-1">Marca *</label>
                        <input type="text" id="brand" name="brand" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="model" class="block text-sm font-medium text-gray-700 mb-1">Modelo *</label>
                        <input type="text" id="model" name="model" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                    </div>
                    <div>
                        <label for="year" class="block text-sm font-medium text-gray-700 mb-1">Año *</label>
                        <input type="number" id="year" name="year" min="1900" max="{{ date('Y') + 1 }}" value="{{ date('Y') }}" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="color" class="block text-sm font-medium text-gray-700 mb-1">Color *</label>
                        <input type="text" id="color" name="color" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                    </div>
                    <div>
                        <label for="capacity" class="block text-sm font-medium text-gray-700 mb-1">Capacidad *</label>
                        <input type="text" id="capacity" name="capacity" placeholder="Ej: 15 pasajeros" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                    </div>
                </div>
                
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                    <textarea id="description" name="description" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black"></textarea>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeAddVehicleModal()" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        Cancelar
                    </button>
                    <button type="submit" ...
                        class="inline-flex items-center px-4 py-2 bg-black border border-transparent rounded-md font-medium text-sm text-white shadow-sm hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black transition-colors">
                        <i class="fas fa-save mr-2"></i>
                        Guardar Vehículo
                    </button>

                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Vehicle Modal -->
<div id="editVehicleModal" class="fixed inset-0 bg-gray-600/50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 bottom-10 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white min-h-fit max-h-[90vh] overflow-y-auto">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-edit text-black mr-2"></i>
                    Editar Vehículo
                </h3>
                <button onclick="closeEditVehicleModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="editVehicleForm" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" id="editVehicleId" name="vehicle_id">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="editPlate" class="block text-sm font-medium text-gray-700 mb-1">Placa *</label>
                        <input type="text" id="editPlate" name="plate" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                    </div>
                    <div>
                        <label for="editBrand" class="block text-sm font-medium text-gray-700 mb-1">Marca *</label>
                        <input type="text" id="editBrand" name="brand" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="editModel" class="block text-sm font-medium text-gray-700 mb-1">Modelo *</label>
                        <input type="text" id="editModel" name="model" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                    </div>
                    <div>
                        <label for="editYear" class="block text-sm font-medium text-gray-700 mb-1">Año *</label>
                        <input type="number" id="editYear" name="year" min="1900" max="{{ date('Y') + 1 }}" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="editColor" class="block text-sm font-medium text-gray-700 mb-1">Color *</label>
                        <input type="text" id="editColor" name="color" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                    </div>
                    <div>
                        <label for="editCapacity" class="block text-sm font-medium text-gray-700 mb-1">Capacidad *</label>
                        <input type="text" id="editCapacity" name="capacity" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                    </div>
                </div>

                <div>
                    <label for="editStatus" class="block text-sm font-medium text-gray-700 mb-1">Estado *</label>
                    <select id="editStatus" name="status" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                        <option value="active">Activo</option>
                        <option value="maintenance">En Mantenimiento</option>
                        <option value="inactive">Inactivo</option>
                    </select>
                </div>
                
                <div>
                    <label for="editDescription" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                    <textarea id="editDescription" name="description" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black"></textarea>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeEditVehicleModal()" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        Cancelar
                    </button>
                    <button type="submit" id="editVehicleBtn"
                            class="px-4 py-2 bg-black text-white rounded-md hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-black">
                        <i class="fas fa-save mr-2"></i>
                        Actualizar Vehículo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Assign Route Modal -->
<div id="assignRouteModal" class="fixed inset-0 bg-gray-600/50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 shadow-lg rounded-md bg-white min-h-fit">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-route text-black mr-2"></i>
                    Asignar Ruta a Vehículo
                </h3>
                <button onclick="closeAssignRouteModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="assignRouteForm" class="space-y-4">
                @csrf
                <input type="hidden" id="assignVehicleId" name="vehicle_id">
                
                <div>
                    <label for="routeSelect" class="block text-sm font-medium text-gray-700 mb-1">Seleccionar Ruta *</label>
                    <select id="routeSelect" name="route_id" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                        <option value="">Seleccionar una ruta...</option>
                        <!-- Las rutas se cargarán dinámicamente -->
                    </select>
                </div>
                
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200 bg-gray-50 -mx-5 px-5 pb-5 mt-6">
                    <button type="button" onclick="closeAssignRouteModal()" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors">
                        Cancelar
                    </button>
                    <button class="text-black hover:text-black" 
                            onclick="openAssignRouteModal({{ $vehicle->id }})"
                            title="Asignar Ruta">
                        <i class="fas fa-route"></i>
                    </button>

                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-gray-600/50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/3 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Confirmar Eliminación</h3>
            <p class="text-sm text-gray-500 mb-4">
                ¿Estás seguro de que deseas eliminar este vehículo? Esta acción no se puede deshacer.
            </p>
            
            <div class="flex justify-center space-x-3">
                <button onclick="closeDeleteModal()" 
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    Cancelar
                </button>
                <button onclick="deleteVehicle()" id="confirmDeleteBtn"
                        class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                    <i class="fas fa-trash mr-2"></i>
                    Eliminar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Notification Toast -->
<div id="notification" class="fixed top-4 right-4 bg-white border border-gray-200 rounded-lg shadow-lg p-4 hidden z-50">
    <div class="flex items-center">
        <div id="notificationIcon" class="flex-shrink-0 mr-3">
            <i class="fas fa-check-circle text-green-500"></i>
        </div>
        <div>
            <p id="notificationTitle" class="text-sm font-medium text-gray-900">Éxito</p>
            <p id="notificationMessage" class="text-sm text-gray-500">Operación completada</p>
        </div>
        <button onclick="hideNotification()" class="ml-4 text-gray-400 hover:text-gray-600">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>

<script>
    // Global variables
    let vehicleToDelete = null;
    let vehiclesData = @json($vehicles->toArray());
    
    // Modal functions
    function openAddVehicleModal() {
        document.getElementById('addVehicleModal').classList.remove('hidden');
        document.getElementById('addVehicleForm').reset();
    }
    
    function closeAddVehicleModal() {
        document.getElementById('addVehicleModal').classList.add('hidden');
    }
    
    function openEditVehicleModal(vehicleId) {
        // Find vehicle data from the vehicles collection
        const vehicle = vehiclesData.find(v => v.id == vehicleId);
        if (vehicle) {
            document.getElementById('editVehicleId').value = vehicle.id;
            document.getElementById('editPlate').value = vehicle.plate;
            document.getElementById('editBrand').value = vehicle.brand;
            document.getElementById('editModel').value = vehicle.model;
            document.getElementById('editYear').value = vehicle.year;
            document.getElementById('editColor').value = vehicle.color;
            document.getElementById('editCapacity').value = vehicle.capacity;
            document.getElementById('editStatus').value = vehicle.status;
            document.getElementById('editDescription').value = vehicle.description || '';
        }
        
        document.getElementById('editVehicleModal').classList.remove('hidden');
    }
    
    function closeEditVehicleModal() {
        document.getElementById('editVehicleModal').classList.add('hidden');
    }
    
    function openAssignRouteModal(vehicleId) {
        document.getElementById('assignVehicleId').value = vehicleId;
        document.getElementById('routeSelect').value = '';
        // Aquí cargarías las rutas disponibles desde el servidor
        document.getElementById('assignRouteModal').classList.remove('hidden');
    }
    
    function closeAssignRouteModal() {
        document.getElementById('assignRouteModal').classList.add('hidden');
    }
    
    function confirmDeleteVehicle(vehicleId) {
        vehicleToDelete = vehicleId;
        document.getElementById('deleteModal').classList.remove('hidden');
    }
    
    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
        vehicleToDelete = null;
    }
    
    // Utility functions
    function showNotification(type, title, message) {
        const notification = document.getElementById('notification');
        const icon = document.getElementById('notificationIcon');
        const titleEl = document.getElementById('notificationTitle');
        const messageEl = document.getElementById('notificationMessage');
        
        // Set icon based on type
        if (type === 'success') {
            icon.innerHTML = '<i class="fas fa-check-circle text-green-500"></i>';
        } else if (type === 'error') {
            icon.innerHTML = '<i class="fas fa-exclamation-circle text-red-500"></i>';
        } else if (type === 'warning') {
            icon.innerHTML = '<i class="fas fa-exclamation-triangle text-yellow-500"></i>';
        }
        
        titleEl.textContent = title;
        messageEl.textContent = message;
        notification.classList.remove('hidden');
        
        // Auto hide after 3 seconds
        setTimeout(() => {
            hideNotification();
        }, 3000);
    }
    
    function hideNotification() {
        document.getElementById('notification').classList.add('hidden');
    }
    
    // Form submissions
    document.getElementById('addVehicleForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const addBtn = document.getElementById('addVehicleBtn');
        const originalText = addBtn.innerHTML;
        
        try {
            addBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Guardando...';
            addBtn.disabled = true;
            
            const response = await fetch('{{ route("vehicles.store") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            });
            
            const result = await response.json();
            
            if (response.ok && result.success) {
                showNotification('success', 'Éxito', result.message);
                closeAddVehicleModal();
                location.reload(); // Recargar la página para mostrar los cambios
            } else {
                let errorMessage = result.message || 'Error al guardar el vehículo';
                if (result.errors) {
                    errorMessage = Object.values(result.errors).flat().join(', ');
                }
                showNotification('error', 'Error', errorMessage);
            }
            
        } catch (error) {
            console.error('Error:', error);
            showNotification('error', 'Error', 'Error de conexión al servidor');
        } finally {
            addBtn.innerHTML = originalText;
            addBtn.disabled = false;
        }
    });
    
    document.getElementById('editVehicleForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const vehicleId = formData.get('vehicle_id');
        const editBtn = document.getElementById('editVehicleBtn');
        const originalText = editBtn.innerHTML;
        
        try {
            editBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Actualizando...';
            editBtn.disabled = true;
            
            const response = await fetch(`{{ url('vehicles') }}/${vehicleId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            });
            
            const result = await response.json();
            
            if (response.ok && result.success) {
                showNotification('success', 'Éxito', result.message || 'Vehículo actualizado exitosamente');
                closeEditVehicleModal();
                location.reload(); // Recargar la página para mostrar los cambios
            } else {
                let errorMessage = result.message || 'Error al actualizar el vehículo';
                if (result.errors) {
                    errorMessage = Object.values(result.errors).flat().join(', ');
                }
                showNotification('error', 'Error', errorMessage);
            }
            
        } catch (error) {
            console.error('Error:', error);
            showNotification('error', 'Error', 'Error de conexión al servidor');
        } finally {
            editBtn.innerHTML = originalText;
            editBtn.disabled = false;
        }
    });
    
    document.getElementById('assignRouteForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const vehicleId = formData.get('vehicle_id');
        const routeId = formData.get('route_id');
        const assignBtn = document.getElementById('assignRouteBtn');
        const originalText = assignBtn.innerHTML;
        
        try {
            assignBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Asignando...';
            assignBtn.disabled = true;
            
            const response = await fetch(`{{ url('vehicles') }}/${vehicleId}/assign-route`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    route_id: routeId
                })
            });
            
            const result = await response.json();
            
            if (response.ok && result.success) {
                showNotification('success', 'Éxito', result.message);
                closeAssignRouteModal();
                location.reload(); // Recargar la página para mostrar los cambios
            } else {
                showNotification('error', 'Error', result.message || 'Error al asignar la ruta');
            }
            
        } catch (error) {
            console.error('Error:', error);
            showNotification('error', 'Error', 'Error de conexión al servidor');
        } finally {
            assignBtn.innerHTML = originalText;
            assignBtn.disabled = false;
        }
    });
    
    async function deleteVehicle() {
        if (!vehicleToDelete) return;
        
        const deleteBtn = document.getElementById('confirmDeleteBtn');
        const originalText = deleteBtn.innerHTML;
        
        try {
            deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Eliminando...';
            deleteBtn.disabled = true;
            
            const response = await fetch(`{{ url('vehicles') }}/${vehicleToDelete}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            
            const result = await response.json();
            
            if (response.ok && result.success) {
                showNotification('success', 'Éxito', result.message);
                closeDeleteModal();
                location.reload(); // Recargar la página para mostrar los cambios
            } else {
                showNotification('error', 'Error', result.message || 'Error al eliminar el vehículo');
            }
            
        } catch (error) {
            console.error('Error:', error);
            showNotification('error', 'Error', 'Error de conexión al servidor');
        } finally {
            deleteBtn.innerHTML = originalText;
            deleteBtn.disabled = false;
        }
    }
    
    // Close modals when clicking outside
    document.getElementById('addVehicleModal').addEventListener('click', function(e) {
        if (e.target === this) closeAddVehicleModal();
    });
    
    document.getElementById('editVehicleModal').addEventListener('click', function(e) {
        if (e.target === this) closeEditVehicleModal();
    });
    
    document.getElementById('assignRouteModal').addEventListener('click', function(e) {
        if (e.target === this) closeAssignRouteModal();
    });
    
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAddVehicleModal();
            closeEditVehicleModal();
            closeAssignRouteModal();
            closeDeleteModal();
            hideNotification();
        }
    });
    
    // Load available routes for assignment
    async function loadAvailableRoutes() {
        try {
            // Aquí cargarías las rutas desde el servidor
            // Por ahora usamos datos de ejemplo
            const routes = [
                {id: 1, name: 'Ruta Norte'},
                {id: 2, name: 'Ruta Sur'}, 
                {id: 3, name: 'Ruta Centro'},
                {id: 4, name: 'Ruta Oriente'}
            ];
            
            const select = document.getElementById('routeSelect');
            select.innerHTML = '<option value="">Seleccionar una ruta...</option>';
            
            routes.forEach(route => {
                const option = document.createElement('option');
                option.value = route.id;
                option.textContent = route.name;
                select.appendChild(option);
            });
            
        } catch (error) {
            console.error('Error loading routes:', error);
        }
    }
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadAvailableRoutes();
    });
</script>
@endsection