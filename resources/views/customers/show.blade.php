@extends('layouts.app')

@section('title', 'Detalles del Cliente')

@php
    use Illuminate\Support\Facades\DB;
@endphp

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3><i class="bi bi-person-badge"></i> {{ $customer->full_name }}</h3>
                    <p class="text-muted mb-0">Información detallada del cliente</p>
                </div>
                <div>
                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-primary me-2">
                        <i class="bi bi-pencil"></i> Editar Cliente
                    </a>
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver a Lista
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- Información Principal -->
                <div class="col-md-8">
                    <!-- Datos Personales -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-person-circle"></i> Información Personal</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-group mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-hash"></i> ID del Cliente
                                        </label>
                                        <p class="form-control-plaintext">{{ $customer->customer_id }}</p>
                                    </div>
                                    
                                    <div class="info-group mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-person"></i> Nombre Completo
                                        </label>
                                        <p class="form-control-plaintext">{{ $customer->full_name }}</p>
                                    </div>
                                    
                                    <div class="info-group mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-envelope"></i> Correo Electrónico
                                        </label>
                                        <p class="form-control-plaintext">
                                            <a href="mailto:{{ $customer->email }}" class="text-decoration-none">
                                                {{ $customer->email }}
                                            </a>
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="info-group mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-calendar"></i> Fecha de Registro
                                        </label>
                                        <p class="form-control-plaintext">
                                            {{ $customer->create_date?->format('d/m/Y H:i') ?? 'No disponible' }}
                                        </p>
                                    </div>
                                    
                                    <div class="info-group mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-clock"></i> Última Actualización
                                        </label>
                                        <p class="form-control-plaintext">
                                            {{ $customer->last_update?->format('d/m/Y H:i') ?? 'No disponible' }}
                                        </p>
                                    </div>
                                    
                                    <div class="info-group mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-toggle2-on"></i> Estado
                                        </label>
                                        <p class="form-control-plaintext">
                                            <span class="badge {{ $customer->active ? 'bg-success' : 'bg-danger' }} fs-6">
                                                {{ $customer->active ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Información de Dirección -->
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="bi bi-geo-alt"></i> Información de Dirección</h5>
                        </div>
                        <div class="card-body">
                            @if($customer->address)
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">Dirección Principal</label>
                                            <p class="form-control-plaintext">{{ $customer->address->address }}</p>
                                        </div>
                                        
                                        @if($customer->address->address2)
                                            <div class="info-group mb-3">
                                                <label class="form-label fw-bold">Dirección Secundaria</label>
                                                <p class="form-control-plaintext">{{ $customer->address->address2 }}</p>
                                            </div>
                                        @endif
                                        
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">Distrito</label>
                                            <p class="form-control-plaintext">{{ $customer->address->district }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        @if($customer->address->city)
                                            <div class="info-group mb-3">
                                                <label class="form-label fw-bold">Ciudad</label>
                                                <p class="form-control-plaintext">{{ $customer->address->city->city }}</p>
                                            </div>
                                        @endif
                                        
                                        @if($customer->address->postal_code)
                                            <div class="info-group mb-3">
                                                <label class="form-label fw-bold">Código Postal</label>
                                                <p class="form-control-plaintext">{{ $customer->address->postal_code }}</p>
                                            </div>
                                        @endif
                                        
                                        @if($customer->address->phone)
                                            <div class="info-group mb-3">
                                                <label class="form-label fw-bold">Teléfono</label>
                                                <p class="form-control-plaintext">
                                                    <a href="tel:{{ $customer->address->phone }}" class="text-decoration-none">
                                                        {{ $customer->address->phone }}
                                                    </a>
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div class="text-center text-muted">
                                    <i class="bi bi-geo-alt-slash fs-1"></i>
                                    <p>No hay información de dirección disponible</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Información de Tienda -->
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="bi bi-shop"></i> Información de Tienda</h5>
                        </div>
                        <div class="card-body">
                            @if($customer->store)
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">Tienda Asignada</label>
                                            <p class="form-control-plaintext">
                                                <span class="badge bg-info fs-6">Tienda #{{ $customer->store->store_id }}</span>
                                            </p>
                                        </div>
                                        
                                        @if($customer->store->manager)
                                            <div class="info-group mb-3">
                                                <label class="form-label fw-bold">Manager de Tienda</label>
                                                <p class="form-control-plaintext">{{ $customer->store->manager->full_name }}</p>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="col-md-6">
                                        @if($customer->store->address)
                                            <div class="info-group mb-3">
                                                <label class="form-label fw-bold">Dirección de Tienda</label>
                                                <p class="form-control-plaintext">
                                                    {{ $customer->store->address->address }}, {{ $customer->store->address->district }}
                                                </p>
                                            </div>
                                        @endif
                                        
                                        <div class="info-group mb-3">
                                            <label class="form-label fw-bold">Última Actualización</label>
                                            <p class="form-control-plaintext">
                                                {{ $customer->store->last_update?->format('d/m/Y H:i') ?? 'No disponible' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="text-center text-muted">
                                    <i class="bi bi-shop-window fs-1"></i>
                                    <p>No hay información de tienda disponible</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Panel Lateral -->
                <div class="col-md-4">
                    @php
                        $rentals = DB::table('rental')->where('customer_id', $customer->customer_id)->get();
                        $payments = DB::table('payment')->where('customer_id', $customer->customer_id)->get();
                        $totalAmount = $payments->sum('amount');
                        $activeRentals = $rentals->whereNull('return_date')->count();
                    @endphp

                    <!-- Estadísticas Rápidas -->
                    <div class="card mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h6 class="mb-0"><i class="bi bi-bar-chart"></i> Estadísticas del Cliente</h6>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="border-end">
                                        <h3 class="text-primary">{{ $rentals->count() }}</h3>
                                        <small>Rentas Totales</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h3 class="text-warning">{{ $activeRentals }}</h3>
                                    <small>Rentas Activas</small>
                                </div>
                            </div>
                            <hr>
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="border-end">
                                        <h4 class="text-success">{{ $payments->count() }}</h4>
                                        <small>Pagos Realizados</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h4 class="text-info">${{ number_format($totalAmount, 2) }}</h4>
                                    <small>Total Pagado</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Acciones Rápidas -->
                    <div class="card mb-4">
                        <div class="card-header bg-secondary text-white">
                            <h6 class="mb-0"><i class="bi bi-lightning"></i> Acciones Rápidas</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Editar Información
                                </a>
                                
                                <form method="POST" action="{{ route('customers.toggle-status', $customer) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="btn {{ $customer->active ? 'btn-outline-warning' : 'btn-outline-success' }} w-100"
                                            onclick="return confirm('¿Está seguro de cambiar el estado del cliente?')">
                                        <i class="bi {{ $customer->active ? 'bi-pause' : 'bi-play' }}"></i>
                                        {{ $customer->active ? 'Desactivar Cliente' : 'Activar Cliente' }}
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('customers.destroy', $customer) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-outline-danger w-100"
                                            onclick="return confirm('¿Está seguro de eliminar al cliente {{ $customer->full_name }}?\n\nSe verificarán las dependencias antes de proceder.')">
                                        <i class="bi bi-trash"></i> Eliminar Cliente
                                    </button>
                                </form>
                                
                                <a href="mailto:{{ $customer->email }}" class="btn btn-outline-info">
                                    <i class="bi bi-envelope"></i> Enviar Email
                                </a>
                                
                                @if($customer->address->phone)
                                    <a href="tel:{{ $customer->address->phone }}" class="btn btn-outline-dark">
                                        <i class="bi bi-telephone"></i> Llamar
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Historial Reciente -->
                    @if($rentals->count() > 0)
                        <div class="card">
                            <div class="card-header bg-dark text-white">
                                <h6 class="mb-0"><i class="bi bi-clock-history"></i> Rentas Recientes</h6>
                            </div>
                            <div class="card-body">
                                @foreach($rentals->sortByDesc('rental_date')->take(5) as $rental)
                                    <div class="border-bottom pb-2 mb-2">
                                        <div class="d-flex justify-content-between">
                                            <small class="fw-bold">Renta #{{ $rental->rental_id }}</small>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($rental->rental_date)->format('d/m/Y') }}</small>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <small>Inventario ID: {{ $rental->inventory_id }}</small>
                                            @if($rental->return_date)
                                                <span class="badge bg-success">Devuelto</span>
                                            @else
                                                <span class="badge bg-warning">Pendiente</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                                
                                @if($rentals->count() > 5)
                                    <div class="text-center mt-3">
                                        <small class="text-muted">Y {{ $rentals->count() - 5 }} rentas más...</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection