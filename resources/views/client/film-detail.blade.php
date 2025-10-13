@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-4">
            {{-- Poster de la película --}}
            <div class="card shadow">
                <div class="card-body p-0">
                    <div class="d-flex align-items-center justify-content-center"
                         style="height: 500px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <i class="fas fa-film fa-5x text-white opacity-50"></i>
                    </div>
                </div>
            </div>

            {{-- Estado de disponibilidad --}}
            <div class="card mt-3 shadow-sm">
                <div class="card-body text-center">
                    @if($availableCount > 0)
                        <i class="fas fa-check-circle fa-3x text-success mb-2"></i>
                        <h5 class="text-success">Disponible</h5>
                        <p class="text-muted mb-0">{{ $availableCount }} copias disponibles</p>
                    @else
                        <i class="fas fa-times-circle fa-3x text-danger mb-2"></i>
                        <h5 class="text-danger">No Disponible</h5>
                        <p class="text-muted mb-0">Sin copias disponibles</p>
                    @endif
                </div>
            </div>

            {{-- Tiendas con disponibilidad --}}
            @if($availableCount > 0)
                <div class="card mt-3 shadow-sm">
                    <div class="card-header">
                        <i class="fas fa-store"></i> Disponible en:
                    </div>
                    <div class="list-group list-group-flush">
                        @foreach($film->inventories->groupBy('store_id') as $storeId => $items)
                            <div class="list-group-item">
                                <strong>Tienda #{{ $storeId }}</strong>
                                <span class="badge bg-primary float-end">{{ $items->count() }} copias</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-8">
            {{-- Información de la película --}}
            <div class="mb-3">
                <a href="{{ route('client.catalog') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Volver al catálogo
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="display-5 mb-3">{{ $film->title }}</h1>

                    <div class="mb-3">
                        @foreach($film->categories as $category)
                            <span class="badge bg-info text-dark me-1">{{ $category->name }}</span>
                        @endforeach
                        <span class="badge bg-warning text-dark ms-2">{{ $film->rating }}</span>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-calendar"></i> Año:</strong> {{ $film->release_year }}</p>
                            <p><strong><i class="fas fa-clock"></i> Duración:</strong> {{ $film->length }} minutos</p>
                            <p><strong><i class="fas fa-language"></i> Idioma:</strong> {{ $film->language->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-dollar-sign"></i> Tarifa de renta:</strong> ${{ number_format($film->rental_rate, 2) }}</p>
                            <p><strong><i class="fas fa-calendar-check"></i> Duración de renta:</strong> {{ $film->rental_duration }} días</p>
                            <p><strong><i class="fas fa-money-bill"></i> Costo de reposición:</strong> ${{ number_format($film->replacement_cost, 2) }}</p>
                        </div>
                    </div>

                    <hr>

                    <h5><i class="fas fa-align-left"></i> Sinopsis</h5>
                    <p class="text-justify">{{ $film->description }}</p>

                    @if($film->special_features)
                        <hr>
                        <h5><i class="fas fa-star"></i> Características Especiales</h5>
                        <p>{{ $film->special_features }}</p>
                    @endif

                    @if($film->actors->count() > 0)
                        <hr>
                        <h5><i class="fas fa-users"></i> Reparto</h5>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($film->actors->take(10) as $actor)
                                <span class="badge bg-secondary">
                                    {{ $actor->first_name }} {{ $actor->last_name }}
                                </span>
                            @endforeach
                            @if($film->actors->count() > 10)
                                <span class="badge bg-light text-dark">
                                    +{{ $film->actors->count() - 10 }} más
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- Botón de renta o advertencias --}}
            <div class="card mt-3 shadow-sm">
                <div class="card-body">
                    @if($hasPendingRentals)
                        <div class="alert alert-warning mb-3">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>No puedes rentar en este momento</strong><br>
                            Tienes {{ $pendingCount }} película(s) sin devolver.
                            Debes devolverlas antes de poder rentar nuevas películas.
                        </div>
                        <a href="{{ route('client.my-rentals') }}" class="btn btn-warning w-100">
                            <i class="fas fa-list"></i> Ver mis rentas pendientes
                        </a>
                    @elseif($availableCount == 0)
                        <div class="alert alert-danger">
                            <i class="fas fa-times-circle"></i>
                            <strong>No disponible</strong><br>
                            Esta película no tiene copias disponibles en este momento.
                        </div>
                        <a href="{{ route('client.catalog') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-search"></i> Buscar otras películas
                        </a>
                    @else
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <strong>¡Película disponible!</strong><br>
                            Puedes rentar esta película ahora mismo.
                        </div>
                        <a href="{{ route('client.rental.confirm', $film) }}" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-shopping-cart"></i> Rentar esta película
                        </a>

                        <div class="mt-3 text-center text-muted small">
                            <i class="fas fa-info-circle"></i>
                            Período de renta: {{ $film->rental_duration }} días |
                            Costo: ${{ number_format($film->rental_rate, 2) }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection