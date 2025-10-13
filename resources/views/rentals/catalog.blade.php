@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-3">Catálogo de Películas</h1>
            <p class="text-muted">Explora nuestras películas disponibles</p>
        </div>
    </div>

    <!-- Filtros -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Filtros</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('catalog') }}" class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Buscar</label>
                            <input type="text" name="buscar" class="form-control"
                                   value="{{ request('buscar') }}" placeholder="Título o descripción...">
                        </div>

                        <div class="col-md-2 mb-3">
                            <label class="form-label">Categoría</label>
                            <select name="categoria" class="form-select">
                                <option value="">Todas</option>
                                <option value="Action" {{ request('categoria') === 'Action' ? 'selected' : '' }}>Acción</option>
                                <option value="Comedy" {{ request('categoria') === 'Comedy' ? 'selected' : '' }}>Comedia</option>
                                <option value="Drama" {{ request('categoria') === 'Drama' ? 'selected' : '' }}>Drama</option>
                                <option value="Horror" {{ request('categoria') === 'Horror' ? 'selected' : '' }}>Terror</option>
                                <option value="Romance" {{ request('categoria') === 'Romance' ? 'selected' : '' }}>Romance</option>
                                <option value="Sci-Fi" {{ request('categoria') === 'Sci-Fi' ? 'selected' : '' }}>Sci-Fi</option>
                            </select>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label class="form-label">Año</label>
                            <input type="number" name="anio" class="form-control"
                                   value="{{ request('anio') }}" placeholder="2006..." min="1900" max="{{ date('Y') }}">
                        </div>

                        <div class="col-md-2 mb-3">
                            <label class="form-label">Clasificación</label>
                            <select name="rating" class="form-select">
                                <option value="">Todas</option>
                                <option value="G" {{ request('rating') === 'G' ? 'selected' : '' }}>G</option>
                                <option value="PG" {{ request('rating') === 'PG' ? 'selected' : '' }}>PG</option>
                                <option value="PG-13" {{ request('rating') === 'PG-13' ? 'selected' : '' }}>PG-13</option>
                                <option value="R" {{ request('rating') === 'R' ? 'selected' : '' }}>R</option>
                                <option value="NC-17" {{ request('rating') === 'NC-17' ? 'selected' : '' }}>NC-17</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i> Filtrar
                            </button>
                        </div>
                    </form>

                    <div class="text-end">
                        <a href="{{ route('catalog') }}" class="btn btn-sm btn-secondary">Limpiar Filtros</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grid de Películas -->
    @if($films->count() > 0)
        <div class="row">
            @foreach($films as $film)
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $film->title }}</h5>

                            <p class="card-text small text-muted">
                                {{ Str::limit($film->description, 100) }}
                            </p>

                            <dl class="small">
                                <dt>Año:</dt>
                                <dd>{{ $film->release_year }}</dd>

                                <dt>Clasificación:</dt>
                                <dd>
                                    <span class="badge bg-info">{{ $film->rating }}</span>
                                </dd>

                                <dt>Duración:</dt>
                                <dd>{{ $film->length }} min</dd>

                                <dt>Categorías:</dt>
                                <dd>
                                    @forelse($film->categories as $category)
                                        <span class="badge bg-secondary">{{ $category->name }}</span>
                                    @empty
                                        <span class="text-muted">N/A</span>
                                    @endforelse
                                </dd>
                            </dl>
                        </div>

                        <div class="card-footer bg-transparent">
                            <a href="{{ route('rentals.create') }}" class="btn btn-sm btn-primary w-100">
                                <i class="bi bi-plus-circle"></i> Rentar
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Paginación -->
        <div class="row">
            <div class="col-md-12">
                {{ $films->links() }}
            </div>
        </div>
    @else
        <div class="alert alert-info" role="alert">
            <strong>No se encontraron películas.</strong> Intenta con otros filtros.
        </div>
    @endif
</div>
@endsection