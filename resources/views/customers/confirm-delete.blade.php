@extends('layouts.app')

@section('title', 'Confirmar Eliminación de Cliente')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header de Advertencia -->
            <div class="alert alert-danger border-0 shadow-sm mb-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill fs-1 me-3"></i>
                    <div>
                        <h4 class="alert-heading mb-1">¡Confirmación Requerida!</h4>
                        <p class="mb-0">
                            Está a punto de eliminar al cliente <strong>{{ $customer->full_name }}</strong> 
                            y todo su historial. Esta acción es <strong>irreversible</strong>.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Información del Cliente -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-person-badge"></i> 
                        Información del Cliente a Eliminar
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>ID:</strong> {{ $customer->customer_id }}</p>
                            <p><strong>Nombre:</strong> {{ $customer->full_name }}</p>
                            <p><strong>Email:</strong> {{ $customer->email }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Estado:</strong> 
                                <span class="badge {{ $customer->active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $customer->active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </p>
                            <p><strong>Fecha de Registro:</strong> {{ $customer->create_date?->format('d/m/Y') ?? 'N/A' }}</p>
                            <p><strong>Tienda:</strong> Tienda #{{ $customer->store_id ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dependencias y Datos que se Eliminarán -->
            <div class="row">
                <!-- Rentas Activas (Bloquean Eliminación) -->
                @if($activeRentals->count() > 0)
                    <div class="col-12 mb-4">
                        <div class="card border-danger shadow-sm">
                            <div class="card-header bg-danger text-white">
                                <h6 class="mb-0">
                                    <i class="bi bi-x-circle"></i> 
                                    Rentas Activas (BLOQUEAN ELIMINACIÓN)
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-danger">
                                    <strong>¡No se puede eliminar!</strong> El cliente tiene <strong>{{ $activeRentals->count() }} renta(s) activa(s)</strong> sin devolver.
                                    Debe procesar las devoluciones antes de eliminar el cliente.
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID Renta</th>
                                                <th>Fecha Renta</th>
                                                <th>Inventario ID</th>
                                                <th>Fecha Límite</th>
                                                <th>Días Atraso</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($activeRentals as $rental)
                                                @php
                                                    $dueDate = \Carbon\Carbon::parse($rental->rental_date)->addDays(7); // Asumiendo 7 días de préstamo
                                                    $daysOverdue = now()->diffInDays($dueDate, false);
                                                @endphp
                                                <tr class="{{ $daysOverdue < 0 ? 'table-warning' : '' }}">
                                                    <td>{{ $rental->rental_id }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($rental->rental_date)->format('d/m/Y') }}</td>
                                                    <td>{{ $rental->inventory_id }}</td>
                                                    <td>{{ $dueDate->format('d/m/Y') }}</td>
                                                    <td>
                                                        @if($daysOverdue < 0)
                                                            <span class="badge bg-warning">{{ abs($daysOverdue) }} días</span>
                                                        @else
                                                            <span class="badge bg-success">A tiempo</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Rentas Devueltas -->
                <div class="col-md-6 mb-4">
                    <div class="card border-warning shadow-sm">
                        <div class="card-header bg-warning text-dark">
                            <h6 class="mb-0">
                                <i class="bi bi-clock-history"></i> 
                                Historial de Rentas ({{ $returnedRentals->count() }})
                            </h6>
                        </div>
                        <div class="card-body">
                            @if($returnedRentals->count() > 0)
                                <div class="alert alert-warning">
                                    Se eliminarán <strong>{{ $returnedRentals->count() }} renta(s) devuelta(s)</strong> del historial.
                                </div>
                                
                                <div class="max-height-200 overflow-auto">
                                    @foreach($returnedRentals->take(10) as $rental)
                                        <div class="border-bottom py-2">
                                            <small>
                                                <strong>Renta #{{ $rental->rental_id }}</strong><br>
                                                Rentado: {{ \Carbon\Carbon::parse($rental->rental_date)->format('d/m/Y') }}<br>
                                                Devuelto: {{ \Carbon\Carbon::parse($rental->return_date)->format('d/m/Y') }}
                                            </small>
                                        </div>
                                    @endforeach
                                    
                                    @if($returnedRentals->count() > 10)
                                        <div class="text-center mt-2">
                                            <small class="text-muted">Y {{ $returnedRentals->count() - 10 }} rentas más...</small>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <p class="text-muted mb-0">No hay rentas devueltas en el historial.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Historial de Pagos -->
                <div class="col-md-6 mb-4">
                    <div class="card border-info shadow-sm">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0">
                                <i class="bi bi-cash-stack"></i> 
                                Historial de Pagos ({{ $payments->count() }})
                            </h6>
                        </div>
                        <div class="card-body">
                            @if($payments->count() > 0)
                                <div class="alert alert-info">
                                    Se eliminarán <strong>{{ $payments->count() }} pago(s)</strong> 
                                    por un total de <strong>${{ number_format($totalAmount, 2) }}</strong>.
                                </div>
                                
                                <div class="max-height-200 overflow-auto">
                                    @foreach($payments->take(10) as $payment)
                                        <div class="border-bottom py-2">
                                            <small>
                                                <strong>Pago #{{ $payment->payment_id }}</strong><br>
                                                Fecha: {{ \Carbon\Carbon::parse($payment->payment_date)->format('d/m/Y') }}<br>
                                                Monto: ${{ number_format($payment->amount, 2) }}
                                            </small>
                                        </div>
                                    @endforeach
                                    
                                    @if($payments->count() > 10)
                                        <div class="text-center mt-2">
                                            <small class="text-muted">Y {{ $payments->count() - 10 }} pagos más...</small>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <p class="text-muted mb-0">No hay pagos registrados.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resumen de Eliminación -->
            <div class="card border-danger shadow mb-4">
                <div class="card-header bg-light border-danger">
                    <h6 class="mb-0 text-danger">
                        <i class="bi bi-trash"></i> 
                        Resumen de Eliminación
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <h4 class="text-primary">1</h4>
                            <small>Cliente</small>
                        </div>
                        <div class="col-md-3">
                            <h4 class="text-warning">{{ $returnedRentals->count() }}</h4>
                            <small>Rentas Devueltas</small>
                        </div>
                        <div class="col-md-3">
                            <h4 class="text-info">{{ $payments->count() }}</h4>
                            <small>Pagos</small>
                        </div>
                        <div class="col-md-3">
                            <h4 class="text-success">${{ number_format($totalAmount, 2) }}</h4>
                            <small>Total en Pagos</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Acciones -->
            <div class="card shadow">
                <div class="card-body">
                    @if($activeRentals->count() > 0)
                        <!-- Cliente con rentas activas - No se puede eliminar -->
                        <div class="text-center">
                            <h5 class="text-danger mb-3">
                                <i class="bi bi-exclamation-triangle"></i>
                                No se puede proceder con la eliminación
                            </h5>
                            <p class="text-muted mb-4">
                                El cliente tiene rentas activas que deben ser devueltas primero.
                            </p>
                            
                            <div class="d-flex gap-3 justify-content-center">
                                <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Volver a Lista
                                </a>
                                <a href="{{ route('customers.show', $customer) }}" class="btn btn-primary">
                                    <i class="bi bi-eye"></i> Ver Cliente
                                </a>
                                <a href="#" class="btn btn-warning">
                                    <i class="bi bi-clock"></i> Gestionar Rentas
                                </a>
                            </div>
                        </div>
                    @else
                        <!-- Cliente sin rentas activas - Se puede eliminar -->
                        <div class="text-center">
                            <h5 class="text-warning mb-3">
                                <i class="bi bi-question-circle"></i>
                                ¿Está completamente seguro?
                            </h5>
                            <p class="text-muted mb-4">
                                Esta acción eliminará permanentemente al cliente y todo su historial.
                                <strong>No se puede deshacer.</strong>
                            </p>
                            
                            <div class="d-flex gap-3 justify-content-center">
                                <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-x"></i> Cancelar
                                </a>
                                <a href="{{ route('customers.show', $customer) }}" class="btn btn-primary">
                                    <i class="bi bi-eye"></i> Ver Cliente
                                </a>
                                
                                <form method="POST" action="{{ route('customers.force-destroy', $customer) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-danger"
                                            onclick="return confirm('⚠️ ÚLTIMA CONFIRMACIÓN ⚠️\n\n¿Está ABSOLUTAMENTE SEGURO de eliminar al cliente {{ $customer->full_name }} y todo su historial?\n\nEsta acción es IRREVERSIBLE.')">
                                        <i class="bi bi-trash"></i> 
                                        Eliminar Definitivamente
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.max-height-200 {
    max-height: 200px;
}
</style>
@endsection