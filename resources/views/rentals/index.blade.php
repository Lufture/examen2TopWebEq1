@extends('layouts.app')

@section('title', 'Gestión de Rentas')

@php
    use Illuminate\Support\Facades\DB;
@endphp

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3><i class="bi bi-collection-play"></i> Gestión de Rentas</h3>
            <p class="text-muted mb-0">Administración de rentas de películas</p>
        </div>
        <div>
            <a href="{{ route('rentals.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nueva Renta
            </a>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-light">
            <h6 class="mb-0">
                <i class="bi bi-funnel"></i> Filtros de Búsqueda
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('rentals.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Estado</label>
                    <select name="status" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                            Activas (Sin devolver)
                        </option>
                        <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>
                            Devueltas
                        </option>
                        <option value="overdue" {{ request('status') === 'overdue' ? 'selected' : '' }}>
                            Atrasadas
                        </option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label fw-bold">Cliente</label>
                    <select name="customer_id" class="form-select">
                        <option value="">Todos los clientes</option>
                        @foreach(\App\Models\Sakila\Customer::where('active', 1)->orderBy('first_name')->get() as $customer)
                            <option value="{{ $customer->customer_id }}" 
                                    {{ request('customer_id') == $customer->customer_id ? 'selected' : '' }}>
                                {{ $customer->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">Fecha desde</label>
                    <input type="date" 
                           name="date_from" 
                           class="form-control" 
                           value="{{ request('date_from') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">Fecha hasta</label>
                    <input type="date" 
                           name="date_to" 
                           class="form-control" 
                           value="{{ request('date_to') }}">
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Buscar
                    </button>
                    <a href="{{ route('rentals.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Limpiar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Estadísticas Rápidas -->
    @php
        $totalRentals = \App\Models\Sakila\Rental::count();
        $activeRentals = \App\Models\Sakila\Rental::active()->count();
        $returnedToday = \App\Models\Sakila\Rental::whereDate('return_date', today())->count();
        $overdueRentals = \App\Models\Sakila\Rental::active()->where('rental_date', '<', now()->subDays(3))->count();
    @endphp
    
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $totalRentals }}</h4>
                            <small>Total Rentas</small>
                        </div>
                        <i class="bi bi-collection-play fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $activeRentals }}</h4>
                            <small>Rentas Activas</small>
                        </div>
                        <i class="bi bi-clock fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $returnedToday }}</h4>
                            <small>Devueltas Hoy</small>
                        </div>
                        <i class="bi bi-check-circle fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $overdueRentals }}</h4>
                            <small>Atrasadas</small>
                        </div>
                        <i class="bi bi-exclamation-triangle fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Rentas -->
    <div class="card shadow-sm">
        <div class="card-header bg-white border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="bi bi-table"></i> Lista de Rentas
                    @if($rentals->count() > 0)
                        <span class="badge bg-secondary">{{ $rentals->total() }}</span>
                    @endif
                </h6>
                
                <!-- Paginación info -->
                @if($rentals->hasPages())
                    <small class="text-muted">
                        Mostrando {{ $rentals->firstItem() }} - {{ $rentals->lastItem() }} 
                        de {{ $rentals->total() }} registros
                    </small>
                @endif
            </div>
        </div>

        <div class="card-body p-0">
            @if($rentals->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Inventario</th>
                                <th>Empleado</th>
                                <th>Fecha Renta</th>
                                <th>Fecha Devolución</th>
                                <th>Días</th>
                                <th>Estado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rentals as $rental)
                                @php
                                    $daysRented = $rental->return_date 
                                        ? $rental->rental_date->diffInDays($rental->return_date)
                                        : $rental->rental_date->diffInDays(now());
                                    $isOverdue = !$rental->return_date && $rental->rental_date->addDays(3)->isPast();
                                @endphp
                                <tr class="{{ $isOverdue ? 'table-warning' : '' }}">
                                    <td>
                                        <strong>#{{ $rental->rental_id }}</strong>
                                    </td>
                                    <td>
                                        @if($rental->customer)
                                            <div>
                                                <strong>{{ $rental->customer->full_name }}</strong>
                                                <br>
                                                <small class="text-muted">ID: {{ $rental->customer->customer_id }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">Cliente no encontrado</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info">INV-{{ $rental->inventory_id }}</span>
                                        @if($rental->inventory && $rental->inventory->film)
                                            <br>
                                            <small class="text-muted">{{ $rental->inventory->film->title }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($rental->staff)
                                            <div>
                                                {{ $rental->staff->full_name }}
                                                <br>
                                                <small class="text-muted">Tienda {{ $rental->staff->store_id }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">Empleado no encontrado</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            {{ $rental->rental_date->format('d/m/Y') }}
                                            <br>
                                            <small class="text-muted">{{ $rental->rental_date->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($rental->return_date)
                                            <div class="text-success">
                                                {{ $rental->return_date->format('d/m/Y') }}
                                                <br>
                                                <small>{{ $rental->return_date->format('H:i') }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">Pendiente</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $daysRented > 3 ? 'bg-warning' : 'bg-secondary' }}">
                                            {{ $daysRented }} día{{ $daysRented != 1 ? 's' : '' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($rental->return_date)
                                            <span class="badge bg-success">Devuelto</span>
                                        @elseif($isOverdue)
                                            <span class="badge bg-danger">Atrasado</span>
                                        @else
                                            <span class="badge bg-warning">Activo</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <!-- Ver -->
                                            <a href="{{ route('rentals.show', $rental) }}" 
                                               class="btn btn-outline-info" 
                                               title="Ver detalles">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <!-- Editar -->
                                            <a href="{{ route('rentals.edit', $rental) }}" 
                                               class="btn btn-outline-primary" 
                                               title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <!-- Marcar como devuelto (solo si está activo) -->
                                            @if(!$rental->return_date)
                                                <form method="POST" action="{{ route('rentals.return', $rental) }}" 
                                                      style="display: inline-block;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" 
                                                            class="btn btn-outline-success" 
                                                            title="Marcar como devuelto"
                                                            onclick="return confirm('¿Marcar esta renta como devuelto?')">
                                                        <i class="bi bi-check-circle"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            <!-- Eliminar -->
                                            <form method="POST" action="{{ route('rentals.destroy', $rental) }}" 
                                                  style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-outline-danger" 
                                                        title="Eliminar"
                                                        onclick="return confirm('¿Está seguro de eliminar esta renta?\n\nEsta acción no se puede deshacer.')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-collection-play fs-1 text-muted mb-3"></i>
                    <h5 class="text-muted">No hay rentas registradas</h5>
                    <p class="text-muted mb-3">
                        @if(request()->hasAny(['status', 'customer_id', 'date_from', 'date_to']))
                            No se encontraron rentas que coincidan con los filtros aplicados.
                        @else
                            Comienza creando una nueva renta de película.
                        @endif
                    </p>
                    <a href="{{ route('rentals.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Crear Primera Renta
                    </a>
                </div>
            @endif
        </div>

        @if($rentals->hasPages())
            <div class="card-footer bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">
                            Mostrando {{ $rentals->firstItem() }} - {{ $rentals->lastItem() }} 
                            de {{ $rentals->total() }} registros
                        </small>
                    </div>
                    <div>
                        {{ $rentals->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection