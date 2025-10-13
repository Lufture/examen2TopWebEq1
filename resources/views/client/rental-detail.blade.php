@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- Botón de regreso --}}
    <div class="mb-3">
        <a href="{{ route('client.my-rentals') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Volver a mis rentas
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-10">
            {{-- Encabezado con estado --}}
            <div class="card shadow mb-4">
                <div class="card-header {{ $rental->return_date ? 'bg-success' : ($rental->isOverdue() ? 'bg-danger' : 'bg-primary') }} text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-receipt"></i> Renta #{{ $rental->rental_id }}
                        </h4>
                        @if($rental->return_date)
                            <span class="badge bg-light text-success">
                                <i class="fas fa-check-circle"></i> DEVUELTA
                            </span>
                        @elseif($rental->isOverdue())
                            <span class="badge bg-light text-danger">
                                <i class="fas fa-exclamation-circle"></i> VENCIDA
                            </span>
                        @else
                            <span class="badge bg-light text-primary">
                                <i class="fas fa-hourglass-half"></i> ACTIVA
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="row">
                {{-- Columna izquierda: Información de la película --}}
                <div class="col-md-5">
                    <div class="card shadow mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-film"></i> Película</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-center mb-3"
                                 style="height: 300px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="fas fa-film fa-5x text-white opacity-50"></i>
                            </div>

                            <h4>{{ $rental->inventory->film->title }}</h4>

                            <div class="mb-3">
                                @foreach($rental->inventory->film->categories as $category)
                                    <span class="badge bg-info text-dark me-1">{{ $category->name }}</span>
                                @endforeach
                                <span class="badge bg-warning text-dark">{{ $rental->inventory->film->rating }}</span>
                            </div>

                            <p class="text-muted small">{{ $rental->inventory->film->description }}</p>

                            <hr>

                            <div class="row text-center">
                                <div class="col-6">
                                    <small class="text-muted">Año</small>
                                    <p class="mb-0"><strong>{{ $rental->inventory->film->release_year }}</strong></p>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Duración</small>
                                    <p class="mb-0"><strong>{{ $rental->inventory->film->length }} min</strong></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Columna derecha: Detalles de la renta --}}
                <div class="col-md-7">
                    {{-- Información general --}}
                    <div class="card shadow mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-info-circle"></i> Información de la Renta</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <tbody>
                                    <tr>
                                        <td class="text-muted">ID de Renta:</td>
                                        <td><strong>#{{ $rental->rental_id }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Fecha de Renta:</td>
                                        <td>{{ $rental->rental_date->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Fecha Límite:</td>
                                        <td>
                                            <strong>{{ $rental->due_date->format('d/m/Y') }}</strong>
                                            @if(!$rental->return_date && $rental->isDueSoon())
                                                <span class="badge bg-warning text-dark ms-2">¡Próximo a vencer!</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Fecha de Devolución:</td>
                                        <td>
                                            @if($rental->return_date)
                                                <span class="text-success">
                                                    <i class="fas fa-check"></i> {{ $rental->return_date->format('d/m/Y H:i') }}
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark">Pendiente</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Tienda:</td>
                                        <td>
                                            <i class="fas fa-store"></i> Tienda #{{ $rental->inventory->store_id }}
                                            @if($rental->inventory->store->address)
                                                <br>
                                                <small class="text-muted">{{ $rental->inventory->store->address->address }}</small>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Atendido por:</td>
                                        <td>{{ $rental->staff->first_name }} {{ $rental->staff->last_name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Duración:</td>
                                        <td>
                                            @if($rental->return_date)
                                                {{ $rental->days_rented }} día(s)
                                            @else
                                                {{ $rental->rental_date->diffInDays(now()) }} día(s) (en curso)
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Estado actual --}}
                    @if(!$rental->return_date)
                        <div class="card shadow mb-4">
                            <div class="card-header {{ $rental->isOverdue() ? 'bg-danger' : 'bg-info' }} text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-clock"></i> Estado Actual
                                </h5>
                            </div>
                            <div class="card-body">
                                @if($rental->isOverdue())
                                    <div class="alert alert-danger mb-3">
                                        <h5><i class="fas fa-exclamation-triangle"></i> Renta Vencida</h5>
                                        <p class="mb-2">Esta renta está vencida desde hace <strong>{{ $rental->overdue_days }} día(s)</strong></p>
                                        <p class="mb-0">Se está aplicando una multa de <strong>${{ number_format($rental->late_fee, 2) }}</strong></p>
                                    </div>
                                @elseif($rental->isDueSoon())
                                    <div class="alert alert-warning mb-3">
                                        <h5><i class="fas fa-clock"></i> Próxima a Vencer</h5>
                                        <p class="mb-0">Te quedan <strong>{{ $rental->days_remaining }} día(s)</strong> para devolver esta película</p>
                                    </div>
                                @else
                                    <div class="alert alert-info mb-3">
                                        <h5><i class="fas fa-check"></i> Renta Activa</h5>
                                        <p class="mb-0">Te quedan <strong>{{ $rental->days_remaining }} día(s)</strong> para devolver esta película</p>
                                    </div>
                                @endif

                                <div class="text-center">
                                    <p class="mb-2"><strong>Devuélvela antes de:</strong></p>
                                    <h3 class="{{ $rental->isOverdue() ? 'text-danger' : 'text-primary' }}">
                                        {{ $rental->due_date->format('d/m/Y') }}
                                    </h3>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Información de costos --}}
                    <div class="card shadow mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-dollar-sign"></i> Costos</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm mb-0">
                                <tbody>
                                    <tr>
                                        <td>Costo de Renta:</td>
                                        <td class="text-end"><strong>${{ number_format($rental->inventory->film->rental_rate, 2) }}</strong></td>
                                    </tr>
                                    @if($rental->isOverdue() && !$rental->return_date)
                                        <tr class="table-danger">
                                            <td>Multa por Retraso ({{ $rental->overdue_days }} días):</td>
                                            <td class="text-end text-danger"><strong>${{ number_format($rental->late_fee, 2) }}</strong></td>
                                        </tr>
                                        <tr class="table-danger">
                                            <td><strong>Total a Pagar:</strong></td>
                                            <td class="text-end text-danger"><strong>${{ number_format($rental->inventory->film->rental_rate + $rental->late_fee, 2) }}</strong></td>
                                        </tr>
                                    @endif
                                    @if($rental->payment)
                                        <tr class="table-success">
                                            <td><strong>Pago Realizado:</strong></td>
                                            <td class="text-end text-success">
                                                <i class="fas fa-check-circle"></i>
                                                <strong>${{ number_format($rental->payment->amount, 2) }}</strong>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Recordatorios --}}
                    @if(!$rental->return_date)
                        <div class="card shadow">
                            <div class="card-body">
                                <h6><i class="fas fa-lightbulb"></i> Recordatorio</h6>
                                <ul class="small text-muted mb-0">
                                    <li>Devuelve la película en cualquiera de nuestras tiendas</li>
                                    <li>La multa por retraso es de $1.00 por día</li>
                                    <li>Solo puedes tener una película rentada a la vez</li>
                                    <li>Lleva tu identificación al momento de devolver</li>
                                </ul>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection