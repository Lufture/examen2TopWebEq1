@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-3">Mis Rentas</h1>
            <p class="text-muted">Historial de películas rentadas</p>
        </div>
    </div>

    @if($rentals->count() > 0)
        <div class="row">
            @foreach($rentals as $rental)
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $rental->inventory->film->title }}</h5>

                            <dl class="row mb-3">
                                <dt class="col-sm-4">Fecha Renta:</dt>
                                <dd class="col-sm-8">{{ $rental->rental_date->format('d/m/Y H:i') }}</dd>

                                <dt class="col-sm-4">Empleado:</dt>
                                <dd class="col-sm-8">{{ $rental->staff ? $rental->staff->first_name : 'N/A' }}</dd>

                                <dt class="col-sm-4">Estado:</dt>
                                <dd class="col-sm-8">
                                    @if($rental->return_date)
                                        <span class="badge bg-success">Devuelto</span>
                                        <br>
                                        <small class="text-muted">{{ $rental->return_date->format('d/m/Y H:i') }}</small>
                                    @else
                                        <span class="badge bg-warning">Activo</span>
                                        @if($rental->isOverdue())
                                            <br>
                                            <small class="text-danger">
                                                ⚠️ Vencido hace {{ $rental->rental_date->diffInDays(now()) }} días
                                            </small>
                                        @endif
                                    @endif
                                </dd>

                                @if($rental->payment)
                                    <dt class="col-sm-4">Pago:</dt>
                                    <dd class="col-sm-8">
                                        <span class="badge bg-info">{{ number_format($rental->payment->amount, 2) }}</span>
                                    </dd>
                                @endif
                            </dl>

                            <a href="{{ route('rentals.show', $rental) }}" class="btn btn-sm btn-primary">
                                Ver Detalles
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Paginación -->
        <div class="row">
            <div class="col-md-12">
                {{ $rentals->links() }}
            </div>
        </div>
    @else
        <div class="alert alert-info" role="alert">
            <strong>No tienes rentas registradas.</strong><br>
            <a href="{{ route('catalog') }}" class="btn btn-sm btn-primary mt-2">
                Explorar Catálogo
            </a>
        </div>
    @endif
</div>
@endsection