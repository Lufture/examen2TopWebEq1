@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-3">Mi Perfil</h1>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Información Personal -->
        <div class="col-md-8">
            <!-- Formulario de Actualización de Perfil -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Información Personal</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Rol</label>
                            <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" disabled>
                            <small class="text-muted">El rol no puede ser modificado</small>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Formulario de Cambio de Contraseña -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Cambiar Contraseña</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.password') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Contraseña Actual</label>
                            <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                                   id="current_password" name="current_password" required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Nueva Contraseña</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                   id="password" name="password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Mínimo 8 caracteres</small>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirmar Nueva Contraseña</label>
                            <input type="password" class="form-control"
                                   id="password_confirmation" name="password_confirmation" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-shield-lock"></i> Cambiar Contraseña
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Actividad Reciente -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Mi Actividad Reciente</h5>
                </div>
                <div class="card-body">
                    @if($recentActivity->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Acción</th>
                                        <th>Descripción</th>
                                        <th>Fecha</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentActivity as $log)
                                        <tr>
                                            <td>
                                                <span class="badge bg-secondary">{{ $log->action_type }}</span>
                                            </td>
                                            <td>
                                                <small>{{ Str::limit($log->description, 50) }}</small>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $log->created_at->format('d/m/Y H:i') }}</small>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-muted">No hay actividad reciente</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Información Adicional -->
        <div class="col-md-4">
            <!-- Detalles de la Cuenta -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Detalles de la Cuenta</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Estado:</strong>
                        @if($user->is_active)
                            <span class="badge bg-success">Activo</span>
                        @else
                            <span class="badge bg-danger">Inactivo</span>
                        @endif
                    </p>
                    <p class="mb-2">
                        <strong>Rol:</strong>
                        <span class="badge bg-primary">{{ ucfirst($user->role) }}</span>
                    </p>
                    <p class="mb-2">
                        <strong>Registrado:</strong><br>
                        <small class="text-muted">{{ $user->created_at->format('d/m/Y H:i') }}</small>
                    </p>
                    <p class="mb-2">
                        <strong>Último acceso:</strong><br>
                        <small class="text-muted">{{ $user->last_login_at?->format('d/m/Y H:i') ?? 'N/A' }}</small>
                    </p>
                    <p class="mb-0">
                        <strong>Email verificado:</strong><br>
                        @if($user->email_verified_at)
                            <small class="text-success">
                                <i class="bi bi-check-circle"></i> Verificado
                            </small>
                        @else
                            <small class="text-warning">
                                <i class="bi bi-exclamation-circle"></i> No verificado
                            </small>
                        @endif
                    </p>
                </div>
            </div>

            <!-- Información de Sakila -->
            @if($user->customer)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Información de Cliente</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><strong>ID Cliente:</strong> {{ $user->customer->customer_id }}</p>
                        <p class="mb-2"><strong>Nombre:</strong> {{ $user->customer->full_name }}</p>
                        <p class="mb-2"><strong>Tienda:</strong> Store #{{ $user->customer->store_id }}</p>
                        <p class="mb-0"><strong>Cliente desde:</strong><br>
                            <small class="text-muted">{{ $user->customer->create_date?->format('d/m/Y') }}</small>
                        </p>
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
                        <p class="mb-2"><strong>Tienda:</strong> Store #{{ $user->staff->store_id }}</p>
                        <p class="mb-0"><strong>Username:</strong> {{ $user->staff->username }}</p>
                    </div>
                </div>
            @endif

            @if($user->store)
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Mi Tienda</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><strong>Tienda:</strong> Store #{{ $user->store->store_id }}</p>
                        <p class="mb-0"><strong>Manager:</strong> {{ $user->store->manager->full_name ?? 'N/A' }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection