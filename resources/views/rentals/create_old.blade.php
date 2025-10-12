@extends('layouts.app')

@section('title', 'Nueva Renta')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3><i class="bi bi-plus-circle"></i> Nueva Renta</h3>
            <p class="text-muted mb-0">Registrar una nueva renta de película</p>
        </div>
        <div>
            <a href="{{ route('rentals.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver a Lista
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <h6 class="alert-heading mb-2">
                <i class="bi bi-exclamation-triangle"></i> Errores de Validación
            </h6>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('rentals.store') }}" id="rentalForm">
        @csrf

        <div class="row">
            <!-- Formulario Principal -->
            <div class="col-lg-8">
                <!-- Información de la Renta -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">
                            <i class="bi bi-film"></i> Información de la Renta
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="customer_id" class="form-label fw-bold">
                                        <i class="bi bi-person"></i> Cliente
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('customer_id') is-invalid @enderror" 
                                            id="customer_id" 
                                            name="customer_id" 
                                            required
                                            onchange="loadCustomerInfo()">
                                        <option value="">Seleccionar cliente...</option>
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->customer_id }}" 
                                                    data-email="{{ $customer->email }}"
                                                    data-store="{{ $customer->store_id }}"
                                                    {{ old('customer_id') == $customer->customer_id ? 'selected' : '' }}>
                                                {{ $customer->full_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('customer_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="inventory_id" class="form-label fw-bold">
                                        <i class="bi bi-camera-video"></i> Inventario ID
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="number" 
                                               class="form-control @error('inventory_id') is-invalid @enderror"
                                               id="inventory_id" 
                                               name="inventory_id" 
                                               value="{{ old('inventory_id') }}" 
                                               required
                                               min="1"
                                               placeholder="ID del inventario"
                                               onchange="loadInventoryInfo()">
                                        <button type="button" 
                                                class="btn btn-outline-secondary" 
                                                onclick="showInventoryModal()">
                                            <i class="bi bi-search"></i>
                                        </button>
                                    </div>
                                    @error('inventory_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Busque el ID del inventario disponible</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-calendar"></i> Fecha de Renta
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           value="{{ now()->format('d/m/Y H:i') }}" 
                                           readonly>
                                    <small class="text-muted">La fecha se asigna automáticamente</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="bi bi-person-workspace"></i> Empleado
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           value="{{ auth()->user()->staff ? auth()->user()->staff->full_name : auth()->user()->name }}" 
                                           readonly>
                                    <small class="text-muted">Empleado que registra la renta</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Términos y Condiciones -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0">
                            <i class="bi bi-info-circle"></i> Términos de Renta
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-primary">Período de Renta</h6>
                                <ul class="list-unstyled">
                                    <li><i class="bi bi-check-circle text-success"></i> Período estándar: 3 días</li>
                                    <li><i class="bi bi-clock text-warning"></i> Fecha límite: {{ now()->addDays(3)->format('d/m/Y') }}</li>
                                    <li><i class="bi bi-exclamation-triangle text-danger"></i> Recargo por retraso aplicable</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-primary">Condiciones</h6>
                                <ul class="list-unstyled">
                                    <li><i class="bi bi-shield-check text-success"></i> Película en buen estado</li>
                                    <li><i class="bi bi-person-check text-info"></i> Cliente activo</li>
                                    <li><i class="bi bi-credit-card text-secondary"></i> Pago al momento de devolución</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-check-circle"></i> Crear Renta
                                </button>
                                <button type="reset" class="btn btn-outline-secondary ms-2">
                                    <i class="bi bi-arrow-clockwise"></i> Limpiar
                                </button>
                            </div>
                            <div>
                                <a href="{{ route('rentals.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle"></i> Cancelar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel Lateral -->
            <div class="col-lg-4">
                <!-- Información del Cliente Seleccionado -->
                <div class="card mb-4 shadow-sm" id="customerInfo" style="display: none;">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0">
                            <i class="bi bi-person-check"></i> Cliente Seleccionado
                        </h6>
                    </div>
                    <div class="card-body" id="customerDetails">
                        <!-- Se llena con JavaScript -->
                    </div>
                </div>

                <!-- Información del Inventario Seleccionado -->
                <div class="card mb-4 shadow-sm" id="inventoryInfo" style="display: none;">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0">
                            <i class="bi bi-camera-video"></i> Película Seleccionada
                        </h6>
                    </div>
                    <div class="card-body" id="inventoryDetails">
                        <!-- Se llena con JavaScript -->
                    </div>
                </div>

                <!-- Guía de Ayuda -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h6 class="mb-0">
                            <i class="bi bi-question-circle"></i> Guía de Ayuda
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6 class="text-primary">Paso 1: Seleccionar Cliente</h6>
                            <small class="text-muted">Elija el cliente que realizará la renta. Solo se muestran clientes activos.</small>
                        </div>
                        
                        <div class="mb-3">
                            <h6 class="text-primary">Paso 2: Buscar Película</h6>
                            <small class="text-muted">Ingrese el ID del inventario o use el botón de búsqueda para encontrar películas disponibles.</small>
                        </div>
                        
                        <div class="mb-0">
                            <h6 class="text-primary">Paso 3: Confirmar</h6>
                            <small class="text-muted">Revise los datos y confirme la creación de la renta.</small>
                        </div>
                    </div>
                </div>

                <!-- Rentas Recientes -->
                @php
                    $recentRentals = \App\Models\Sakila\Rental::with(['customer'])
                        ->orderBy('rental_date', 'desc')
                        ->limit(5)
                        ->get();
                @endphp
                
                @if($recentRentals->count() > 0)
                    <div class="card shadow-sm">
                        <div class="card-header bg-secondary text-white">
                            <h6 class="mb-0">
                                <i class="bi bi-clock-history"></i> Rentas Recientes
                            </h6>
                        </div>
                        <div class="card-body">
                            @foreach($recentRentals as $rental)
                                <div class="border-bottom pb-2 mb-2">
                                    <div class="d-flex justify-content-between">
                                        <small class="fw-bold">Renta #{{ $rental->rental_id }}</small>
                                        <small class="text-muted">{{ $rental->rental_date->format('d/m') }}</small>
                                    </div>
                                    <div>
                                        <small>{{ $rental->customer->full_name ?? 'Cliente N/A' }}</small>
                                        <span class="badge {{ $rental->return_date ? 'bg-success' : 'bg-warning' }} ms-1">
                                            {{ $rental->return_date ? 'Devuelto' : 'Activo' }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </form>
</div>

<!-- Modal para Búsqueda de Inventario -->
<div class="modal fade" id="inventoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-search"></i> Buscar Película en Inventario
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <input type="text" 
                           class="form-control" 
                           id="searchInventory" 
                           placeholder="Buscar por título de película...">
                </div>
                <div id="inventoryResults">
                    <!-- Resultados de búsqueda -->
                    <div class="text-center text-muted">
                        <i class="bi bi-search fs-1"></i>
                        <p>Ingrese un término de búsqueda para encontrar películas disponibles</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function loadCustomerInfo() {
    const select = document.getElementById('customer_id');
    const selectedOption = select.options[select.selectedIndex];
    const customerInfo = document.getElementById('customerInfo');
    const customerDetails = document.getElementById('customerDetails');
    
    if (selectedOption.value) {
        const customerData = {
            id: selectedOption.value,
            name: selectedOption.text,
            email: selectedOption.dataset.email,
            store: selectedOption.dataset.store
        };
        
        customerDetails.innerHTML = `
            <div class="mb-2">
                <strong>Nombre:</strong>
                <p class="text-muted mb-1">${customerData.name}</p>
            </div>
            <div class="mb-2">
                <strong>Email:</strong>
                <p class="text-muted mb-1">${customerData.email}</p>
            </div>
            <div class="mb-2">
                <strong>ID Cliente:</strong>
                <p class="text-muted mb-1">${customerData.id}</p>
            </div>
            <div class="mb-0">
                <strong>Tienda:</strong>
                <span class="badge bg-info">Tienda #${customerData.store}</span>
            </div>
        `;
        
        customerInfo.style.display = 'block';
    } else {
        customerInfo.style.display = 'none';
    }
}

function loadInventoryInfo() {
    const inventoryId = document.getElementById('inventory_id').value;
    const inventoryInfo = document.getElementById('inventoryInfo');
    const inventoryDetails = document.getElementById('inventoryDetails');
    
    if (inventoryId) {
        // Aquí podrías hacer una llamada AJAX para obtener información real del inventario
        inventoryDetails.innerHTML = `
            <div class="mb-2">
                <strong>Inventario ID:</strong>
                <span class="badge bg-info">${inventoryId}</span>
            </div>
            <div class="mb-2">
                <strong>Estado:</strong>
                <span class="badge bg-success">Disponible</span>
            </div>
            <div class="mb-0">
                <small class="text-muted">Verificando disponibilidad...</small>
            </div>
        `;
        
        inventoryInfo.style.display = 'block';
    } else {
        inventoryInfo.style.display = 'none';
    }
}

function showInventoryModal() {
    const modal = new bootstrap.Modal(document.getElementById('inventoryModal'));
    modal.show();
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Cargar información si hay valores previos
    loadCustomerInfo();
    loadInventoryInfo();
});
</script>
@endsection