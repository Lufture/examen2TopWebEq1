@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-3">
                @if(isset($user))
                    Editar Usuario: {{ $user->name }}
                @else
                    Crear Nuevo Usuario
                @endif
            </h1>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Errores de validación:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <form method="POST" action="{{ isset($user) ? route('users.update', $user) : route('users.store') }}">
                @csrf
                @if(isset($user))
                    @method('PUT')
                @endif

                <!-- Información Básica -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Información Básica</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if(!isset($user))
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña <span class="text-danger">*</span></label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                       id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Mínimo 8 caracteres</small>
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Confirmar Contraseña <span class="text-danger">*</span></label>
                                <input type="password" class="form-control"
                                       id="password_confirmation" name="password_confirmation" required>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Configuración de Rol y Permisos -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Rol y Permisos</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="role" class="form-label">Rol <span class="text-danger">*</span></label>
                            <select class="form-select @error('role') is-invalid @enderror"
                                    id="role" name="role" required>
                                <option value="">-- Seleccionar Rol --</option>
                                <option value="cliente" {{ old('role', $user->role ?? '') === 'cliente' ? 'selected' : '' }}>
                                    Cliente
                                </option>
                                <option value="empleado" {{ old('role', $user->role ?? '') === 'empleado' ? 'selected' : '' }}>
                                    Empleado
                                </option>
                                <option value="administrador" {{ old('role', $user->role ?? '') === 'administrador' ? 'selected' : '' }}>
                                    Administrador
                                </option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                   value="1" {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Cuenta Activa
                            </label>
                            <small class="d-block text-muted mt-1">Si está desactivada, el usuario no podrá acceder</small>
                        </div>
                    </div>
                </div>

                <!-- Relaciones con Sakila -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Relaciones (Sakila)</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <small>Estos campos son opcionales. Si no rellenan, el usuario será independiente.</small>
                        </div>

                        <div class="mb-3">
                            <label for="customer_id" class="form-label">Customer ID (para Clientes)</label>
                            <input type="number" class="form-control @error('customer_id') is-invalid @enderror"
                                   id="customer_id" name="customer_id"
                                   value="{{ old('customer_id', $user->customer_id ?? '') }}"
                                   placeholder="Dejar en blanco si no aplica">
                            @error('customer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">ID del cliente en la tabla customer de Sakila</small>
                        </div>

                        <div class="mb-3">
                            <label for="staff_id" class="form-label">Staff ID (para Empleados)</label>
                            <input type="number" class="form-control @error('staff_id') is-invalid @enderror"
                                   id="staff_id" name="staff_id"
                                   value="{{ old('staff_id', $user->staff_id ?? '') }}"
                                   placeholder="Dejar en blanco si no aplica">
                            @error('staff_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">ID del empleado en la tabla staff de Sakila</small>
                        </div>

                        <div class="mb-3">
                            <label for="store_id" class="form-label">Store ID (Tienda)</label>
                            <input type="number" class="form-control @error('store_id') is-invalid @enderror"
                                   id="store_id" name="store_id"
                                   value="{{ old('store_id', $user->store_id ?? '') }}"
                                   placeholder="Dejar en blanco si no aplica">
                            @error('store_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">ID de la tienda en Sakila (1 o 2)</small>
                        </div>
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                @if(isset($user))
                                    <i class="bi bi-save"></i> Guardar Cambios
                                @else
                                    <i class="bi bi-plus-circle"></i> Crear Usuario
                                @endif
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Panel de Ayuda -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Guía de Roles</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong class="text-success">Cliente</strong>
                        <p class="small mb-0">Puede ver sus rentas y perfil. Vinculado a customer ID.</p>
                    </div>
                    <div class="mb-3">
                        <strong class="text-info">Empleado</strong>
                        <p class="small mb-0">Puede gestionar rentas de su tienda. Vinculado a staff ID.</p>
                    </div>
                    <div>
                        <strong class="text-danger">Administrador</strong>
                        <p class="small mb-0">Acceso completo al sistema. Puede gestionar todos los usuarios y ver logs.</p>
                    </div>
                </div>
            </div>

            @if(isset($user))
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Información del Usuario</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><strong>ID:</strong> {{ $user->id }}</p>
                        <p class="mb-2"><strong>Registrado:</strong> {{ $user->created_at->format('d/m/Y H:i') }}</p>
                        <p class="mb-0"><strong>Última actualización:</strong> {{ $user->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection