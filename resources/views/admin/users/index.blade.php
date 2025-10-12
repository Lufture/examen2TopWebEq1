@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-9">
            <h1 class="mb-3">Gestión de Usuarios</h1>
        </div>
        <div class="col-md-3 text-end">
            <a href="{{ route('users.create') }}" class="btn btn-primary">
                <i class="bi bi-person-plus"></i> Nuevo Usuario
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Filtros</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('users.index') }}" class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Buscar</label>
                        <input type="text" name="search" class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Nombre o Email...">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Rol</label>
                        <select name="role" class="form-select">
                            <option value="">Todos</option>
                            <option value="cliente" {{ request('role') === 'cliente' ? 'selected' : '' }}>Cliente</option>
                            <option value="empleado" {{ request('role') === 'empleado' ? 'selected' : '' }}>Empleado</option>
                            <option value="administrador" {{ request('role') === 'administrador' ? 'selected' : '' }}>Administrador</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select name="is_active" class="form-select">
                            <option value="">Todos</option>
                            <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Activos</option>
                            <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactivos</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                    </div>
                </div>
            </form>
            <div class="text-end">
                <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">Limpiar Filtros</a>
            </div>
        </div>
    </div>

    <!-- Tabla de Usuarios -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Usuarios ({{ $users->total() }})</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Registrado</th>
                            <th>Último Acceso</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>
                                    <strong>{{ $user->name }}</strong>
                                </td>
                                <td>
                                    {{ $user->email }}
                                </td>
                                <td>
                                    <span class="badge
                                        @if($user->role === 'administrador') bg-danger
                                        @elseif($user->role === 'empleado') bg-info
                                        @else bg-success
                                        @endif">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    @if($user->is_active)
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-danger">Inactivo</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">{{ $user->created_at->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $user->last_login_at?->format('d/m/Y H:i') ?? 'Nunca' }}
                                    </small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('users.show', $user) }}" class="btn btn-outline-primary">
                                            <i class="bi bi-eye"></i> Ver
                                        </a>
                                        <a href="{{ route('users.edit', $user) }}" class="btn btn-outline-warning">
                                            <i class="bi bi-pencil"></i> Editar
                                        </a>
                                        <form method="POST" action="{{ route('users.toggle-status', $user) }}" style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-outline-secondary btn-sm"
                                                    onclick="return confirm('¿Cambiar estado?')">
                                                @if($user->is_active)
                                                    <i class="bi bi-lock"></i> Desactivar
                                                @else
                                                    <i class="bi bi-unlock"></i> Activar
                                                @endif
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('users.destroy', $user) }}" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-outline-danger btn-sm"
                                                    onclick="return confirm('⚠️ ¿Eliminar usuario {{ $user->name }}?\n\nEsta acción no se puede deshacer.')">
                                                <i class="bi bi-trash"></i> Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <p class="text-muted mb-0">No se encontraron usuarios</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($users->hasPages())
        <div class="card-footer">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>
@endsection