@extends('layouts.app')

@section('title', 'Reportes de Ingresos')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3><i class="bi bi-currency-dollar"></i> Reportes de Ingresos</h3>
                    <p class="text-muted mb-0">Análisis detallado de ingresos por período</p>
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
                    <form method="GET" action="{{ route('admin.business.income') }}">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="date_from" class="form-label">Fecha Desde</label>
                                <input type="date" class="form-control" id="date_from" name="date_from" value="{{ $dateFrom }}">
                            </div>
                            <div class="col-md-4">
                                <label for="date_to" class="form-label">Fecha Hasta</label>
                                <input type="date" class="form-control" id="date_to" name="date_to" value="{{ $dateTo }}">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search"></i> Filtrar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Resumen -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h6 class="card-title">Ingresos Totales</h6>
                            <h2 class="mb-0">${{ number_format($totalIncome, 2) }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h6 class="card-title">Total Transacciones</h6>
                            <h2 class="mb-0">{{ number_format($totalTransactions) }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <h6 class="card-title">Promedio por Transacción</h6>
                            <h2 class="mb-0">${{ $totalTransactions > 0 ? number_format($totalIncome / $totalTransactions, 2) : '0.00' }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ingresos Diarios -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Ingresos por Día</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Ingresos</th>
                                    <th>Transacciones</th>
                                    <th>Promedio</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dailyIncome as $day)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($day->date)->format('d/m/Y') }}</td>
                                    <td>
                                        <strong class="text-success">${{ number_format($day->total, 2) }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $day->transactions }}</span>
                                    </td>
                                    <td>
                                        ${{ number_format($day->total / $day->transactions, 2) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        No hay datos para el período seleccionado
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Ingresos por Tienda y Categoría -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Ingresos por Tienda</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Tienda</th>
                                            <th>Ingresos</th>
                                            <th>Trans.</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($incomeByStore as $store)
                                        <tr>
                                            <td>
                                                <strong>Tienda {{ $store->store_id }}</strong><br>
                                                <small class="text-muted">{{ $store->address }}, {{ $store->city }}</small>
                                            </td>
                                            <td>
                                                <span class="text-success">${{ number_format($store->total, 2) }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $store->transactions }}</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Ingresos por Categoría</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Categoría</th>
                                            <th>Ingresos</th>
                                            <th>Trans.</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($incomeByCategory as $category)
                                        <tr>
                                            <td>
                                                <strong>{{ $category->category }}</strong>
                                            </td>
                                            <td>
                                                <span class="text-success">${{ number_format($category->total, 2) }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $category->transactions }}</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection