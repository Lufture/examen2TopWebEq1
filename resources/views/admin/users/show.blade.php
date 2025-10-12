@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1>{{ $user->name }}</h1>
                    <p class="text-muted">{{ $user->email }}</p>
                </div>
                <div>
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning me-2">
                        <i class="bi bi-pencil"></i> Editar
                    </a>
                    
                    <form method="POST" action="{{ route('users.destroy', $user) }}" style="display: inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="btn btn-danger me-2"
                                onclick="return confirm('⚠️ ATENCIÓN ⚠️\n\n¿Está COMPLETAMENTE SEGURO de eliminar al usuario {{ $user->name }}?\n\nEsta acción:\n- Eliminará permanentemente el usuario\n- No se puede deshacer\n- Puede afectar registros relacionados\n\n¿Continuar con la eliminación?')">
                            <i class="bi bi-trash"></i> Eliminar
                        </button>
                    </form>
                    
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h3 class="mb-0">{{ $stats['total_logs'] }}</h3>
                    <small class="text-muted">Total de Logs</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h3 class="mb-0">{{ $stats['logs_today'] }}</h3>
                    <small class="text-muted">Logs Hoy</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h3 class="mb-0">{{ $stats['total_sessions'] }}</h3>
                    <small class="text-muted">Sesiones Totales</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h3 class="mb-0">{{ $stats['active_sessions'] }}</h3>
                    <small class="text-muted">Sesiones Activas</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Información de la Cuenta -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Información de la Cuenta</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>ID:</strong> {{ $user->id }}
                    </p>
                    <p class="mb-2">
                        <strong>Nombre:</strong> {{ $user->name }}
                    </p>
                    <p class="mb-2">
                        <strong>Email:</strong> {{ $user->email }}
                    </p>
                    <p class="mb-2">
                        <strong>Rol:</strong><br>
                        <span class="badge
                            @if($user->role === 'administrador') bg-danger
                            @elseif($user->role === 'empleado') bg-info
                            @else bg-success
                            @endif">
                            {{ ucfirst($user->role) }}
                        </span>
                    </p>
                    <p class="mb-2">
                        <strong>Estado:</strong><br>
                        @if($user->is_active)
                            <span class="badge bg-success">Activo</span>
                        @else
                            <span class="badge bg-danger">Inactivo</span>
                        @endif
                    </p>
                    <p class="mb-2">
                        <strong>Email Verificado:</strong><br>
                        @if($user->email_verified_at)
                            <small class="text-success"><i class="bi bi-check-circle"></i> Sí</small>
                        @else
                            <small class="text-warning"><i class="bi bi-exclamation-circle"></i> No</small>
                        @endif
                    </p>
                    <p class="mb-0">
                        <strong>Registrado:</strong><br>
                        <small class="text-muted">{{ $user->created_at->format('d/m/Y H:i') }}</small>
                    </p>
                </div>
            </div>

            <!-- Acciones -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Acciones</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('users.toggle-status', $user) }}" class="mb-2">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-warning w-100">
                            @if($user->is_active)
                                <i class="bi bi-lock"></i> Desactivar Usuario
                            @else
                                <i class="bi bi-unlock"></i> Activar Usuario
                            @endif
                        </button>
                    </form>
                    <form method="POST" action="{{ route('users.destroy', $user) }}"
                          onsubmit="return confirm('¿Estás seguro? Esta acción no puede revertirse.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-trash"></i> Eliminar Usuario
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Información de Sakila -->
        <div class="col-md-4">
            @if($user->customer)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Información de Cliente</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><strong>ID Cliente:</strong> {{ $user->customer->customer_id }}</p>
                        <p class="mb-2"><strong>Nombre:</strong> {{ $user->customer->full_name }}</p>
                        <p class="mb-2"><strong>Email Sakila:</strong> {{ $user->customer->email }}</p>
                        <p class="mb-2"><strong>Tienda:</strong> Store #{{ $user->customer->store_id }}</p>
                        <p class="mb-2">
                            <strong>Estado:</strong>
                            @if($user->customer->active)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-danger">Inactivo</span>
                            @endif
                        </p>
                        <p class="mb-0"><strong>Desde:</strong> {{ $user->customer->create_date?->format('d/m/Y') }}</p>
                    </div>
                </div>
            @endif

            @if($user->staff)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Información de Empleado</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><strong>ID Staff:</strong> {{ $user->staff->staff_id }}</p>
                        <p class="mb-2"><strong>Nombre:</strong> {{ $user->staff->full_name }}</p>
                        <p class="mb-2"><strong>Email Sakila:</strong> {{ $user->staff->email }}</p>
                        <p class="mb-2"><strong>Username:</strong> {{ $user->staff->username }}</p>
                        <p class="mb-2"><strong>Tienda:</strong> Store #{{ $user->staff->store_id }}</p>
                        <p class="mb-0">
                            <strong>Estado:</strong>
                            @if($user->staff->active)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-danger">Inactivo</span>
                            @endif
                        </p>
                    </div>
                </div>
            @endif

            @if($user->store)
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Tienda Asociada</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><strong>Tienda ID:</strong> {{ $user->store->store_id }}</p>
                        <p class="mb-0"><strong>Manager:</strong> {{ $user->store->manager->full_name ?? 'N/A' }}</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Actividad Reciente -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Última Actividad</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Último Acceso:</strong><br>
                        <small class="text-muted">{{ $user->last_login_at?->format('d/m/Y H:i:s') ?? 'Nunca' }}</small>
                    </p>
                    <p class="mb-0">
                        <strong>Sesiones Activas:</strong><br>
                        <small class="text-muted">{{ $user->sessions()->active()->count() }}</small>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Logs Recientes del Usuario -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Logs Recientes (últimas 20 actividades)</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Acción</th>
                                    <th>Descripción</th>
                                    <th>IP</th>
                                    <th>Severidad</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentLogs as $log)
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary">{{ $log->action_type }}</span>
                                        </td>
                                        <td>
                                            <small>{{ Str::limit($log->description, 50) }}</small>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $log->ip_address }}</small>
                                        </td>
                                        <td>
                                            <span class="badge
                                                @if($log->severity === 'error' || $log->severity === 'critical') bg-danger
                                                @elseif($log->severity === 'warning') bg-warning
                                                @else bg-info
                                                @endif">
                                                {{ $log->severity }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $log->created_at->format('d/m/Y H:i') }}</small>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <p class="text-muted mb-0">No hay actividad registrada</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection