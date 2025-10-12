@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="bi bi-shop"></i> Tienda #{{ $store->store_id }}</h4>
                    <div>
                        <a href="{{ route('stores.edit', $store) }}" class="btn btn-warning me-2">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <a href="{{ route('stores.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver al Listado
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Información General -->
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Información General</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>ID de Tienda:</strong></td>
                                            <td>{{ $store->store_id }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Manager:</strong></td>
                                            <td>
                                                @if($store->manager)
                                                    <div>
                                                        <strong>{{ $store->manager->full_name }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $store->manager->email }}</small>
                                                        <br>
                                                        <span class="badge {{ $store->manager->active ? 'bg-success' : 'bg-danger' }}">
                                                            {{ $store->manager->active ? 'Activo' : 'Inactivo' }}
                                                        </span>
                                                    </div>
                                                @else
                                                    <span class="text-danger">Sin manager asignado</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Dirección:</strong></td>
                                            <td>
                                                @if($store->address)
                                                    <div>
                                                        {{ $store->address->address }}
                                                        @if($store->address->address2)
                                                            <br>{{ $store->address->address2 }}
                                                        @endif
                                                        <br>{{ $store->address->district }}
                                                        @if($store->address->postal_code)
                                                            , {{ $store->address->postal_code }}
                                                        @endif
                                                        @if($store->address->phone)
                                                            <br><small class="text-muted">Tel: {{ $store->address->phone }}</small>
                                                        @endif
                                                    </div>
                                                @else
                                                    <span class="text-warning">
                                                        ID: {{ $store->address_id }} (Dirección no encontrada)
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Última Actualización:</strong></td>
                                            <td>
                                                {{ $store->last_update ? $store->last_update->format('d/m/Y H:i:s') : 'N/A' }}
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Estadísticas -->
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0"><i class="bi bi-graph-up"></i> Estadísticas</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center mb-3">
                                        <div class="col-6">
                                            <div class="border-end">
                                                <h3 class="text-primary">{{ $stats['total_staff'] }}</h3>
                                                <small class="text-muted">Total Empleados</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <h3 class="text-success">{{ $stats['active_staff'] }}</h3>
                                            <small class="text-muted">Empleados Activos</small>
                                        </div>
                                    </div>
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="border-end">
                                                <h3 class="text-info">{{ $stats['total_customers'] }}</h3>
                                                <small class="text-muted">Total Clientes</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <h3 class="text-warning">{{ $stats['active_customers'] }}</h3>
                                            <small class="text-muted">Clientes Activos</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Empleados -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="bi bi-people"></i> Empleados ({{ $store->staff->count() }})</h5>
                                    <a href="{{ route('staff.create') }}?store_id={{ $store->store_id }}" 
                                       class="btn btn-light btn-sm">
                                        <i class="bi bi-plus"></i> Nuevo
                                    </a>
                                </div>
                                <div class="card-body p-0">
                                    @if($store->staff->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-sm mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Nombre</th>
                                                        <th>Email</th>
                                                        <th>Estado</th>
                                                        <th>Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($store->staff->take(5) as $staff)
                                                    <tr>
                                                        <td>
                                                            <strong>{{ $staff->full_name }}</strong>
                                                            @if($staff->staff_id == $store->manager_staff_id)
                                                                <span class="badge bg-warning text-dark">Manager</span>
                                                            @endif
                                                        </td>
                                                        <td><small>{{ $staff->email }}</small></td>
                                                        <td>
                                                            <span class="badge {{ $staff->active ? 'bg-success' : 'bg-danger' }}">
                                                                {{ $staff->active ? 'Activo' : 'Inactivo' }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('staff.show', $staff) }}" 
                                                               class="btn btn-outline-primary btn-sm">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        @if($store->staff->count() > 5)
                                            <div class="card-footer text-center">
                                                <a href="{{ route('staff.index') }}?store_id={{ $store->store_id }}" 
                                                   class="btn btn-outline-info btn-sm">
                                                    Ver todos los empleados ({{ $store->staff->count() }})
                                                </a>
                                            </div>
                                        @endif
                                    @else
                                        <div class="text-center py-3">
                                            <i class="bi bi-people text-muted" style="font-size: 2rem;"></i>
                                            <p class="text-muted mb-0">No hay empleados asignados</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Clientes -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="bi bi-person-badge"></i> Clientes ({{ $store->customers->count() }})</h5>
                                    <a href="{{ route('customers.create') }}?store_id={{ $store->store_id }}" 
                                       class="btn btn-dark btn-sm">
                                        <i class="bi bi-plus"></i> Nuevo
                                    </a>
                                </div>
                                <div class="card-body p-0">
                                    @if($store->customers->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-sm mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Nombre</th>
                                                        <th>Email</th>
                                                        <th>Estado</th>
                                                        <th>Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($store->customers->take(5) as $customer)
                                                    <tr>
                                                        <td><strong>{{ $customer->full_name }}</strong></td>
                                                        <td><small>{{ $customer->email }}</small></td>
                                                        <td>
                                                            <span class="badge {{ $customer->active ? 'bg-success' : 'bg-danger' }}">
                                                                {{ $customer->active ? 'Activo' : 'Inactivo' }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('customers.show', $customer) }}" 
                                                               class="btn btn-outline-primary btn-sm">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        @if($store->customers->count() > 5)
                                            <div class="card-footer text-center">
                                                <a href="{{ route('customers.index') }}?store_id={{ $store->store_id }}" 
                                                   class="btn btn-outline-warning btn-sm">
                                                    Ver todos los clientes ({{ $store->customers->count() }})
                                                </a>
                                            </div>
                                        @endif
                                    @else
                                        <div class="text-center py-3">
                                            <i class="bi bi-person-badge text-muted" style="font-size: 2rem;"></i>
                                            <p class="text-muted mb-0">No hay clientes asignados</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border-danger">
                                <div class="card-header bg-danger text-white">
                                    <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Zona de Peligro</h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted">
                                        Eliminar esta tienda removerá permanentemente todos sus datos. 
                                        Esta acción no se puede deshacer.
                                    </p>
                                    <form method="POST" action="{{ route('stores.destroy', $store) }}" 
                                          style="display: inline;"
                                          onsubmit="return confirm('¿Estás COMPLETAMENTE seguro de eliminar esta tienda?\n\nEsta acción NO se puede deshacer y eliminará:\n- La tienda\n- Todas sus relaciones\n\nEscribe \'ELIMINAR\' para confirmar.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="bi bi-trash"></i> Eliminar Tienda Permanentemente
                                        </button>
                                    </form>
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
    // Enhanced delete confirmation
    document.querySelector('form[action*="destroy"]')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const response = prompt(
            'Esta acción eliminará PERMANENTEMENTE la tienda.\n\n' +
            'Para confirmar, escriba exactamente: ELIMINAR'
        );
        
        if (response === 'ELIMINAR') {
            this.submit();
        } else if (response !== null) {
            alert('Texto incorrecto. Eliminación cancelada.');
        }
    });
</script>
@endsection