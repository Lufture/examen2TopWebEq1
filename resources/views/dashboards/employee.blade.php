@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-3">Dashboard Empleado</h1>
            <p class="text-muted">Bienvenido, {{ auth()->user()->name }} - {{ auth()->user()->store->manager->full_name ?? 'Tienda' }}</p>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Mis Rentas Activas</h5>
                    {{-- <h2 class="mb-0">{{ $stats['my_rentals'] }}</h2> --}}
                    <small>Pendientes de devolución</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Clientes de la Tienda</h5>
                    {{-- <h2 class="mb-0">{{ $stats['store_customers'] }}</h2> --}}
                    <small>Clientes activos</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Mis Acciones Hoy</h5>
                    {{-- <h2 class="mb-0">{{ $stats['my_actions_today'] }}</h2> --}}
                    <small>Actividades registradas</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Actividad Reciente de la Tienda -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Actividad Reciente de la Tienda</h5>
                    <a href="{{ route('activity-logs.index') }}" class="btn btn-sm btn-primary">Ver Todos los Logs</a>
                </div>
                <div class="card-body">
                    @if($recentActivity->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentActivity as $log)
                                <div class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                {{ $log->action_name }}
                                                <span class="badge
                                                    @if($log->severity === 'error' || $log->severity === 'critical') bg-danger
                                                    @elseif($log->severity === 'warning') bg-warning
                                                    @else bg-info
                                                    @endif">
                                                    {{ $log->severity }}
                                                </span>
                                            </h6>
                                            <p class="mb-1 text-muted small">{{ $log->description }}</p>
                                            <small class="text-muted">
                                                Por {{ $log->user?->name ?? 'Sistema' }} •
                                                {{ $log->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-center text-muted">No hay actividad reciente</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Accesos Rápidos -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Accesos Rápidos</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{-- {{ route('rentals.index') }} --}}" class="btn btn-outline-primary">
                            <i class="bi bi-film"></i> Gestionar Rentas
                        </a>
                        <a href="{{ route('customers.index') }}" class="btn btn-outline-success">
                            <i class="bi bi-people"></i> Ver Clientes
                        </a>
                        <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-info">
                            <i class="bi bi-clock-history"></i> Ver Logs
                        </a>
                        <a href="{{ route('profile') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-person"></i> Mi Perfil
                        </a>
                    </div>
                </div>
            </div>

            <!-- Información Personal -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Mi Información</h5>
                </div>
                <div class="card-body">
                    @if(auth()->user()->staff)
                        <p class="mb-2"><strong>Nombre:</strong> {{ auth()->user()->staff->full_name }}</p>
                        <p class="mb-2"><strong>Email:</strong> {{ auth()->user()->email }}</p>
                        <p class="mb-2"><strong>Tienda:</strong> Store #{{ auth()->user()->store_id }}</p>
                        <p class="mb-2"><strong>Último acceso:</strong><br>
                            <small class="text-muted">{{ auth()->user()->last_login_at?->format('d/m/Y H:i') ?? 'N/A' }}</small>
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection