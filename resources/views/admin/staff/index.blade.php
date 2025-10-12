@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="bi bi-people"></i> Gestión de Empleados</h4>
                    <a href="{{ route('staff.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Nuevo Empleado
                    </a>
                </div>

                <div class="card-body">
                    <!-- Filtros -->
                    <form method="GET" action="{{ route('staff.index') }}" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="search" class="form-label">Buscar</label>
                                <input type="text" name="search" id="search" class="form-control" 
                                       placeholder="Nombre, email, username..." 
                                       value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="store_id" class="form-label">Tienda</label>
                                <select name="store_id" id="store_id" class="form-select">
                                    <option value="">Todas las tiendas</option>
                                    @foreach($stores as $store)
                                        <option value="{{ $store->store_id }}" 
                                                {{ request('store_id') == $store->store_id ? 'selected' : '' }}>
                                            Tienda #{{ $store->store_id }} 
                                            ({{ $store->manager->full_name ?? 'Sin manager' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="status" class="form-label">Estado</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="">Todos</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                                        Activos
                                    </option>
                                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                        Inactivos
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-grid gap-2">
                                    <button class="btn btn-outline-secondary" type="submit">
                                        <i class="bi bi-search"></i> Buscar
                                    </button>
                                </div>
                            </div>
                        </div>
                        @if(request()->hasAny(['search', 'store_id', 'status']))
                            <div class="mt-2">
                                <a href="{{ route('staff.index') }}" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-x"></i> Limpiar Filtros
                                </a>
                            </div>
                        @endif
                    </form>

                    <!-- Tabla de empleados -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Empleado</th>
                                    <th>Tienda</th>
                                    <th>Usuario</th>
                                    <th>Estado</th>
                                    <th>Manager</th>
                                    <th>Última Act.</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($staff as $employee)
                                <tr>
                                    <td>{{ $employee->staff_id }}</td>
                                    <td>
                                        <div>
                                            <strong>{{ $employee->full_name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $employee->email }}</small>
                                            <br>
                                            <small class="text-info">{{ $employee->username }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($employee->store)
                                            <span class="badge bg-primary">
                                                Tienda #{{ $employee->store->store_id }}
                                            </span>
                                        @else
                                            <span class="text-warning">Sin tienda</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($employee->user)
                                            <span class="badge bg-success">
                                                {{ ucfirst($employee->user->role) }}
                                            </span>
                                            <br>
                                            <small class="text-muted">{{ $employee->user->email }}</small>
                                        @else
                                            <span class="badge bg-secondary">Sin cuenta</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $employee->active ? 'bg-success' : 'bg-danger' }}">
                                            {{ $employee->active ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($employee->isManager())
                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-star"></i> Manager
                                            </span>
                                        @else
                                            <span class="text-muted">No</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $employee->last_update ? $employee->last_update->format('d/m/Y H:i') : 'N/A' }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('staff.show', $employee) }}" 
                                               class="btn btn-outline-info" title="Ver detalles">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('staff.edit', $employee) }}" 
                                               class="btn btn-outline-warning" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            
                                            <!-- Toggle Status -->
                                            <form method="POST" action="{{ route('staff.toggle-status', $employee) }}" 
                                                  style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" 
                                                        class="btn btn-outline-{{ $employee->active ? 'secondary' : 'success' }}" 
                                                        title="{{ $employee->active ? 'Desactivar' : 'Activar' }}"
                                                        onclick="return confirm('¿Cambiar estado del empleado?')">
                                                    <i class="bi bi-{{ $employee->active ? 'pause' : 'play' }}"></i>
                                                </button>
                                            </form>
                                            
                                            <form method="POST" action="{{ route('staff.destroy', $employee) }}" 
                                                  style="display: inline;"
                                                  onsubmit="return confirm('¿Estás seguro de eliminar este empleado?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div class="py-4">
                                            <i class="bi bi-people text-muted" style="font-size: 3rem;"></i>
                                            <p class="text-muted mt-2">No hay empleados registrados</p>
                                            <a href="{{ route('staff.create') }}" class="btn btn-primary">
                                                <i class="bi bi-plus-circle"></i> Crear Primer Empleado
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    @if($staff->hasPages())
                        <div class="d-flex justify-content-center">
                            {{ $staff->withQueryString()->links() }}
                        </div>
                    @endif

                    <!-- Resumen -->
                    @if($staff->count() > 0)
                        <div class="mt-3">
                            <div class="row text-center">
                                <div class="col-md-3">
                                    <div class="card bg-primary text-white">
                                        <div class="card-body">
                                            <h5>{{ $staff->total() }}</h5>
                                            <small>Total Empleados</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-success text-white">
                                        <div class="card-body">
                                            <h5>{{ $staff->where('active', true)->count() }}</h5>
                                            <small>Activos</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-warning text-dark">
                                        <div class="card-body">
                                            <h5>{{ $staff->filter(fn($s) => $s->isManager())->count() }}</h5>
                                            <small>Managers</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-info text-white">
                                        <div class="card-body">
                                            <h5>{{ $staff->filter(fn($s) => $s->hasUser())->count() }}</h5>
                                            <small>Con Usuario</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Auto-submit form on filter change
    document.querySelectorAll('#store_id, #status').forEach(function(element) {
        element.addEventListener('change', function() {
            this.form.submit();
        });
    });

    // Auto-hide alerts
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
</script>
@endsection