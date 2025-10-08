@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-3">Dashboard Administrador</h1>
            <p class="text-muted">Bienvenido, {{ auth()->user()->name }}</p>
        </div>
    </div>

    <!-- Estadísticas Generales -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Usuarios Totales</h5>
                    <h2 class="mb-0">{{ $stats['total_users'] }}</h2>
                    <small>{{ $stats['active_users'] }} activos</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Sesiones Activas</h5>
                    <h2 class="mb-0">{{ $stats['active_sessions'] }}</h2>
                    <small>En este momento</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Logs de Actividad</h5>
                    <h2 class="mb-0">{{ $stats['logs_today'] }}</h2>
                    <small>{{ $stats['logs_week'] }} esta semana</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Actividad Reciente -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Actividad Reciente</h5>
                    <a href="{{ route('admin.activity-logs') }}" class="btn btn-sm btn-primary">Ver Todo</a>
                </div>
                <div class="card-body">
                    @if($recentLogs->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentLogs as $log)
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

        <!-- Sesiones Activas -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Sesiones Activas</h5>
                    <a href="{{ route('admin.sessions') }}" class="btn btn-sm btn-outline-primary">Ver Todo</a>
                </div>
                <div class="card-body">
                    @if($activeSessions->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($activeSessions as $session)
                                <div class="list-group-item px-0">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $session->user->name }}</h6>
                                            <small class="text-muted d-block">
                                                {{ $session->user->role }}
                                            </small>
                                            <small class="text-muted">
                                                Activo hace {{ $session->last_activity->diffForHumans() }}
                                            </small>
                                        </div>
                                        <span class="badge bg-success">Online</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-center text-muted">No hay sesiones activas</p>
                    @endif
                </div>
            </div>

            <!-- Accesos Rápidos -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Accesos Rápidos</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-people"></i> Gestionar Usuarios
                        </a>
                        <a href="{{ route('admin.activity-logs') }}" class="btn btn-outline-info">
                            <i class="bi bi-clock-history"></i> Ver Logs
                        </a>
                        <a href="{{ route('admin.reports') }}" class="btn btn-outline-success">
                            <i class="bi bi-bar-chart"></i> Reportes
                        </a>
                        <a href="{{ route('admin.sessions') }}" class="btn btn-outline-warning">
                            <i class="bi bi-broadcast"></i> Sesiones
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection