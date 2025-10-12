@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3><i class="bi bi-person-gear"></i> Editar Usuario: {{ $user->name }}</h3>
            <p class="text-muted mb-0">Modificar información del usuario del sistema</p>
        </div>
        <div>
            <a href="{{ route('users.show', $user) }}" class="btn btn-info me-2">
                <i class="bi bi-eye"></i> Ver Usuario
            </a>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver a Lista
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <h6 class="alert-heading mb-2">
                <i class="bi bi-exclamation-triangle"></i> Errores de Validación
            </h6>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('users.update', $user) }}" id="userForm">
        @csrf
        @method('PUT')

        <div class="row">
            <!-- Formulario Principal -->
            <div class="col-lg-8">
                <!-- Información Básica -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">
                            <i class="bi bi-person-circle"></i> Información Básica
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label fw-bold">
                                        <i class="bi bi-person"></i> Nombre Completo
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror"
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name', $user->name) }}" 
                                           required
                                           placeholder="Nombre completo del usuario">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-bold">
                                        <i class="bi bi-envelope"></i> Correo Electrónico
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" 
                                           class="form-control @error('email') is-invalid @enderror"
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email', $user->email) }}" 
                                           required
                                           placeholder="correo@ejemplo.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="role" class="form-label fw-bold">
                                        <i class="bi bi-shield-check"></i> Rol del Usuario
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('role') is-invalid @enderror" 
                                            id="role" 
                                            name="role" 
                                            required
                                            onchange="toggleRoleFields()">
                                        <option value="">Seleccionar rol...</option>
                                        <option value="cliente" {{ old('role', $user->role) == 'cliente' ? 'selected' : '' }}>
                                            Cliente
                                        </option>
                                        <option value="empleado" {{ old('role', $user->role) == 'empleado' ? 'selected' : '' }}>
                                            Empleado
                                        </option>
                                        <option value="administrador" {{ old('role', $user->role) == 'administrador' ? 'selected' : '' }}>
                                            Administrador
                                        </option>
                                    </select>
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-toggle-on"></i> Estado del Usuario
                                    </label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="is_active" 
                                               name="is_active" 
                                               value="1"
                                               {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Usuario Activo
                                        </label>
                                    </div>
                                    <small class="text-muted">Los usuarios inactivos no pueden iniciar sesión</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vinculación con Sakila -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0">
                            <i class="bi bi-link-45deg"></i> Vinculación con Base de Datos Sakila
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i>
                            <strong>Opcional:</strong> Vincula este usuario con registros existentes en la base de datos Sakila.
                            Deja en blanco los campos que no apliquen.
                        </div>

                        <div class="row" id="roleFields">
                            <!-- Customer ID (para Clientes) -->
                            <div class="col-md-4" id="customerField" style="{{ old('role', $user->role) == 'cliente' ? '' : 'display: none;' }}">
                                <div class="mb-3">
                                    <label for="customer_id" class="form-label fw-bold">
                                        <i class="bi bi-person-badge"></i> Customer ID
                                    </label>
                                    <input type="number" 
                                           class="form-control @error('customer_id') is-invalid @enderror"
                                           id="customer_id" 
                                           name="customer_id"
                                           value="{{ old('customer_id', $user->customer_id) }}"
                                           min="1"
                                           placeholder="ID del cliente en Sakila">
                                    @error('customer_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Vincula con un cliente existente</small>
                                </div>
                            </div>

                            <!-- Staff ID (para Empleados y Administradores) -->
                            <div class="col-md-4" id="staffField" style="{{ in_array(old('role', $user->role), ['empleado', 'administrador']) ? '' : 'display: none;' }}">
                                <div class="mb-3">
                                    <label for="staff_id" class="form-label fw-bold">
                                        <i class="bi bi-person-workspace"></i> Staff ID
                                    </label>
                                    <input type="number" 
                                           class="form-control @error('staff_id') is-invalid @enderror"
                                           id="staff_id" 
                                           name="staff_id"
                                           value="{{ old('staff_id', $user->staff_id) }}"
                                           min="1"
                                           placeholder="ID del empleado en Sakila">
                                    @error('staff_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Vincula con un empleado existente</small>
                                </div>
                            </div>

                            <!-- Store ID (para Empleados y Administradores) -->
                            <div class="col-md-4" id="storeField" style="{{ in_array(old('role', $user->role), ['empleado', 'administrador']) ? '' : 'display: none;' }}">
                                <div class="mb-3">
                                    <label for="store_id" class="form-label fw-bold">
                                        <i class="bi bi-shop"></i> Store ID
                                    </label>
                                    <input type="number" 
                                           class="form-control @error('store_id') is-invalid @enderror"
                                           id="store_id" 
                                           name="store_id"
                                           value="{{ old('store_id', $user->store_id) }}"
                                           min="1"
                                           placeholder="ID de la tienda">
                                    @error('store_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Tienda asignada al usuario</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-check-circle"></i> Actualizar Usuario
                                </button>
                                <button type="reset" class="btn btn-outline-secondary ms-2">
                                    <i class="bi bi-arrow-clockwise"></i> Restablecer
                                </button>
                            </div>
                            <div>
                                <a href="{{ route('users.show', $user) }}" class="btn btn-outline-info">
                                    <i class="bi bi-eye"></i> Ver Usuario
                                </a>
                                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary ms-2">
                                    <i class="bi bi-x-circle"></i> Cancelar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel Lateral -->
            <div class="col-lg-4">
                <!-- Información Actual -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0">
                            <i class="bi bi-info-circle"></i> Información Actual
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <strong>ID Usuario:</strong>
                            <p class="text-muted mb-1">{{ $user->id }}</p>
                        </div>
                        
                        <div class="mb-3">
                            <strong>Fecha de Registro:</strong>
                            <p class="text-muted mb-1">{{ $user->created_at?->format('d/m/Y H:i') }}</p>
                        </div>
                        
                        <div class="mb-3">
                            <strong>Última Actualización:</strong>
                            <p class="text-muted mb-1">{{ $user->updated_at?->format('d/m/Y H:i') }}</p>
                        </div>
                        
                        <div class="mb-3">
                            <strong>Último Acceso:</strong>
                            <p class="text-muted mb-1">{{ $user->last_login_at?->format('d/m/Y H:i') ?? 'Nunca' }}</p>
                        </div>

                        <div class="mb-3">
                            <strong>Email Verificado:</strong>
                            @if($user->email_verified_at)
                                <span class="badge bg-success">Verificado</span>
                                <p class="text-muted small mb-1">{{ $user->email_verified_at->format('d/m/Y') }}</p>
                            @else
                                <span class="badge bg-warning">Pendiente</span>
                            @endif
                        </div>

                        <div class="mb-0">
                            <strong>Estado:</strong>
                            <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-danger' }} fs-6">
                                {{ $user->is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Guía de Roles -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h6 class="mb-0">
                            <i class="bi bi-question-circle"></i> Guía de Roles
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="badge bg-success">Cliente</span>
                            <p class="small mb-0 mt-1">Puede ver sus rentas y gestionar su perfil. Requiere Customer ID.</p>
                        </div>
                        <div class="mb-3">
                            <span class="badge bg-info">Empleado</span>
                            <p class="small mb-0 mt-1">Gestiona rentas de su tienda asignada. Requiere Staff ID y Store ID.</p>
                        </div>
                        <div class="mb-0">
                            <span class="badge bg-danger">Administrador</span>
                            <p class="small mb-0 mt-1">Acceso completo al sistema. Puede gestionar usuarios y ver todos los logs.</p>
                        </div>
                    </div>
                </div>

                <!-- Vinculaciones Actuales -->
                @if($user->customer || $user->staff || $user->store)
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h6 class="mb-0">
                                <i class="bi bi-link-45deg"></i> Vinculaciones Actuales
                            </h6>
                        </div>
                        <div class="card-body">
                            @if($user->customer)
                                <div class="mb-3">
                                    <strong>Cliente Vinculado:</strong>
                                    <p class="text-muted mb-1">{{ $user->customer->full_name }}</p>
                                    <small class="text-muted">ID: {{ $user->customer->customer_id }}</small>
                                </div>
                            @endif

                            @if($user->staff)
                                <div class="mb-3">
                                    <strong>Empleado Vinculado:</strong>
                                    <p class="text-muted mb-1">{{ $user->staff->full_name }}</p>
                                    <small class="text-muted">ID: {{ $user->staff->staff_id }}</small>
                                </div>
                            @endif

                            @if($user->store)
                                <div class="mb-0">
                                    <strong>Tienda Asignada:</strong>
                                    <p class="text-muted mb-1">Tienda #{{ $user->store->store_id }}</p>
                                    <small class="text-muted">Manager: {{ $user->store->manager->full_name ?? 'N/A' }}</small>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Acciones Administrativas -->
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0">
                            <i class="bi bi-gear"></i> Acciones Administrativas
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <!-- Cambiar Estado -->
                            <form method="POST" action="{{ route('users.toggle-status', $user) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        class="btn {{ $user->is_active ? 'btn-outline-warning' : 'btn-outline-success' }} w-100"
                                        onclick="return confirm('¿Cambiar el estado del usuario?')">
                                    <i class="bi {{ $user->is_active ? 'bi-pause' : 'bi-play' }}"></i>
                                    {{ $user->is_active ? 'Desactivar' : 'Activar' }} Usuario
                                </button>
                            </form>

                            <!-- Resetear Contraseña -->
                            <form method="POST" action="{{ route('users.reset-password', $user) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        class="btn btn-outline-warning w-100"
                                        onclick="return confirm('¿Resetear la contraseña del usuario?')">
                                    <i class="bi bi-key"></i> Resetear Contraseña
                                </button>
                            </form>

                            <!-- Cerrar Sesiones -->
                            <form method="POST" action="{{ route('users.force-logout', $user) }}">
                                @csrf
                                <button type="submit" 
                                        class="btn btn-outline-danger w-100"
                                        onclick="return confirm('¿Cerrar todas las sesiones del usuario?')">
                                    <i class="bi bi-door-closed"></i> Cerrar Sesiones
                                </button>
                            </form>

                            <!-- Eliminar Usuario -->
                            <hr class="my-2">
                            <form method="POST" action="{{ route('users.destroy', $user) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-danger w-100"
                                        onclick="return confirm('⚠️ ATENCIÓN ⚠️\n\n¿Está COMPLETAMENTE SEGURO de eliminar al usuario {{ $user->name }}?\n\nEsta acción:\n- Eliminará permanentemente el usuario\n- No se puede deshacer\n- Puede afectar registros relacionados\n\n¿Continuar con la eliminación?')">
                                    <i class="bi bi-trash"></i> Eliminar Usuario
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function toggleRoleFields() {
    const role = document.getElementById('role').value;
    const customerField = document.getElementById('customerField');
    const staffField = document.getElementById('staffField');
    const storeField = document.getElementById('storeField');
    
    // Ocultar todos los campos primero
    customerField.style.display = 'none';
    staffField.style.display = 'none';
    storeField.style.display = 'none';
    
    // Mostrar campos según el rol
    if (role === 'cliente') {
        customerField.style.display = 'block';
    } else if (role === 'empleado' || role === 'administrador') {
        staffField.style.display = 'block';
        storeField.style.display = 'block';
    }
}

// Llamar la función al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    toggleRoleFields();
});
</script>
@endsection