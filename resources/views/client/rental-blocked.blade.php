@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-warning">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">
                        <i class="fas fa-exclamation-triangle"></i> No puedes rentar en este momento
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <h5><i class="fas fa-info-circle"></i> Rentas Pendientes</h5>
                        <p class="mb-0">
                            Tienes <strong>{{ $pendingRentals->count() }}</strong> película(s) sin devolver.
                            Debes devolverlas antes de poder rentar nuevas películas.
                        </p>
                    </div>

                    <h5 class="mt-4 mb-3">Películas pendientes de devolución:</h5>

                    <div class="list-group">
                        @foreach($pendingRentals as $rental)
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">
                                            <i class="fas fa-film text-primary"></i>
                                            {{ $rental->inventory->film->title ?? 'Película no disponible' }}
                                        </h6>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar"></i>
                                            Rentada: {{ $rental->rental_date->format('d/m/Y') }}
                                        </small>
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-clock"></i>
                                            Fecha límite: {{ $rental->rental_date->addDays(3)->format('d/m/Y') }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        @if($rental->isOverdue())
                                            <span class="badge bg-danger">
                                                <i class="fas fa-exclamation-circle"></i> VENCIDA
                                            </span>
                                            <br>
                                            <small class="text-danger">
                                                {{ $rental->overdue_days }} día(s) de retraso
                                            </small>
                                            <br>
                                            <small class="text-danger">
                                                Multa: ${{ number_format($rental->late_fee, 2) }}
                                            </small>
                                        @elseif($rental->isDueSoon())
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-clock"></i> Por vencer
                                            </span>
                                            <br>
                                            <small class="text-warning">
                                                {{ $rental->days_remaining }} día(s) restante(s)
                                            </small>
                                        @else
                                            <span class="badge bg-info">
                                                <i class="fas fa-check"></i> Activa
                                            </span>
                                            <br>
                                            <small class="text-muted">
                                                {{ $rental->days_remaining }} día(s) restante(s)
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($pendingRentals->where('status', 'overdue')->count() > 0)
                        <div class="alert alert-danger mt-4">
                            <h6><i class="fas fa-exclamation-triangle"></i> Atención</h6>
                            <p class="mb-0">
                                Tienes películas vencidas. Por favor, devuélvelas lo antes posible para evitar cargos adicionales.
                                Se está aplicando una multa de <strong>$1.00 por día</strong> de retraso.
                            </p>
                        </div>
                    @endif

                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('client.film.show', $film) }}" class="btn btn-outline-secondary flex-fill">
                            <i class="fas fa-arrow-left"></i> Volver a la película
                        </a>
                        <a href="{{ route('client.my-rentals') }}" class="btn btn-primary flex-fill">
                            <i class="fas fa-list"></i> Ver todas mis rentas
                        </a>
                    </div>
                </div>
            </div>

            {{-- Información adicional --}}
            <div class="card mt-3 shadow-sm">
                <div class="card-body">
                    <h6><i class="fas fa-question-circle"></i> ¿Cómo devolver una película?</h6>
                    <p class="small text-muted mb-0">
                        Para devolver tus películas, acércate a cualquiera de nuestras tiendas con tu película
                        y tu identificación. El personal te atenderá y marcará tu renta como devuelta.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection