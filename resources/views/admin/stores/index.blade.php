@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="bi bi-shop"></i> Gestión de Tiendas</h4>
                    <a href="{{ route('stores.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Nueva Tienda
                    </a>
                </div>

                <div class="card-body">
                    <!-- Filtros -->
                    <form method="GET" action="{{ route('stores.index') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" 
                                           placeholder="Buscar por nombre del manager..." 
                                           value="{{ request('search') }}">
                                    <button class="btn btn-outline-secondary" type="submit">
                                        <i class="bi bi-search"></i> Buscar
                                    </button>
                                    @if(request('search'))
                                        <a href="{{ route('stores.index') }}" class="btn btn-outline-danger">
                                            <i class="bi bi-x"></i> Limpiar
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Tabla de tiendas -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Manager</th>
                                    <th>Dirección</th>
                                    <th>Empleados</th>
                                    <th>Clientes</th>
                                    <th>Última Actualización</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stores as $store)
                                <tr>
                                    <td>{{ $store->store_id }}</td>
                                    <td>
                                        @if($store->manager)
                                            <strong>{{ $store->manager->full_name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $store->manager->email }}</small>
                                        @else
                                            <span class="text-danger">Sin manager</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($store->address)
                                            {{ $store->address->full_address }}
                                            @if($store->address->phone)
                                                <br><small class="text-muted">Tel: {{ $store->address->phone }}</small>
                                            @endif
                                        @else
                                            <span class="text-warning">Sin dirección</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $store->staff->count() }}</span>
                                        <small class="text-muted">empleados</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">{{ $store->customers->count() }}</span>
                                        <small class="text-muted">clientes</small>
                                    </td>
                                    <td>
                                        <small>{{ $store->last_update ? $store->last_update->format('d/m/Y H:i') : 'N/A' }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('stores.show', $store) }}" 
                                               class="btn btn-outline-info" title="Ver detalles">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('stores.edit', $store) }}" 
                                               class="btn btn-outline-warning" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="POST" action="{{ route('stores.destroy', $store) }}" 
                                                  style="display: inline;"
                                                  onsubmit="return confirm('¿Estás seguro de eliminar esta tienda?')">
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
                                    <td colspan="7" class="text-center">
                                        <div class="py-4">
                                            <i class="bi bi-shop text-muted" style="font-size: 3rem;"></i>
                                            <p class="text-muted mt-2">No hay tiendas registradas</p>
                                            <a href="{{ route('stores.create') }}" class="btn btn-primary">
                                                <i class="bi bi-plus-circle"></i> Crear Primera Tienda
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    @if($stores->hasPages())
                        <div class="d-flex justify-content-center">
                            {{ $stores->withQueryString()->links() }}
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
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
</script>
@endsection