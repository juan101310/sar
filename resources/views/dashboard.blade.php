@extends('layouts.app')

@section('title', 'Dashboard - Sistema SAR')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            <p class="mt-2 text-gray-600">Bienvenido al Sistema de Gestión SAR</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800">
                <i class="fas fa-user-tie mr-2"></i>
                {{ auth()->user()->role == 'admin' ? 'Administrador' : 'Líder' }}
            </span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Vehicles -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Vehículos</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_vehicles'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-car text-green-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-green-600 font-medium">
                    <i class="fas fa-arrow-up mr-1"></i>
                    {{ $stats['active_vehicles'] }} activos
                </span>
            </div>
        </div>

        <!-- Total Routes -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Rutas</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_routes'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-route text-blue-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-blue-600 font-medium">
                    <i class="fas fa-play-circle mr-1"></i>
                    {{ $stats['active_routes'] }} activas
                </span>
            </div>
        </div>

        <!-- Total Attendances -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Asistencias</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_attendances'] }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-yellow-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-yellow-600 font-medium">
                    <i class="fas fa-check-circle mr-1"></i>
                    {{ $stats['confirmed_attendances'] }} confirmadas
                </span>
            </div>
        </div>

        <!-- Total Users -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Usuarios</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_users'] }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user text-purple-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-sm text-purple-600 font-medium">
                    <i class="fas fa-user-tie mr-1"></i>
                    {{ $stats['total_liders'] }} líderes
                </span>
            </div>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Active Vehicles -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-green-100">Vehículos Activos</p>
                    <p class="text-3xl font-bold mt-2">{{ $stats['active_vehicles'] }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-white text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Active Routes -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-100">Rutas Activas</p>
                    <p class="text-3xl font-bold mt-2">{{ $stats['active_routes'] }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-play-circle text-white text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Confirmed Attendances -->
        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-yellow-100">Asistencias Confirmadas</p>
                    <p class="text-3xl font-bold mt-2">{{ $stats['confirmed_attendances'] }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-check text-white text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Leaders -->
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-purple-100">Total Líderes</p>
                    <p class="text-3xl font-bold mt-2">{{ $stats['total_liders'] }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-tie text-white text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Data Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Routes -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-route text-blue-500 mr-2"></i>
                    Rutas Recientes
                </h3>
            </div>
            <div class="p-6">
                @forelse($recent_routes as $route)
                    <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-b-0">
                        <div class="flex-1">
                            <h4 class="text-sm font-medium text-gray-900">{{ $route->name }}</h4>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $route->origin }} → {{ $route->destination }}
                            </p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $route->status == 'active' ? 'bg-green-100 text-green-800' : 
                               ($route->status == 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ ucfirst($route->status) }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <i class="fas fa-route text-gray-300 text-4xl mb-3"></i>
                        <p class="text-gray-500">No hay rutas recientes</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Vehicles -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-car text-green-500 mr-2"></i>
                    Vehículos Recientes
                </h3>
            </div>
            <div class="p-6">
                @forelse($recent_vehicles as $vehicle)
                    <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-b-0">
                        <div class="flex-1">
                            <h4 class="text-sm font-medium text-gray-900">{{ $vehicle->plate }}</h4>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->year }})
                            </p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $vehicle->status == 'active' ? 'bg-green-100 text-green-800' : 
                               ($vehicle->status == 'maintenance' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ ucfirst($vehicle->status) }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <i class="fas fa-car text-gray-300 text-4xl mb-3"></i>
                        <p class="text-gray-500">No hay vehículos recientes</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Acciones Rápidas</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('vehicles.create') }}" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors duration-200">
                    <i class="fas fa-plus text-blue-600 text-lg mr-3"></i>
                    <span class="text-blue-900 font-medium">Nuevo Vehículo</span>
                </a>
                <a href="{{ route('routes.create') }}" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors duration-200">
                    <i class="fas fa-route text-green-600 text-lg mr-3"></i>
                    <span class="text-green-900 font-medium">Nueva Ruta</span>
                </a>
                <a href="{{ route('attendances.create') }}" class="flex items-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors duration-200">
                    <i class="fas fa-users text-yellow-600 text-lg mr-3"></i>
                    <span class="text-yellow-900 font-medium">Nueva Asistencia</span>
                </a>
                <a href="{{ route('attendances.index') }}" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors duration-200">
                    <i class="fas fa-users text-purple-600 text-lg mr-3"></i>
                    <span class="text-purple-900 font-medium">Ver Asistencias</span>
                </a>
            @else
                <a href="{{ route('routes.my') }}" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors duration-200">
                    <i class="fas fa-route text-blue-600 text-lg mr-3"></i>
                    <span class="text-blue-900 font-medium">Ver Mis Rutas</span>
                </a>
                <a href="{{ route('attendances.my') }}" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors duration-200">
                    <i class="fas fa-users text-green-600 text-lg mr-3"></i>
                    <span class="text-green-900 font-medium">Ver Mis Asistencias</span>
                </a>
            @endif
        </div>
    </div>
</div>
@endsection 