@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1>Detalle de Log #{{ $log->id }}</h1>
                <div>
                    <a href="{{ route('admin.activity-logs') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                        <i class="bi bi-trash"></i> Eliminar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Información Principal -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Información de la Actividad</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong>ID:</strong> {{ $log->id }}
                            </p>
                            <p class="mb-2">
                                <strong>Acción:</strong> <span class="badge bg-secondary">{{ $log->action_type }}</span>
                            </p>
                            <p class="mb-2">
                                <strong>Nombre:</strong> {{ $log->action_name }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong>Severidad:</strong>
                                <span class="badge
                                    @if($log->severity === 'critical') bg-danger
                                    @elseif($log->severity === 'error') bg-danger
                                    @elseif($log->severity === 'warning') bg-warning
                                    @else bg-info
                                    @endif">
                                    {{ $log->severity }}
                                </span>
                            </p>
                            <p class="mb-2">
                                <strong>Fecha:</strong> {{ $log->created_at->format('d/m/Y H:i:s') }}
                            </p>
                            <p class="mb-0">
                                <strong>Hace:</strong> {{ $log->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>

                    <hr>

                    <div>
                        <strong>Descripción:</strong>
                        <p class="mt-2 mb-0">{{ $log->description ?? 'Sin descripción' }}</p>
                    </div>
                </div>
            </div>

            <!-- Información de la Petición -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Información de la Petición HTTP</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong>Método:</strong> <span class="badge bg-info">{{ $log->method ?? 'N/A' }}</span>
                            </p>
                            <p class="mb-0">
                                <strong>URL:</strong><br>
                                <small class="text-muted">{{ Str::limit($log->url, 100) ?? 'N/A' }}</small>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong>IP Address:</strong> {{ $log->ip_address ?? 'N/A' }}
                            </p>
                            <p class="mb-0">
                                <strong>User Agent:</strong><br>
                                <small class="text-muted">{{ Str::limit($log->user_agent, 100) ?? 'N/A' }}</small>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Datos Adicionales (JSON) -->
            @if($log->properties)
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Datos Adicionales</h5>
                    </div>
                    <div class="card-body">
                        <pre class="bg-light p-3 rounded" style="overflow-x: auto;">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    </div>
                </div>
            @endif
        </div>

        <!-- Información del Usuario -->
        <div class="col-md-4">
            <!-- Usuario -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Usuario</h5>
                </div>
                <div class="card-body">
                    @if($log->user)
                        <p class="mb-2">
                            <strong>Nombre:</strong>
                            <a href="{{ route('users.show', $log->user) }}">
                                {{ $log->user->name }}
                            </a>
                        </p>
                        <p class="mb-2">
                            <strong>Email:</strong> {{ $log->user->email }}
                        </p>
                        <p class="mb-2">
                            <strong>Rol:</strong> <span class="badge bg-primary">{{ $log->user->role }}</span>
                        </p>
                        <p class="mb-0">
                            <strong>Estado:</strong>
                            @if($log->user->is_active)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-danger">Inactivo</span>
                            @endif
                        </p>
                    @else
                        <p class="text-muted">Sin usuario asociado (Sistema)</p>
                    @endif
                </div>
            </div>

            <!-- Recurso Afectado -->
            @if($log->loggable_type && $log->loggable_id)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Recurso Afectado</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">
                            <strong>Tipo:</strong> {{ class_basename($log->loggable_type) }}
                        </p>
                        <p class="mb-0">
                            <strong>ID:</strong> {{ $log->loggable_id }}
                        </p>
                    </div>
                </div>
            @endif

            <!-- Acciones -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Acciones</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.activity-logs') }}?user_id={{ $log->user_id }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-funnel"></i> Ver todos los logs de este usuario
                        </a>
                        <a href="{{ route('admin.activity-logs') }}?action_type={{ $log->action_type }}" class="btn btn-outline-info btn-sm">
                            <i class="bi bi-funnel"></i> Ver esta acción
                        </a>
                        <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="bi bi-trash"></i> Eliminar este log
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmación para Eliminar -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirmar Eliminación</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas eliminar este log de actividad?</p>
                <p class="text-muted mb-0"><small>Esta acción no puede ser revertida.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <form method="POST" action="{{ route('admin.activity-logs.destroy', $log) }}" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection