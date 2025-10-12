@extends('layouts.app')

@section('title', 'Gestión de Clientes')

@php
    use Illuminate\Support\Facades\DB;
@endphp

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3><i class="bi bi-person-badge"></i> Gestión de Clientes</h3>
                    <p class="text-muted mb-0">Administra la información de los clientes del sistema</p>
                </div>
                <div>
                    <a href="{{ route('customers.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Nuevo Cliente
                    </a>
                </div>
            </div>

            <!-- Filtros -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('customers.index') }}" class="mb-0">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="search" class="form-label">Buscar</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="search" 
                                       name="search" 
                                       value="{{ request('search') }}"
                                       placeholder="Buscar por nombre o email...">
                            </div>
                            <div class="col-md-3">
                                <label for="active" class="form-label">Estado</label>
                                <select class="form-select" id="active" name="active">
                                    <option value="">Todos los estados</option>
                                    <option value="1" {{ request('active') == '1' ? 'selected' : '' }}>Activos</option>
                                    <option value="0" {{ request('active') == '0' ? 'selected' : '' }}>Inactivos</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="store_id" class="form-label">Tienda</label>
                                <select class="form-select" id="store_id" name="store_id">
                                    <option value="">Todas las tiendas</option>
                                    @foreach(\App\Models\Sakila\Store::all() as $store)
                                        <option value="{{ $store->store_id }}" 
                                                {{ request('store_id') == $store->store_id ? 'selected' : '' }}>
                                            Tienda #{{ $store->store_id }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <div class="btn-group w-100" role="group">
                                    <button type="submit" class="btn btn-outline-primary">
                                        <i class="bi bi-search"></i>
                                    </button>
                                    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-x-lg"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabla de Clientes -->
            <div class="card">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-people"></i> Lista de Clientes 
                            <span class="badge bg-secondary">{{ $customers->total() }}</span>
                        </h5>
                    </div>
                </div>

                <div class="card-body p-0">
                    @if($customers->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre Completo</th>
                                        <th>Email</th>
                                        <th>Tienda</th>
                                        <th>Estado</th>
                                        <th>Fecha Registro</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($customers as $customer)
                                        @php
                                            $rentalsCount = DB::table('rental')->where('customer_id', $customer->customer_id)->count();
                                        @endphp
                                        <tr>
                                            <td><strong>{{ $customer->customer_id }}</strong></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar me-2">
                                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                             style="width: 32px; height: 32px; font-size: 12px;">
                                                            {{ strtoupper(substr($customer->first_name, 0, 1) . substr($customer->last_name, 0, 1)) }}
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <strong>{{ $customer->full_name }}</strong>
                                                        @if($rentalsCount > 0)
                                                            <br><small class="text-info">{{ $rentalsCount }} renta(s)</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <a href="mailto:{{ $customer->email }}" class="text-decoration-none">
                                                    {{ $customer->email }}
                                                </a>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">
                                                    Tienda #{{ $customer->store_id }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $customer->active ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $customer->active ? 'Activo' : 'Inactivo' }}
                                                </span>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ $customer->create_date?->format('d/m/Y') ?? 'N/A' }}
                                                </small>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <!-- Ver -->
                                                    <a href="{{ route('customers.show', $customer) }}" 
                                                       class="btn btn-sm btn-outline-info" 
                                                       title="Ver detalles">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    
                                                    <!-- Editar -->
                                                    <a href="{{ route('customers.edit', $customer) }}" 
                                                       class="btn btn-sm btn-outline-primary" 
                                                       title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>

                                                    <!-- Toggle Status -->
                                                    <form method="POST" action="{{ route('customers.toggle-status', $customer) }}" 
                                                          style="display: inline-block;">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" 
                                                                class="btn btn-sm {{ $customer->active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                                                title="{{ $customer->active ? 'Desactivar' : 'Activar' }}"
                                                                onclick="return confirm('¿Está seguro de cambiar el estado del cliente?')">
                                                            <i class="bi {{ $customer->active ? 'bi-pause' : 'bi-play' }}"></i>
                                                        </button>
                                                    </form>

                                                    <!-- Eliminar -->
                                                    <form method="POST" action="{{ route('customers.destroy', $customer) }}" 
                                                          style="display: inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="btn btn-sm btn-outline-danger" 
                                                                title="Eliminar"
                                                                onclick="return confirm('¿Está seguro de eliminar al cliente {{ $customer->full_name }}?\n\nSe verificarán las dependencias antes de proceder.')">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>

                                                    <!-- Eliminar - DESHABILITADO -->
                                                    <!-- La eliminación está deshabilitada para preservar la integridad de datos -->
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="bi bi-person-x fs-1 d-block mb-2"></i>
                                                    <p class="mb-2">No se encontraron clientes</p>
                                                    <a href="{{ route('customers.create') }}" class="btn btn-primary">
                                                        <i class="bi bi-plus-lg"></i> Crear primer cliente
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <!-- Paginación -->
                @if($customers->hasPages())
                    <div class="card-footer">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <span class="text-muted me-3">
                                        Mostrando {{ $customers->firstItem() }} a {{ $customers->lastItem() }} 
                                        de {{ $customers->total() }} clientes
                                    </span>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-outline-secondary dropdown-toggle" 
                                                data-bs-toggle="dropdown">
                                            {{ $customers->perPage() }} por página
                                        </button>
                                        <ul class="dropdown-menu">
                                            @foreach([10, 15, 25, 50] as $perPage)
                                                <li>
                                                    <a class="dropdown-item {{ request('per_page', 15) == $perPage ? 'active' : '' }}" 
                                                       href="{{ request()->fullUrlWithQuery(['per_page' => $perPage, 'page' => 1]) }}">
                                                        {{ $perPage }} por página
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-end">
                                    {{ $customers->withQueryString()->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Estadísticas -->
            @if($customers->count() > 0)
                <div class="row mt-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <h5>{{ $customers->total() }}</h5>
                                <small>Total Clientes</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h5>{{ $customers->where('active', true)->count() }}</h5>
                                <small>Activos (página actual)</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <h5>{{ $customers->where('active', false)->count() }}</h5>
                                <small>Inactivos (página actual)</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <h5>{{ $customers->unique('store_id')->count() }}</h5>
                                <small>Tiendas Representadas</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información adicional de paginación -->
                @if($customers->hasPages())
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="alert alert-info d-flex align-items-center">
                                <i class="bi bi-info-circle me-2"></i>
                                <div>
                                    <strong>Navegación:</strong>
                                    Página {{ $customers->currentPage() }} de {{ $customers->lastPage() }}
                                    ({{ $customers->firstItem() }}-{{ $customers->lastItem() }} de {{ $customers->total() }} clientes)
                                    @if(request()->hasAny(['search', 'active', 'store_id']))
                                        - <em>Filtros aplicados</em>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
