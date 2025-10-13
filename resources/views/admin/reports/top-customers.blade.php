@extends('layouts.app')

@section('title', 'Clientes Más Activos')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3><i class="bi bi-people"></i> Clientes Más Activos</h3>
                    <p class="text-muted mb-0">Ranking de clientes por número de rentas</p>
                </div>
                <div>
                    <a href="{{ route('admin.business.dashboard') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Volver al Dashboard
                    </a>
                </div>
            </div>

            <!-- Filtros -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.business.top-customers') }}">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="limit" class="form-label">Número de Resultados</label>
                                <select class="form-select" id="limit" name="limit">
                                    <option value="10" {{ $limit == 10 ? 'selected' : '' }}>Top 10</option>
                                    <option value="20" {{ $limit == 20 ? 'selected' : '' }}>Top 20</option>
                                    <option value="50" {{ $limit == 50 ? 'selected' : '' }}>Top 50</option>
                                    <option value="100" {{ $limit == 100 ? 'selected' : '' }}>Top 100</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="store_id" class="form-label">Tienda</label>
                                <select class="form-select" id="store_id" name="store_id">
                                    <option value="">Todas las tiendas</option>
                                    @foreach($stores as $store)
                                    <option value="{{ $store->store_id }}" {{ $storeId == $store->store_id ? 'selected' : '' }}>
                                        Tienda {{ $store->store_id }} - {{ $store->address }}, {{ $store->city }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="date_from" class="form-label">Desde</label>
                                <input type="date" class="form-control" id="date_from" name="date_from" value="{{ $dateFrom }}">
                            </div>
                            <div class="col-md-2">
                                <label for="date_to" class="form-label">Hasta</label>
                                <input type="date" class="form-control" id="date_to" name="date_to" value="{{ $dateTo }}">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search"></i> Filtrar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabla de Clientes -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        Top {{ $limit }} Clientes Más Activos
                        @if($storeId)
                            - Tienda {{ $storeId }}
                        @endif
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="60">Pos.</th>
                                    <th>Cliente</th>
                                    <th>Email</th>
                                    <th>Tienda</th>
                                    <th>Total Rentas</th>
                                    <th>Total Gastado</th>
                                    <th>Promedio por Renta</th>
                                    <th>Última Renta</th>
                                    <th>Cliente Desde</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topCustomers as $index => $customer)
                                <tr>
                                    <td>
                                        @if($index < 3)
                                            <span class="badge position-badge position-{{ $index + 1 }}">{{ $index + 1 }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $index + 1 }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $customer->first_name }} {{ $customer->last_name }}</strong>
                                            <br>
                                            <small class="text-muted">ID: {{ $customer->customer_id }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ $customer->email }}</span>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="badge bg-info">Tienda {{ $customer->store_id }}</span>
                                            <br>
                                            <small class="text-muted">{{ $customer->store_address }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary fs-6">{{ $customer->rental_count }}</span>
                                    </td>
                                    <td>
                                        @if($customer->total_spent)
                                            <strong class="text-success">${{ number_format($customer->total_spent, 2) }}</strong>
                                        @else
                                            <span class="text-muted">$0.00</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($customer->rental_count > 0 && $customer->total_spent)
                                            ${{ number_format($customer->total_spent / $customer->rental_count, 2) }}
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($customer->last_rental)
                                            <span class="text-muted">{{ \Carbon\Carbon::parse($customer->last_rental)->format('d/m/Y') }}</span>
                                            <br>
                                            <small class="text-muted">
                                                {{ \Carbon\Carbon::parse($customer->last_rental)->diffForHumans() }}
                                            </small>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ \Carbon\Carbon::parse($customer->create_date)->format('d/m/Y') }}</span>
                                        <br>
                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($customer->create_date)->diffForHumans() }}
                                        </small>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        <i class="bi bi-people" style="font-size: 2rem;"></i><br>
                                        No se encontraron clientes con los filtros aplicados
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($topCustomers->count() > 0)
                    <!-- Estadísticas del Set -->
                    <div class="row mt-4">
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Total Rentas</h6>
                                    <h4 class="text-primary">{{ number_format($topCustomers->sum('rental_count')) }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Total Gastado</h6>
                                    <h4 class="text-success">${{ number_format($topCustomers->sum('total_spent'), 2) }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Promedio Rentas</h6>
                                    <h4 class="text-info">{{ number_format($topCustomers->avg('rental_count'), 1) }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Promedio Gastado</h6>
                                    <h4 class="text-warning">${{ number_format($topCustomers->avg('total_spent'), 2) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Distribución por Tienda -->
                    @if(!$storeId)
                    <div class="card mt-4">
                        <div class="card-header">
                            <h6 class="card-title mb-0">Distribución por Tienda</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @php
                                    $storeDistribution = $topCustomers->groupBy('store_id')->map(function($group) {
                                        return [
                                            'count' => $group->count(),
                                            'total_rentals' => $group->sum('rental_count'),
                                            'total_spent' => $group->sum('total_spent'),
                                            'store_address' => $group->first()->store_address
                                        ];
                                    });
                                @endphp
                                @foreach($storeDistribution as $storeId => $data)
                                <div class="col-md-6 mb-3">
                                    <div class="card border">
                                        <div class="card-body">
                                            <h6 class="card-title">Tienda {{ $storeId }}</h6>
                                            <p class="text-muted small">{{ $data['store_address'] }}</p>
                                            <div class="row text-center">
                                                <div class="col-4">
                                                    <div class="text-primary">{{ $data['count'] }}</div>
                                                    <small class="text-muted">Clientes</small>
                                                </div>
                                                <div class="col-4">
                                                    <div class="text-success">{{ $data['total_rentals'] }}</div>
                                                    <small class="text-muted">Rentas</small>
                                                </div>
                                                <div class="col-4">
                                                    <div class="text-warning">${{ number_format($data['total_spent'], 0) }}</div>
                                                    <small class="text-muted">Gastado</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.position-badge {
    width: 35px;
    height: 35px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    font-weight: bold;
    border-radius: 50%;
}

.position-1 {
    background: linear-gradient(45deg, #FFD700, #FFA500);
    color: #fff;
}

.position-2 {
    background: linear-gradient(45deg, #C0C0C0, #A0A0A0);
    color: #fff;
}

.position-3 {
    background: linear-gradient(45deg, #CD7F32, #B8860B);
    color: #fff;
}
</style>
@endsection