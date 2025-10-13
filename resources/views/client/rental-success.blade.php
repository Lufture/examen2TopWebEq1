@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            {{-- Mensaje de éxito --}}
            <div class="card shadow border-success mb-4">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle fa-5x text-success"></i>
                    </div>
                    <h2 class="text-success mb-3">¡Renta Exitosa!</h2>
                    <p class="lead mb-0">
                        Tu película ha sido rentada correctamente
                    </p>
                </div>
            </div>

            {{-- Detalles de la renta --}}
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-receipt"></i> Detalles de tu Renta
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>ID de Renta:</strong></p>
                            <p class="text-muted">#{{ $rental->rental_id }}</p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <p><strong>Fecha de Renta:</strong></p>
                            <p class="text-muted">{{ $rental->rental_date->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>

                    <hr>

                    <div class="row align-items-center mb-3">
                        <div class="col-md-3">
                            <div class="d-flex align-items-center justify-content-center bg-gradient"
                                 style="height: 150px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="fas fa-film fa-3x text-white opacity-50"></i>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <h4>{{ $rental->inventory->film->title }}</h4>
                            <p class="text-muted mb-2">
                                {{ Str::limit($rental->inventory->film->description, 120) }}
                            </p>
                            <div class="mb-2">
                                @foreach($rental->inventory->film->categories as $category)
                                    <span class="badge bg-info text-dark me-1">{{ $category->name }}</span>
                                @endforeach
                                <span class="badge bg-warning text-dark">{{ $rental->inventory->film->rating }}</span>
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- Información importante --}}
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-calendar-alt"></i> Fecha Límite de Devolución</h6>
                        <p class="mb-2">
                            <strong class="fs-4">{{ $rental->due_date->format('d/m/Y') }}</strong>
                        </p>
                        <small class="text-muted">
                            <i class="fas fa-clock"></i>
                            Tienes {{ $rental->days_remaining }} días para devolver esta película
                        </small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6><i class="fas fa-store"></i> Tienda</h6>
                                    <p class="mb-0">{{ $rental->inventory->store->address->address ?? 'Tienda #' . $rental->inventory->store_id }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6><i class="fas fa-dollar-sign"></i> Costo</h6>
                                    <p class="mb-0 fs-5 text-primary">
                                        <strong>${{ number_format($rental->inventory->film->rental_rate, 2) }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Recordatorio --}}
                    <div class="alert alert-info mt-3 mb-0">
                        <h6><i class="fas fa-lightbulb"></i> Recordatorio</h6>
                        <ul class="mb-0 small">
                            <li>Devuelve la película antes de la fecha límite para evitar multas.</li>
                            <li>La multa por retraso es de <strong>$1.00 por día</strong>.</li>
                            <li>Puedes devolver tu película en cualquiera de nuestras tiendas.</li>
                            <li>Solo podrás rentar nuevas películas después de devolver esta.</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Botones de acción --}}
            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('client.my-rentals') }}" class="btn btn-primary flex-fill">
                    <i class="fas fa-list"></i> Ver Mis Rentas
                </a>
                <a href="{{ route('client.catalog') }}" class="btn btn-outline-secondary flex-fill">
                    <i class="fas fa-search"></i> Explorar Catálogo
                </a>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary flex-fill">
                    <i class="fas fa-home"></i> Ir al Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection