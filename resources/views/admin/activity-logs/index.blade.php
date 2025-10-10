@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-3">Logs de Actividad</h1>

            <!-- Estadísticas -->
            @if(isset($stats))
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="mb-0">{{ $stats['total'] }}</h3>
                            <small class="text-muted">Total de Logs</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="mb-0">{{ $stats['today'] }}</h3>
                            <small class="text-muted">Hoy</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <h3 class="mb-0">{{ $stats['warnings'] }}</h3>
                            <small>Advertencias</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body text-center">
                            <h3 class="mb-0">{{ $stats['errors'] }}</h3>
                            <small>Errores</small>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Filtros</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.activity-logs') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">Buscar</label>
                            <input type="text" name="search" class="form-control"
                                   value="{{ request('search') }}"
                                   placeholder="Buscar en logs...">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">Tipo de Acción</label>
                            <select name="action_type" class="form-select">
                                <option value="">Todos</option>
                                <option value="login" {{ request('action_type') === 'login' ? 'selected' : '' }}>Login</option>
                                <option value="logout" {{ request('action_type') === 'logout' ? 'selected' : '' }}>Logout</option>
                                <option value="register" {{ request('action_type') === 'register' ? 'selected' : '' }}>Registro</option>
                                <option value="rental_create" {{ request('action_type') === 'rental_create' ? 'selected' : '' }}>Renta</option>
                                <option value="payment_create" {{ request('action_type') === 'payment_create' ? 'selected' : '' }}>Pago</option>
                                <option value="user_update" {{ request('action_type') === 'user_update' ? 'selected' : '' }}>Actualización</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">Severidad</label>
                            <select name="severity" class="form-select">
                                <option value="">Todas</option>
                                <option value="info" {{ request('severity') === 'info' ? 'selected' : '' }}>Info</option>
                                <option value="warning" {{ request('severity') === 'warning' ? 'selected' : '' }}>Warning</option>
                                <option value="error" {{ request('severity') === 'error' ? 'selected' : '' }}>Error</option>
                                <option value="critical" {{ request('severity') === 'critical' ? 'selected' : '' }}>Critical</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">Desde</label>
                            <input type="date" name="date_from" class="form-control"
                                   value="{{ request('date_from') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">Hasta</label>
                            <input type="date" name="date_to" class="form-control"
                                   value="{{ request('date_to') }}">
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="mb-3">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                        </div>
                    </div>
                </div>
            </form>
            <div class="text-end">
                <a href="{{ route('admin.activity-logs') }}" class="btn btn-secondary btn-sm">Limpiar Filtros</a>
                <a href="{{ route('admin.reports.export') }}?{{ http_build_query(request()->all()) }}"
                   class="btn btn-success btn-sm">
                    <i class="bi bi-download"></i> Exportar CSV
                </a>
            </div>
        </div>
    </div>

    <!-- Tabla de Logs -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Registros ({{ $logs->total() }})</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Acción</th>
                            <th>Descripción</th>
                            <th>IP</th>
                            <th>Severidad</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>{{ $log->id }}</td>
                                <td>
                                    @if($log->user)
                                        <a href="{{ route('users.show', $log->user) }}">
                                            {{ $log->user->name }}
                                        </a>
                                        <br>
                                        <small class="text-muted">{{ $log->user->role }}</small>
                                    @else
                                        <span class="text-muted">Sistema</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $log->action_type }}</span>
                                    <br>
                                    <small>{{ $log->action_name }}</small>
                                </td>
                                <td>
                                    <small>{{ Str::limit($log->description, 60) }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $log->ip_address }}</small>
                                </td>
                                <td>
                                    <span class="badge
                                        @if($log->severity === 'critical') bg-danger
                                        @elseif($log->severity === 'error') bg-danger
                                        @elseif($log->severity === 'warning') bg-warning
                                        @else bg-info
                                        @endif">
                                        {{ $log->severity }}
                                    </span>
                                </td>
                                <td>
                                    <small>{{ $log->created_at->format('d/m/Y H:i') }}</small>
                                    <br>
                                    <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                                </td>
                                <td>
                                    <a href="{{ route('admin.activity-logs.show', $log) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        Ver
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <p class="text-muted mb-0">No se encontraron logs</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($logs->hasPages())
        <div class="card-footer">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection