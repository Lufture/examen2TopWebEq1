@extends('layouts.app')

@section('title', 'Detalles de Renta')

@php
    use Illuminate\Support\Facades\DB;
@endphp

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3><i class="bi bi-collection-play"></i> Renta #{{ $rental->rental_id }}</h3>
                    <p class="text-muted mb-0">Información detallada de la renta</p>
                </div>
                <div>
                    <a href="{{ route('rentals.edit', $rental) }}" class="btn btn-primary me-2">
                        <i class="bi bi-pencil"></i> Editar Renta
                    </a>
                    @if(!$rental->return_date)
                        <form method="POST" action="{{ route('rentals.return', $rental) }}" style="display: inline-block;" class="me-2">
                            @csrf
                            @method('PATCH')
                            <button type="submit" 
                                    class="btn btn-success"
                                    onclick="return confirm('¿Marcar esta renta como devuelta?')">
                                <i class="bi bi-check-circle"></i> Marcar Devuelto
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('rentals.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver a Lista
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- Información Principal -->
                <div class="col-md-8">
                    <!-- Estado de la Renta -->
                    <div class="card mb-4">
                        <div class="card-header {{ $rental->return_date ? 'bg-success' : ($rental->isOverdue() ? 'bg-danger' : 'bg-warning') }} text-white">
                            <h5 class="mb-0">
                                <i class="bi {{ $rental->return_date ? 'bi-check-circle' : ($rental->isOverdue() ? 'bi-exclamation-triangle' : 'bi-clock') }}"></i> 
                                Estado: 
                                @if($rental->return_date)
                                    Devuelto
                                @elseif($rental->isOverdue())
                                    Atrasado
                                @else
                                    Activo
                                @endif
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-group mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-hash"></i> ID de Renta
                                        </label>
                                        <p class="form-control-plaintext">{{ $rental->rental_id }}</p>
                                    </div>
                                    
                                    <div class="info-group mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-calendar"></i> Fecha de Renta
                                        </label>
                                        <p class="form-control-plaintext">
                                            {{ $rental->rental_date->format('d/m/Y H:i') }}
                                            <br>
                                            <small class="text-muted">{{ $rental->rental_date->diffForHumans() }}</small>
                                        </p>
                                    </div>
                                    
                                    @if($rental->return_date)
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">
                                                <i class="bi bi-calendar-check"></i> Fecha de Devolución
                                            </label>
                                            <p class="form-control-plaintext text-success">
                                                {{ $rental->return_date->format('d/m/Y H:i') }}
                                                <br>
                                                <small class="text-muted">{{ $rental->return_date->diffForHumans() }}</small>
                                            </p>
                                        </div>
                                    @else
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">
                                                <i class="bi bi-calendar-x"></i> Fecha Límite
                                            </label>
                                            <p class="form-control-plaintext {{ $rental->isOverdue() ? 'text-danger' : 'text-warning' }}">
                                                {{ $rental->rental_date->addDays(3)->format('d/m/Y') }}
                                                <br>
                                                <small>
                                                    @if($rental->isOverdue())
                                                        Atrasado por {{ $rental->rental_date->addDays(3)->diffInDays(now()) }} día(s)
                                                    @else
                                                        Faltan {{ now()->diffInDays($rental->rental_date->addDays(3)) }} día(s)
                                                    @endif
                                                </small>
                                            </p>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="info-group mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-clock"></i> Días Rentado
                                        </label>
                                        <p class="form-control-plaintext">
                                            <span class="badge {{ $rental->days_rented > 3 ? 'bg-warning' : 'bg-secondary' }} fs-6">
                                                {{ $rental->days_rented }} día{{ $rental->days_rented != 1 ? 's' : '' }}
                                            </span>
                                        </p>
                                    </div>
                                    
                                    <div class="info-group mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-toggle2-on"></i> Estado
                                        </label>
                                        <p class="form-control-plaintext">
                                            @if($rental->return_date)
                                                <span class="badge bg-success fs-6">Devuelto</span>
                                            @elseif($rental->isOverdue())
                                                <span class="badge bg-danger fs-6">Atrasado</span>
                                            @else
                                                <span class="badge bg-warning fs-6">Activo</span>
                                            @endif
                                        </p>
                                    </div>
                                    
                                    <div class="info-group mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-clock-history"></i> Última Actualización
                                        </label>
                                        <p class="form-control-plaintext">
                                            {{ $rental->last_update?->format('d/m/Y H:i') ?? 'No disponible' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Información del Cliente -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-person-circle"></i> Información del Cliente</h5>
                        </div>
                        <div class="card-body">
                            @if($rental->customer)
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">ID del Cliente</label>
                                            <p class="form-control-plaintext">{{ $rental->customer->customer_id }}</p>
                                        </div>
                                        
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">Nombre Completo</label>
                                            <p class="form-control-plaintext">
                                                <a href="{{ route('customers.show', $rental->customer) }}" class="text-decoration-none">
                                                    {{ $rental->customer->full_name }}
                                                </a>
                                            </p>
                                        </div>
                                        
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">Correo Electrónico</label>
                                            <p class="form-control-plaintext">
                                                <a href="mailto:{{ $rental->customer->email }}" class="text-decoration-none">
                                                    {{ $rental->customer->email }}
                                                </a>
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">Tienda del Cliente</label>
                                            <p class="form-control-plaintext">
                                                <span class="badge bg-info fs-6">Tienda #{{ $rental->customer->store_id }}</span>
                                            </p>
                                        </div>
                                        
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">Estado del Cliente</label>
                                            <p class="form-control-plaintext">
                                                <span class="badge {{ $rental->customer->active ? 'bg-success' : 'bg-danger' }} fs-6">
                                                    {{ $rental->customer->active ? 'Activo' : 'Inactivo' }}
                                                </span>
                                            </p>
                                        </div>
                                        
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">Cliente desde</label>
                                            <p class="form-control-plaintext">
                                                {{ $rental->customer->create_date?->format('d/m/Y') ?? 'No disponible' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="text-center text-muted">
                                    <i class="bi bi-person-slash fs-1"></i>
                                    <p>Información del cliente no disponible</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Información del Inventario -->
                    <div class="card mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="bi bi-camera-video"></i> Información del Inventario</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-group mb-3">
                                        <label class="form-label fw-bold">Inventario ID</label>
                                        <p class="form-control-plaintext">
                                            <span class="badge bg-info fs-6">INV-{{ $rental->inventory_id }}</span>
                                        </p>
                                    </div>
                                    
                                    @if($rental->inventory && $rental->inventory->film)
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">Título de la Película</label>
                                            <p class="form-control-plaintext">{{ $rental->inventory->film->title }}</p>
                                        </div>
                                        
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">Año</label>
                                            <p class="form-control-plaintext">{{ $rental->inventory->film->release_year }}</p>
                                        </div>
                                    @else
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">Estado</label>
                                            <p class="form-control-plaintext text-muted">Información de película no disponible</p>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="col-md-6">
                                    @if($rental->inventory)
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">Tienda del Inventario</label>
                                            <p class="form-control-plaintext">
                                                <span class="badge bg-secondary fs-6">Tienda #{{ $rental->inventory->store_id }}</span>
                                            </p>
                                        </div>
                                        
                                        @if($rental->inventory->film)
                                            <div class="info-group mb-3">
                                                <label class="form-label fw-bold">Duración</label>
                                                <p class="form-control-plaintext">{{ $rental->inventory->film->length }} minutos</p>
                                            </div>
                                            
                                            <div class="info-group mb-3">
                                                <label class="form-label fw-bold">Rating</label>
                                                <p class="form-control-plaintext">
                                                    <span class="badge bg-secondary">{{ $rental->inventory->film->rating }}</span>
                                                </p>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Información del Empleado -->
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="bi bi-person-workspace"></i> Empleado que Registró</h5>
                        </div>
                        <div class="card-body">
                            @if($rental->staff)
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">ID del Empleado</label>
                                            <p class="form-control-plaintext">{{ $rental->staff->staff_id }}</p>
                                        </div>
                                        
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">Nombre Completo</label>
                                            <p class="form-control-plaintext">{{ $rental->staff->full_name }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">Email</label>
                                            <p class="form-control-plaintext">{{ $rental->staff->email }}</p>
                                        </div>
                                        
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">Tienda</label>
                                            <p class="form-control-plaintext">
                                                <span class="badge bg-info fs-6">Tienda #{{ $rental->staff->store_id }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="text-center text-muted">
                                    <i class="bi bi-person-slash fs-1"></i>
                                    <p>Información del empleado no disponible</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Panel Lateral -->
                <div class="col-md-4">
                    @php
                        $payment = $rental->payment;
                    @endphp

                    <!-- Información de Pago -->
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0"><i class="bi bi-credit-card"></i> Información de Pago</h6>
                        </div>
                        <div class="card-body">
                            @if($payment)
                                <div class="mb-3">
                                    <strong>Pago ID:</strong>
                                    <p class="text-muted mb-1">#{{ $payment->payment_id }}</p>
                                </div>
                                
                                <div class="mb-3">
                                    <strong>Monto:</strong>
                                    <p class="text-success mb-1 fs-5">${{ number_format($payment->amount, 2) }}</p>
                                </div>
                                
                                <div class="mb-3">
                                    <strong>Fecha de Pago:</strong>
                                    <p class="text-muted mb-1">{{ $payment->payment_date->format('d/m/Y H:i') }}</p>
                                </div>
                                
                                <div class="mb-0">
                                    <strong>Estado:</strong>
                                    <span class="badge bg-success">Pagado</span>
                                </div>
                            @else
                                <div class="text-center text-muted">
                                    <i class="bi bi-credit-card-2-back fs-1"></i>
                                    <p class="mb-0">Sin pago registrado</p>
                                    @if(!$rental->return_date)
                                        <small>El pago se registra al momento de la devolución</small>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Acciones Rápidas -->
                    <div class="card mb-4">
                        <div class="card-header bg-secondary text-white">
                            <h6 class="mb-0"><i class="bi bi-lightning"></i> Acciones Rápidas</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('rentals.edit', $rental) }}" class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Editar Renta
                                </a>
                                
                                @if(!$rental->return_date)
                                    <form method="POST" action="{{ route('rentals.return', $rental) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                class="btn btn-outline-success w-100"
                                                onclick="return confirm('¿Marcar esta renta como devuelta?')">
                                            <i class="bi bi-check-circle"></i> Marcar Devuelto
                                        </button>
                                    </form>
                                @endif
                                
                                @if($rental->customer)
                                    <a href="{{ route('customers.show', $rental->customer) }}" class="btn btn-outline-info">
                                        <i class="bi bi-person"></i> Ver Cliente
                                    </a>
                                @endif
                                
                                <form method="POST" action="{{ route('rentals.destroy', $rental) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-outline-danger w-100"
                                            onclick="return confirm('¿Está seguro de eliminar esta renta?\n\nEsta acción no se puede deshacer.')">
                                        <i class="bi bi-trash"></i> Eliminar Renta
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Historial del Cliente -->
                    @if($rental->customer)
                        @php
                            $customerRentals = \App\Models\Sakila\Rental::where('customer_id', $rental->customer->customer_id)
                                ->where('rental_id', '!=', $rental->rental_id)
                                ->orderBy('rental_date', 'desc')
                                ->limit(5)
                                ->get();
                        @endphp
                        
                        @if($customerRentals->count() > 0)
                            <div class="card">
                                <div class="card-header bg-dark text-white">
                                    <h6 class="mb-0"><i class="bi bi-clock-history"></i> Otras Rentas del Cliente</h6>
                                </div>
                                <div class="card-body">
                                    @foreach($customerRentals as $otherRental)
                                        <div class="border-bottom pb-2 mb-2">
                                            <div class="d-flex justify-content-between">
                                                <small class="fw-bold">
                                                    <a href="{{ route('rentals.show', $otherRental) }}" class="text-decoration-none">
                                                        Renta #{{ $otherRental->rental_id }}
                                                    </a>
                                                </small>
                                                <small class="text-muted">{{ $otherRental->rental_date->format('d/m/Y') }}</small>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <small>INV-{{ $otherRental->inventory_id }}</small>
                                                @if($otherRental->return_date)
                                                    <span class="badge bg-success">Devuelto</span>
                                                @else
                                                    <span class="badge bg-warning">Pendiente</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                    
                                    @if($customerRentals->count() >= 5)
                                        <div class="text-center mt-3">
                                            <a href="{{ route('customers.show', $rental->customer) }}" class="btn btn-sm btn-outline-primary">
                                                Ver Todas las Rentas
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection