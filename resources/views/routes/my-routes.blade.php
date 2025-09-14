<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mis Rutas - Sistema SAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            margin: 5px 0;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
        }
        .main-content {
            margin-left: 250px;
        }
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
        }
        .status-badge {
            font-size: 0.8rem;
            padding: 0.4rem 0.8rem;
        }
        .route-card {
            border-left: 4px solid #007bff;
        }
        .route-card.completed {
            border-left-color: #28a745;
        }
        .route-card.cancelled {
            border-left-color: #dc3545;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-route"></i> Sistema SAR
            </a>
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user"></i> {{ auth()->user()->name }}
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user-cog"></i> Perfil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar" style="width: 250px;">
            <div class="p-3">
                <h5 class="text-white mb-4">Menú Principal</h5>
                <nav class="nav flex-column">
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a class="nav-link" href="{{ route('vehicles.index') }}">
                        <i class="fas fa-car"></i> Vehículos
                    </a>
                    <a class="nav-link active" href="{{ route('routes.my') }}">
                        <i class="fas fa-route"></i> Mis Rutas
                    </a>
                    <a class="nav-link" href="{{ route('attendances.my') }}">
                        <i class="fas fa-users"></i> Mis Asistencias
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content flex-grow-1 p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-route"></i> Mis Rutas Asignadas</h2>
                <span class="badge bg-primary fs-6">{{ auth()->user()->name }}</span>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="card-title">{{ $routes->count() }}</h3>
                                    <p class="card-text">Total Mis Rutas</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-route fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="card-title">{{ $routes->where('status', 'active')->count() }}</h3>
                                    <p class="card-text">Activas</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-check-circle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="card-title">{{ $routes->where('status', 'completed')->count() }}</h3>
                                    <p class="card-text">Completadas</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-flag-checkered fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="card-title">{{ $routes->where('status', 'cancelled')->count() }}</h3>
                                    <p class="card-text">Canceladas</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-times-circle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Routes List -->
            <div class="row">
                @forelse($routes as $route)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card route-card {{ $route->status }}">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="card-title mb-0">
                                    <i class="fas fa-route"></i> {{ $route->name }}
                                </h6>
                                <span class="badge status-badge bg-{{ $route->status == 'active' ? 'success' : ($route->status == 'completed' ? 'info' : 'warning') }}">
                                    {{ ucfirst($route->status) }}
                                </span>
                            </div>
                            <div class="card-body">
                                <div class="mb-2">
                                    <strong><i class="fas fa-map-marker-alt text-primary"></i> Origen:</strong>
                                    {{ $route->origin }}
                                </div>
                                <div class="mb-2">
                                    <strong><i class="fas fa-map-marker-alt text-danger"></i> Destino:</strong>
                                    {{ $route->destination }}
                                </div>
                                <div class="mb-2">
                                    <strong><i class="fas fa-calendar"></i> Fecha:</strong>
                                    {{ \Carbon\Carbon::parse($route->date)->format('d/m/Y') }}
                                </div>
                                <div class="mb-2">
                                    <strong><i class="fas fa-clock"></i> Horario:</strong>
                                    {{ \Carbon\Carbon::parse($route->departure_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($route->arrival_time)->format('H:i') }}
                                </div>
                                <div class="mb-2">
                                    <strong><i class="fas fa-car"></i> Vehículo:</strong>
                                    {{ $route->vehicle ? $route->vehicle->plate : 'Sin asignar' }}
                                </div>
                                <div class="mb-2">
                                    <strong><i class="fas fa-users"></i> Capacidad:</strong>
                                    {{ $route->capacity_limit }} pasajeros
                                </div>
                                <div class="mb-2">
                                    <strong><i class="fas fa-user-check"></i> Asistencias:</strong>
                                    {{ $route->attendances->count() }} registradas
                                </div>
                                @if($route->price)
                                    <div class="mb-2">
                                        <strong><i class="fas fa-dollar-sign"></i> Precio:</strong>
                                        ${{ number_format($route->price, 2) }}
                                    </div>
                                @endif
                                @if($route->description)
                                    <div class="mb-2">
                                        <strong><i class="fas fa-info-circle"></i> Descripción:</strong>
                                        <small>{{ $route->description }}</small>
                                    </div>
                                @endif
                            </div>
                            <div class="card-footer">
                                <div class="btn-group btn-group-sm w-100">
                                    <a href="{{ route('attendances.create', ['route_id' => $route->id]) }}" 
                                       class="btn btn-outline-success btn-action"
                                       title="Registrar Asistencia">
                                        <i class="fas fa-user-plus"></i>
                                    </a>
                                    <a href="{{ route('attendances.index', ['route_id' => $route->id]) }}" 
                                       class="btn btn-outline-info btn-action"
                                       title="Ver Asistencias">
                                        <i class="fas fa-users"></i>
                                    </a>
                                    <button class="btn btn-outline-warning btn-action" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#changeStatusModal{{ $route->id }}"
                                            title="Cambiar Estado">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center text-muted">
                                <i class="fas fa-route fa-3x mb-3"></i>
                                <p>No tienes rutas asignadas</p>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Change Status Modals -->
    @foreach($routes as $route)
        <div class="modal fade" id="changeStatusModal{{ $route->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-edit"></i> Cambiar Estado - {{ $route->name }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form class="change-status-form" data-route-id="{{ $route->id }}">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="status{{ $route->id }}" class="form-label">Nuevo Estado</label>
                                <select class="form-select" id="status{{ $route->id }}" name="status" required>
                                    <option value="active" {{ $route->status == 'active' ? 'selected' : '' }}>Activa</option>
                                    <option value="completed" {{ $route->status == 'completed' ? 'selected' : '' }}>Completada</option>
                                    <option value="cancelled" {{ $route->status == 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Actualizar Estado
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Change Status Form
            $('.change-status-form').on('submit', function(e) {
                e.preventDefault();
                let routeId = $(this).data('route-id');
                let status = $(this).find('select').val();
                
                $.ajax({
                    url: '/routes/' + routeId + '/change-status',
                    method: 'POST',
                    data: { status: status },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            location.reload();
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Error al cambiar el estado');
                    }
                });
            });
        });
    </script>
</body>
</html> 