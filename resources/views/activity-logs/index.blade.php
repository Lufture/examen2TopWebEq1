@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-3">Logs de Actividad - Mi Tienda</h1>
            <p class="text-muted">Actividad de la tienda Store #{{ auth()->user()->store_id }}</p>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Filtros</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('activity-logs.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">Tipo de Acción</label>
                            <select name="action_type" class="form-select">
                                <option value="">Todos</option>
                                <option value="login" {{ request('action_type') === 'login' ? 'selected' : '' }}>Login</option>
                                <option value="logout" {{ request('action_type') === 'logout' ? 'selected' : '' }}>Logout</option>
                                <option value="rental_create" {{ request('action_type') === 'rental_create' ? 'selected' : '' }}>Renta</option>
                                <option value="rental_return" {{ request('action_type') === 'rental_return' ? 'selected' : '' }}>Devolución</option>
                                <option value="payment_create" {{ request('action_type') === 'payment_create' ? 'selected' : '' }}>Pago</option>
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
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">Desde</label>
                            <input type="date" name="date_from" class="form-control"
                                value="{{ request('date_from') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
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
                <a href="{{ route('activity-logs.index') }}" class="btn btn-secondary btn-sm">Limpiar Filtros</a>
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
                            <th>Usuario</th>
                            <th>Acción</th>
                            <th>Descripción</th>
                            <th>IP</th>
                            <th>Severidad</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>
                                    @if($log->user)
                                        <strong>{{ $log->user->name }}</strong>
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
                                        @if($log->severity === 'error') bg-danger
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
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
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