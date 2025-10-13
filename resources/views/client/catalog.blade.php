@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-3">
                <i class="fas fa-film"></i> Catálogo de Películas
            </h1>
            <p class="text-muted">Explora nuestro catálogo y renta tus películas favoritas</p>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('client.catalog') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Buscar</label>
                        <input type="text" name="search" class="form-control"
                               placeholder="Título o descripción..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Categoría</label>
                        <select name="category" class="form-select">
                            <option value="">Todas</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->category_id }}"
                                    {{ request('category') == $category->category_id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Año</label>
                        <select name="year" class="form-select">
                            <option value="">Todos</option>
                            @foreach($years as $year)
                                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Rating</label>
                        <select name="rating" class="form-select">
                            <option value="">Todos</option>
                            @foreach($ratings as $rating)
                                <option value="{{ $rating }}" {{ request('rating') == $rating ? 'selected' : '' }}>
                                    {{ $rating }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>

                @if(request()->hasAny(['search', 'category', 'year', 'rating']))
                    <div class="mt-3">
                        <a href="{{ route('client.catalog') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-times"></i> Limpiar filtros
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    {{-- Grid de películas --}}
    @if($films->count() > 0)
        <div class="row g-4">
            @foreach($films as $film)
                <div class="col-md-3 col-sm-6">
                    <div class="card h-100 shadow-sm hover-card">
                        <div class="position-relative">
                            @if($film->inventories->count() > 0)
                                <span class="badge bg-success position-absolute top-0 end-0 m-2">
                                    <i class="fas fa-check"></i> Disponible
                                </span>
                            @else
                                <span class="badge bg-danger position-absolute top-0 end-0 m-2">
                                    <i class="fas fa-times"></i> No disponible
                                </span>
                            @endif

                            <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center"
                                 style="height: 300px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="fas fa-film fa-3x text-white opacity-50"></i>
                            </div>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $film->title }}</h5>

                            <div class="mb-2">
                                @foreach($film->categories as $category)
                                    <span class="badge bg-info text-dark me-1">{{ $category->name }}</span>
                                @endforeach
                            </div>

                            <div class="text-muted small mb-2">
                                <i class="fas fa-calendar"></i> {{ $film->release_year }} |
                                <i class="fas fa-clock"></i> {{ $film->length }} min
                            </div>

                            <p class="card-text small text-muted flex-grow-1">
                                {{ Str::limit($film->description, 100) }}
                            </p>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-warning text-dark">
                                    {{ $film->rating }}
                                </span>
                                <a href="{{ route('client.film.show', $film) }}" class="btn btn-sm btn-primary">
                                    Ver detalles <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Paginación --}}
        <div class="mt-4 d-flex justify-content-center">
            {{ $films->links() }}
        </div>
    @else
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> No se encontraron películas con los criterios de búsqueda.
        </div>
    @endif
</div>

<style>
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2) !important;
}
</style>
@endsection