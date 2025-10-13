@extends('layouts.app')

@section('title', 'Películas Más Rentadas')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3><i class="bi bi-film"></i> Películas Más Rentadas</h3>
                    <p class="text-muted mb-0">Ranking de películas por número de rentas</p>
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
                    <form method="GET" action="{{ route('admin.business.top-movies') }}">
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
                                <label for="category_id" class="form-label">Categoría</label>
                                <select class="form-select" id="category_id" name="category_id">
                                    <option value="">Todas las categorías</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->category_id }}" {{ $categoryId == $category->category_id ? 'selected' : '' }}>
                                        {{ $category->name }}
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

            <!-- Tabla de Películas -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        Top {{ $limit }} Películas Más Rentadas
                        @if($categoryId)
                            - Categoría: {{ $categories->where('category_id', $categoryId)->first()->name ?? 'N/A' }}
                        @endif
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="60">Pos.</th>
                                    <th>Película</th>
                                    <th>Año</th>
                                    <th>Categoría</th>
                                    <th>Precio Renta</th>
                                    <th>Total Rentas</th>
                                    <th>Ingresos Generados</th>
                                    <th>Promedio por Renta</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topMovies as $index => $movie)
                                <tr>
                                    <td>
                                        @if($index < 3)
                                            <span class="badge position-badge position-{{ $index + 1 }}">{{ $index + 1 }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $index + 1 }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $movie->title }}</strong>
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ $movie->release_year }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $movie->category }}</span>
                                    </td>
                                    <td>
                                        <span class="text-success">${{ number_format($movie->rental_rate, 2) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary fs-6">{{ $movie->rental_count }}</span>
                                    </td>
                                    <td>
                                        <strong class="text-success">${{ number_format($movie->total_revenue ?? 0, 2) }}</strong>
                                    </td>
                                    <td>
                                        @if($movie->rental_count > 0 && $movie->total_revenue)
                                            ${{ number_format($movie->total_revenue / $movie->rental_count, 2) }}
                                        @else
                                            ${{ number_format($movie->rental_rate, 2) }}
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="bi bi-film" style="font-size: 2rem;"></i><br>
                                        No se encontraron películas con los filtros aplicados
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($topMovies->count() > 0)
                    <!-- Estadísticas del Set -->
                    <div class="row mt-4">
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Total Rentas</h6>
                                    <h4 class="text-primary">{{ number_format($topMovies->sum('rental_count')) }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Ingresos Totales</h6>
                                    <h4 class="text-success">${{ number_format($topMovies->sum('total_revenue'), 2) }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Promedio Rentas</h6>
                                    <h4 class="text-info">{{ number_format($topMovies->avg('rental_count'), 1) }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Promedio Ingresos</h6>
                                    <h4 class="text-warning">${{ number_format($topMovies->avg('total_revenue'), 2) }}</h4>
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