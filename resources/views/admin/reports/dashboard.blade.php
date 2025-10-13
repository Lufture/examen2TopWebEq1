@extends('layouts.app')

@section('title', 'Dashboard de Reportes')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3><i class="bi bi-graph-up-arrow"></i> Dashboard de Reportes</h3>
                    <p class="text-muted mb-0">Estadísticas y métricas del negocio</p>
                </div>
                <div>
                    <button class="btn btn-outline-primary" onclick="window.print()">
                        <i class="bi bi-printer"></i> Imprimir
                    </button>
                </div>
            </div>

            <!-- Estadísticas Generales -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Total Rentas</h6>
                                    <h3 class="mb-0">{{ number_format($stats['total_rentals']) }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-collection-play" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Rentas Activas</h6>
                                    <h3 class="mb-0">{{ number_format($stats['active_rentals']) }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-clock" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Clientes Activos</h6>
                                    <h3 class="mb-0">{{ number_format($stats['total_customers']) }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-people" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Ingresos Totales</h6>
                                    <h3 class="mb-0">${{ number_format($stats['total_revenue'], 2) }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-currency-dollar" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estadísticas Recientes -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6 class="card-title">Rentas Hoy</h6>
                            <h2 class="text-primary mb-0">{{ $stats['rentals_today'] }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6 class="card-title">Rentas Este Mes</h6>
                            <h2 class="text-success mb-0">{{ number_format($stats['rentals_this_month']) }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6 class="card-title">Total Películas</h6>
                            <h2 class="text-info mb-0">{{ number_format($stats['total_films']) }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráficos -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Rentas por Mes (Últimos 12 meses)</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="rentalsChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Ingresos por Mes (Últimos 12 meses)</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="revenueChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Películas y Clientes -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h5 class="card-title mb-0">Top 5 Películas Más Rentadas</h5>
                            <a href="{{ route('admin.business.top-movies') }}" class="btn btn-sm btn-outline-primary">
                                Ver Todas
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Posición</th>
                                            <th>Película</th>
                                            <th>Rentas</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($topMovies as $index => $movie)
                                        <tr>
                                            <td>
                                                <span class="badge badge-number">{{ $index + 1 }}</span>
                                            </td>
                                            <td>
                                                <strong>{{ $movie->title }}</strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary">{{ $movie->rental_count }}</span>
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
                        <div class="card-header d-flex justify-content-between">
                            <h5 class="card-title mb-0">Top 5 Clientes Más Activos</h5>
                            <a href="{{ route('admin.business.top-customers') }}" class="btn btn-sm btn-outline-primary">
                                Ver Todos
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Posición</th>
                                            <th>Cliente</th>
                                            <th>Rentas</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($topCustomers as $index => $customer)
                                        <tr>
                                            <td>
                                                <span class="badge badge-number">{{ $index + 1 }}</span>
                                            </td>
                                            <td>
                                                <strong>{{ $customer->first_name }} {{ $customer->last_name }}</strong><br>
                                                <small class="text-muted">{{ $customer->email }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-success">{{ $customer->rental_count }}</span>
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

            <!-- Enlaces Rápidos -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Reportes Detallados</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <a href="{{ route('admin.business.income') }}" class="btn btn-outline-primary w-100 mb-2">
                                        <i class="bi bi-currency-dollar"></i><br>
                                        Reportes de Ingresos
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('admin.business.top-movies') }}" class="btn btn-outline-success w-100 mb-2">
                                        <i class="bi bi-film"></i><br>
                                        Películas Más Rentadas
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('admin.business.top-customers') }}" class="btn btn-outline-info w-100 mb-2">
                                        <i class="bi bi-people"></i><br>
                                        Clientes Top
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('admin.activity-logs') }}" class="btn btn-outline-warning w-100 mb-2">
                                        <i class="bi bi-journal-text"></i><br>
                                        Logs de Actividad
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.badge-number {
    background: linear-gradient(45deg, #007bff, #0056b3);
    color: white;
    border-radius: 50%;
    width: 25px;
    height: 25px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    font-weight: bold;
}
</style>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Datos para los gráficos
    const monthlyRentals = @json($monthlyRentals);
    const monthlyRevenue = @json($monthlyRevenue);
    
    // Preparar datos para gráfico de rentas
    const rentalsLabels = monthlyRentals.map(item => {
        const monthNames = ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"];
        return monthNames[item.month - 1] + ' ' + item.year;
    }).reverse();
    const rentalsData = monthlyRentals.map(item => item.total).reverse();
    
    // Preparar datos para gráfico de ingresos
    const revenueLabels = monthlyRevenue.map(item => {
        const monthNames = ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"];
        return monthNames[item.month - 1] + ' ' + item.year;
    }).reverse();
    const revenueData = monthlyRevenue.map(item => parseFloat(item.total)).reverse();
    
    // Gráfico de Rentas
    const rentalsCtx = document.getElementById('rentalsChart').getContext('2d');
    new Chart(rentalsCtx, {
        type: 'line',
        data: {
            labels: rentalsLabels,
            datasets: [{
                label: 'Rentas',
                data: rentalsData,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
    
    // Gráfico de Ingresos
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: revenueLabels,
            datasets: [{
                label: 'Ingresos ($)',
                data: revenueData,
                backgroundColor: '#28a745',
                borderColor: '#1e7e34',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toFixed(2);
                        }
                    }
                }
            }
        }
    });
});
</script>
@endsection