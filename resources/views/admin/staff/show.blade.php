@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="bi bi-person"></i> Empleado: {{ $staff->full_name }}</h4>
                    <div>
                        <a href="{{ route('staff.edit', $staff) }}" class="btn btn-warning me-2">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <a href="{{ route('staff.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver al Listado
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Información Personal -->
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="bi bi-person-circle"></i> Información Personal</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>ID Empleado:</strong></td>
                                            <td>{{ $staff->staff_id }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Nombre Completo:</strong></td>
                                            <td>{{ $staff->full_name }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Email:</strong></td>
                                            <td>{{ $staff->email ?: 'No especificado' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Username:</strong></td>
                                            <td><code>{{ $staff->username }}</code></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Estado:</strong></td>
                                            <td>
                                                <span class="badge {{ $staff->active ? 'bg-success' : 'bg-danger' }} fs-6">
                                                    {{ $staff->active ? 'Activo' : 'Inactivo' }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Dirección:</strong></td>
                                            <td>
                                                @if($staff->address)
                                                    {{ $staff->address->formatted_address }}
                                                @else
                                                    ID: {{ $staff->address_id }} (Dirección no encontrada)
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Última Actualización:</strong></td>
                                            <td>{{ $staff->last_update?->format('d/m/Y H:i:s') ?? 'N/A' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Información Laboral -->
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0"><i class="bi bi-briefcase"></i> Información Laboral</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Tienda Asignada:</strong></td>
                                            <td>
                                                @if($staff->store)
                                                    <a href="{{ route('stores.show', $staff->store) }}" class="btn btn-outline-primary btn-sm">
                                                        Tienda #{{ $staff->store->store_id }}
                                                    </a>
                                                @else
                                                    <span class="text-warning">Sin tienda asignada</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Es Manager:</strong></td>
                                            <td>
                                                @if($stats['is_manager'])
                                                    <span class="badge bg-warning text-dark">
                                                        <i class="bi bi-star"></i> Manager de Tienda
                                                    </span>
                                                @else
                                                    <span class="text-muted">No</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Cuenta de Usuario:</strong></td>
                                            <td>
                                                @if($stats['has_user_account'])
                                                    <span class="badge bg-info">Tiene cuenta</span>
                                                @else
                                                    <span class="badge bg-secondary">Sin cuenta</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Rentas Gestionadas:</strong></td>
                                            <td>
                                                <span class="badge bg-primary">{{ $stats['total_rentals'] }}</span> total
                                                @if($stats['active_rentals'] > 0)
                                                    <br><span class="badge bg-warning">{{ $stats['active_rentals'] }}</span> activas
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cuenta de Usuario Asociada -->
                    @if($staff->user)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="bi bi-person-gear"></i> Cuenta de Usuario del Sistema</h5>
                                    <div>
                                        <a href="{{ route('users.show', $staff->user) }}" class="btn btn-light btn-sm me-2">
                                            <i class="bi bi-eye"></i> Ver Detalles
                                        </a>
                                        <a href="{{ route('users.edit', $staff->user) }}" class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil"></i> Editar Usuario
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td><strong>ID Usuario:</strong></td>
                                                    <td>{{ $staff->user->id }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Email Usuario:</strong></td>
                                                    <td>{{ $staff->user->email }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Rol:</strong></td>
                                                    <td>
                                                        <span class="badge bg-primary fs-6">
                                                            {{ ucfirst($staff->user->role) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Estado de Cuenta:</strong></td>
                                                    <td>
                                                        <span class="badge {{ $staff->user->active ? 'bg-success' : 'bg-danger' }} fs-6">
                                                            {{ $staff->user->active ? 'Activa' : 'Bloqueada' }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Última Sesión:</strong></td>
                                                    <td>{{ $staff->user->last_login_at?->format('d/m/Y H:i') ?? 'Nunca' }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="d-grid gap-2">
                                                <!-- Reset Password -->
                                                <form method="POST" action="{{ route('users.reset-password', $staff->user) }}" 
                                                      onsubmit="return confirm('¿Resetear la contraseña de este usuario?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-outline-warning w-100">
                                                        <i class="bi bi-key"></i> Resetear Contraseña
                                                    </button>
                                                </form>

                                                <!-- Toggle Status -->
                                                <form method="POST" action="{{ route('users.toggle-status', $staff->user) }}" 
                                                      onsubmit="return confirm('¿Cambiar el estado de la cuenta?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" 
                                                            class="btn btn-outline-{{ $staff->user->active ? 'danger' : 'success' }} w-100">
                                                        <i class="bi bi-{{ $staff->user->active ? 'lock' : 'unlock' }}"></i> 
                                                        {{ $staff->user->active ? 'Bloquear Cuenta' : 'Desbloquear Cuenta' }}
                                                    </button>
                                                </form>

                                                <!-- Force Logout -->
                                                @if($staff->user->active)
                                                <form method="POST" action="{{ route('users.force-logout', $staff->user) }}" 
                                                      onsubmit="return confirm('¿Cerrar todas las sesiones activas de este usuario?')">
                                                    @csrf
                                                    @method('POST')
                                                    <button type="submit" class="btn btn-outline-secondary w-100">
                                                        <i class="bi bi-door-open"></i> Cerrar Sesiones
                                                    </button>
                                                </form>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                    <!-- Sin cuenta de usuario -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border-warning">
                                <div class="card-header bg-warning text-dark">
                                    <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Sin Cuenta de Usuario</h5>
                                </div>
                                <div class="card-body">
                                    <p class="mb-3">Este empleado no tiene una cuenta de usuario asociada para acceder al sistema.</p>
                                    <form method="POST" action="{{ route('staff.create-user-account', $staff) }}" 
                                          onsubmit="return confirm('¿Crear cuenta de usuario para este empleado?')">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="user_role" class="form-label">Rol del Usuario</label>
                                                <select name="user_role" id="user_role" class="form-select" required>
                                                    <option value="">Seleccionar rol...</option>
                                                    <option value="empleado">Empleado</option>
                                                    <option value="administrador">Administrador</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">&nbsp;</label>
                                                <div class="d-grid">
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="bi bi-person-plus"></i> Crear Cuenta de Usuario
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Acciones del Empleado -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-secondary text-white">
                                    <h6 class="mb-0"><i class="bi bi-toggles"></i> Acciones del Empleado</h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <!-- Toggle Staff Status -->
                                        <form method="POST" action="{{ route('staff.toggle-status', $staff) }}" 
                                              onsubmit="return confirm('¿Cambiar el estado del empleado?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" 
                                                    class="btn btn-outline-{{ $staff->active ? 'warning' : 'success' }}">
                                                <i class="bi bi-{{ $staff->active ? 'pause' : 'play' }}"></i> 
                                                {{ $staff->active ? 'Desactivar Empleado' : 'Activar Empleado' }}
                                            </button>
                                        </form>

                                        <!-- Edit Employee -->
                                        <a href="{{ route('staff.edit', $staff) }}" class="btn btn-outline-primary">
                                            <i class="bi bi-pencil"></i> Editar Información
                                        </a>

                                        <!-- View Rentals -->
                                        <a href="{{ route('rentals.index') }}?staff_id={{ $staff->staff_id }}" 
                                           class="btn btn-outline-info">
                                            <i class="bi bi-collection-play"></i> Ver Rentas Gestionadas
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Zona de Peligro -->
                        <div class="col-md-6">
                            <div class="card border-danger">
                                <div class="card-header bg-danger text-white">
                                    <h6 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Zona de Peligro</h6>
                                </div>
                                <div class="card-body">
                                    <p class="small text-muted mb-3">
                                        Eliminar este empleado es una acción permanente. Se eliminará:
                                    </p>
                                    <ul class="small text-muted">
                                        <li>El registro del empleado</li>
                                        <li>Su cuenta de usuario (si existe)</li>
                                        <li>Todas las relaciones asociadas</li>
                                    </ul>
                                    
                                    @if($staff->isManager())
                                        <div class="alert alert-warning alert-sm">
                                            <strong>¡Atención!</strong> Este empleado es manager de una tienda.
                                        </div>
                                    @endif

                                    @if($stats['active_rentals'] > 0)
                                        <div class="alert alert-danger alert-sm">
                                            <strong>¡No se puede eliminar!</strong> Tiene rentas activas.
                                        </div>
                                    @else
                                        <form method="POST" action="{{ route('staff.destroy', $staff) }}" 
                                              onsubmit="return confirmDeletion()">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger w-100">
                                                <i class="bi bi-trash"></i> Eliminar Empleado
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function confirmDeletion() {
        const employeeName = "{{ $staff->full_name }}";
        const response = prompt(
            `Esta acción eliminará PERMANENTEMENTE al empleado "${employeeName}".\n\n` +
            `Para confirmar, escriba exactamente: ELIMINAR`
        );
        
        if (response === 'ELIMINAR') {
            return true;
        } else if (response !== null) {
            alert('Texto incorrecto. Eliminación cancelada.');
        }
        return false;
    }

    // Confirmation for sensitive actions
    document.querySelectorAll('form[action*="reset-password"], form[action*="force-logout"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            const action = this.action.includes('reset-password') ? 'resetear la contraseña' : 'cerrar las sesiones';
            if (!confirm(`¿Estás seguro de ${action} de este usuario?`)) {
                e.preventDefault();
            }
        });
    });
</script>
@endsection