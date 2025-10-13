@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-3">
                <i class="fas fa-list"></i> Mis Rentas
            </h1>
            <p class="text-muted">Historial completo de tus rentas de películas</p>
        </div>
    </div>

    {{-- Estadísticas --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-primary">
                <div class="card-body text-center">
                    <i class="fas fa-film fa-2x text-primary mb-2"></i>
                    <h3 class="mb-0">{{ $stats['total'] }}</h3>
                    <small class="text-muted">Total de Rentas</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-warning">
                <div class="card-body text-center">
                    <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                    <h3 class="mb-0">{{ $stats['active'] }}</h3>
                    <small class="text-muted">Rentas Activas</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-success">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                    <h3 class="mb-0">{{ $stats['returned'] }}</h3>
                    <small class="text-muted">Devueltas</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('client.my-rentals') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Estado</label>
                        <select name="status" class="form-select">
                            <option value="">Todas</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                                Activas
                            </option>
                            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>
                                Devueltas
                            </option>
                        </select>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-filter"></i> Filtrar
                        </button>
                        @if(request()->hasAny(['status']))
                            <a href="{{ route('client.my-rentals') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Limpiar
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Lista de rentas --}}
    @if($rentals->count() > 0)
        <div class="row">
            @foreach($rentals as $rental)
                <div class="col-md-12 mb-3">
                    <div class="card shadow-sm hover-card">
                        <div class="card-body">
                            <div class="row align-items-center">
                                {{-- Poster --}}
                                <div class="col-md-2">
                                    <div class="d-flex align-items-center justify-content-center"
                                         style="height: 120px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                        <i class="fas fa-film fa-2x text-white opacity-50"></i>
                                    </div>
                                </div>

                                {{-- Información --}}
                                <div class="col-md-6">
                                    <h5 class="mb-2">{{ $rental->inventory->film->title }}</h5>
                                    <p class="text-muted small mb-2">
                                        {{ Str::limit($rental->inventory->film->description, 100) }}
                                    </p>
                                    <div class="mb-1">
                                        @foreach($rental->inventory->film->categories as $category)
                                            <span class="badge bg-info text-dark me-1">{{ $category->name }}</span>
                                        @endforeach
                                    </div>
                                    <small class="text-muted">
                                        <i class="fas fa-store"></i> Tienda #{{ $rental->inventory->store_id }} |
                                        <i class="fas fa-calendar"></i> Rentada: {{ $rental->rental_date->format('d/m/Y') }}
                                    </small>
                                </div>

                                {{-- Estado y acciones --}}
                                <div class="col-md-4 text-end">
                                    @if($rental->return_date)
                                        <span class="badge bg-success mb-2">
                                            <i class="fas fa-check-circle"></i> DEVUELTA
                                        </span>
                                        <p class="text-muted small mb-2">
                                            Devuelta: {{ $rental->return_date->format('d/m/Y') }}
                                        </p>
                                        <p class="text-muted small mb-0">
                                            Duración: {{ $rental->days_rented }} día(s)
                                        </p>
                                    @else
                                        @if($rental->isOverdue())
                                            <span class="badge bg-danger mb-2">
                                                <i class="fas fa-exclamation-circle"></i> VENCIDA
                                            </span>
                                            <p class="text-danger small mb-2">
                                                <strong>{{ $rental->overdue_days }} día(s) de retraso</strong>
                                            </p>
                                            <p class="text-danger small mb-2">
                                                <i class="fas fa-dollar-sign"></i> Multa: ${{ number_format($rental->late_fee, 2) }}
                                            </p>
                                        @elseif($rental->isDueSoon())
                                            <span class="badge bg-warning text-dark mb-2">
                                                <i class="fas fa-clock"></i> POR VENCER
                                            </span>
                                            <p class="text-warning small mb-2">
                                                <strong>{{ $rental->days_remaining }} día(s) restante(s)</strong>
                                            </p>
                                        @else
                                            <span class="badge bg-info mb-2">
                                                <i class="fas fa-hourglass-half"></i> ACTIVA
                                            </span>
                                            <p class="text-muted small mb-2">
                                                {{ $rental->days_remaining }} día(s) restante(s)
                                            </p>
                                        @endif
                                        <p class="text-muted small mb-2">
                                            Fecha límite: {{ $rental->due_date->format('d/m/Y') }}
                                        </p>
                                    @endif

                                    <a href="{{ route('client.rental.show', $rental) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Ver Detalles
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Paginación --}}
        <div class="mt-4 d-flex justify-content-center">
            {{ $rentals->links() }}
        </div>
    @else
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">No tienes rentas registradas</h5>
                <p class="text-muted">Explora nuestro catálogo y comienza a rentar películas</p>
                <a href="{{ route('client.catalog') }}" class="btn btn-primary mt-3">
                    <i class="fas fa-film"></i> Explorar Catálogo
                </a>
            </div>
        </div>
    @endif
</div>

<style>
.hover-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.hover-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.15) !important;
}
</style>
@endsection