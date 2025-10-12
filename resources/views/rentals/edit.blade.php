@extends('layouts.app')

@section('title', 'Editar Renta')

@php
    use Illuminate\Support\Facades\DB;
@endphp

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3><i class="bi bi-pencil-square"></i> Editar Renta #{{ $rental->rental_id }}</h3>
                    <p class="text-muted mb-0">Modificar información de la renta</p>
                </div>
                <div>
                    <a href="{{ route('rentals.show', $rental) }}" class="btn btn-info me-2">
                        <i class="bi bi-eye"></i> Ver Detalles
                    </a>
                    <a href="{{ route('rentals.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver a Lista
                    </a>
                </div>
            </div>

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <h6><i class="bi bi-exclamation-triangle"></i> Error de Validación</h6>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('rentals.update', $rental) }}">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <!-- Formulario Principal -->
                    <div class="col-md-8">
                        <!-- Información de Estado -->
                        <div class="card mb-4">
                            <div class="card-header {{ $rental->return_date ? 'bg-success' : ($rental->isOverdue() ? 'bg-danger' : 'bg-warning') }} text-white">
                                <h5 class="mb-0">
                                    <i class="bi {{ $rental->return_date ? 'bi-check-circle' : ($rental->isOverdue() ? 'bi-exclamation-triangle' : 'bi-clock') }}"></i> 
                                    Estado Actual: 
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
                                        <div class="alert alert-info">
                                            <strong>ID de Renta:</strong> {{ $rental->rental_id }}<br>
                                            <strong>Fecha Original:</strong> {{ $rental->rental_date->format('d/m/Y H:i') }}<br>
                                            <strong>Días Rentado:</strong> {{ $rental->days_rented }} día(s)
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        @if($rental->return_date)
                                            <div class="alert alert-success">
                                                <strong>Devuelto:</strong> {{ $rental->return_date->format('d/m/Y H:i') }}
                                            </div>
                                        @else
                                            <div class="alert alert-warning">
                                                <strong>Fecha Límite:</strong> {{ $rental->rental_date->addDays(3)->format('d/m/Y') }}
                                                <br>
                                                @if($rental->isOverdue())
                                                    <span class="text-danger">Atrasado por {{ $rental->rental_date->addDays(3)->diffInDays(now()) }} día(s)</span>
                                                @else
                                                    <span class="text-success">{{ now()->diffInDays($rental->rental_date->addDays(3)) }} día(s) restantes</span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Información Básica de Renta -->
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Información de Renta</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="rental_date" class="form-label">
                                                <i class="bi bi-calendar"></i> Fecha de Renta <span class="text-danger">*</span>
                                            </label>
                                            <input type="datetime-local" 
                                                   class="form-control @error('rental_date') is-invalid @enderror" 
                                                   id="rental_date" 
                                                   name="rental_date" 
                                                   value="{{ old('rental_date', $rental->rental_date->format('Y-m-d\TH:i')) }}" 
                                                   required>
                                            @error('rental_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">
                                                <i class="bi bi-info-circle"></i> La fecha original fue: {{ $rental->rental_date->format('d/m/Y H:i') }}
                                            </div>
                                        </div>

                                        @if(!$rental->return_date)
                                            <div class="mb-3">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input" id="mark_returned" name="mark_returned" value="1">
                                                    <label for="mark_returned" class="form-check-label">
                                                        <i class="bi bi-check-circle"></i> Marcar como devuelto ahora
                                                    </label>
                                                </div>
                                                <div class="form-text">
                                                    Si marca esta opción, la renta se marcará como devuelta con la fecha y hora actual
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-md-6">
                                        @if($rental->return_date)
                                            <div class="mb-3">
                                                <label for="return_date" class="form-label">
                                                    <i class="bi bi-calendar-check"></i> Fecha de Devolución
                                                </label>
                                                <input type="datetime-local" 
                                                       class="form-control @error('return_date') is-invalid @enderror" 
                                                       id="return_date" 
                                                       name="return_date" 
                                                       value="{{ old('return_date', $rental->return_date ? $rental->return_date->format('Y-m-d\TH:i') : '') }}">
                                                @error('return_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text">
                                                    Deje vacío para marcar como no devuelto
                                                </div>
                                            </div>
                                        @endif

                                        <div class="mb-3">
                                            <label for="staff_id" class="form-label">
                                                <i class="bi bi-person-workspace"></i> Empleado <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-select @error('staff_id') is-invalid @enderror" 
                                                    id="staff_id" 
                                                    name="staff_id" 
                                                    required>
                                                <option value="">Seleccionar empleado...</option>
                                                @foreach(\App\Models\Sakila\Staff::where('active', 1)->orderBy('first_name')->get() as $staff)
                                                    <option value="{{ $staff->staff_id }}" 
                                                            {{ (old('staff_id', $rental->staff_id) == $staff->staff_id) ? 'selected' : '' }}>
                                                        {{ $staff->full_name }} (ID: {{ $staff->staff_id }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('staff_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Información del Cliente -->
                        <div class="card mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="bi bi-person-circle"></i> Cliente</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="customer_id" class="form-label">
                                                <i class="bi bi-person"></i> Cliente <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-select @error('customer_id') is-invalid @enderror" 
                                                    id="customer_id" 
                                                    name="customer_id" 
                                                    required>
                                                <option value="">Seleccionar cliente...</option>
                                                @foreach(\App\Models\Sakila\Customer::where('active', 1)->orderBy('last_name')->get() as $customer)
                                                    <option value="{{ $customer->customer_id }}" 
                                                            {{ (old('customer_id', $rental->customer_id) == $customer->customer_id) ? 'selected' : '' }}
                                                            data-email="{{ $customer->email }}"
                                                            data-store="{{ $customer->store_id }}">
                                                        {{ $customer->full_name }} (ID: {{ $customer->customer_id }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('customer_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div id="customer-info" class="alert alert-light">
                                            @if($rental->customer)
                                                <strong>Email:</strong> {{ $rental->customer->email }}<br>
                                                <strong>Tienda:</strong> #{{ $rental->customer->store_id }}<br>
                                                <strong>Estado:</strong> 
                                                <span class="badge {{ $rental->customer->active ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $rental->customer->active ? 'Activo' : 'Inactivo' }}
                                                </span>
                                            @else
                                                Seleccione un cliente para ver su información
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Información del Inventario -->
                        <div class="card mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0"><i class="bi bi-camera-video"></i> Inventario</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="inventory_search" class="form-label">
                                                <i class="bi bi-search"></i> Buscar Inventario
                                            </label>
                                            <div class="input-group">
                                                <input type="text" 
                                                       class="form-control" 
                                                       id="inventory_search" 
                                                       placeholder="Buscar por título de película...">
                                                <button type="button" class="btn btn-outline-secondary" id="clear-search">
                                                    <i class="bi bi-x"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="inventory_id" class="form-label">
                                                <i class="bi bi-collection-play"></i> Inventario <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-select @error('inventory_id') is-invalid @enderror" 
                                                    id="inventory_id" 
                                                    name="inventory_id" 
                                                    required>
                                                <option value="">Seleccionar inventario...</option>
                                                @foreach(\App\Models\Sakila\Inventory::with('film')->get() as $inventory)
                                                    <option value="{{ $inventory->inventory_id }}" 
                                                            {{ (old('inventory_id', $rental->inventory_id) == $inventory->inventory_id) ? 'selected' : '' }}
                                                            data-film="{{ $inventory->film ? $inventory->film->title : 'Sin título' }}"
                                                            data-year="{{ $inventory->film ? $inventory->film->release_year : '' }}"
                                                            data-rating="{{ $inventory->film ? $inventory->film->rating : '' }}"
                                                            data-length="{{ $inventory->film ? $inventory->film->length : '' }}"
                                                            data-store="{{ $inventory->store_id }}">
                                                        INV-{{ $inventory->inventory_id }} - {{ $inventory->film ? $inventory->film->title : 'Sin título' }}
                                                        (Tienda #{{ $inventory->store_id }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('inventory_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div id="inventory-info" class="alert alert-light">
                                            @if($rental->inventory && $rental->inventory->film)
                                                <strong>Película:</strong> {{ $rental->inventory->film->title }}<br>
                                                <strong>Año:</strong> {{ $rental->inventory->film->release_year }}<br>
                                                <strong>Duración:</strong> {{ $rental->inventory->film->length }} min<br>
                                                <strong>Rating:</strong> {{ $rental->inventory->film->rating }}<br>
                                                <strong>Tienda:</strong> #{{ $rental->inventory->store_id }}
                                            @else
                                                Seleccione un inventario para ver la información de la película
                                            @endif
                                        </div>
                                        
                                        <div class="alert alert-warning">
                                            <i class="bi bi-exclamation-triangle"></i>
                                            <strong>Atención:</strong> Cambiar el inventario puede afectar la validación de la renta. 
                                            Asegúrese de que el nuevo inventario esté disponible.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="bi bi-save"></i> Actualizar Renta
                                        </button>
                                        <button type="reset" class="btn btn-outline-secondary btn-lg ms-2">
                                            <i class="bi bi-arrow-clockwise"></i> Restablecer
                                        </button>
                                    </div>
                                    <div>
                                        <a href="{{ route('rentals.show', $rental) }}" class="btn btn-outline-info btn-lg me-2">
                                            <i class="bi bi-eye"></i> Ver Detalles
                                        </a>
                                        <a href="{{ route('rentals.index') }}" class="btn btn-outline-secondary btn-lg">
                                            <i class="bi bi-x-circle"></i> Cancelar
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Panel Lateral -->
                    <div class="col-md-4">
                        <!-- Información de la Renta Original -->
                        <div class="card mb-4">
                            <div class="card-header bg-dark text-white">
                                <h6 class="mb-0"><i class="bi bi-info-circle"></i> Datos Originales</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <tr>
                                        <td><strong>ID:</strong></td>
                                        <td>{{ $rental->rental_id }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Cliente:</strong></td>
                                        <td>{{ $rental->customer ? $rental->customer->full_name : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Inventario:</strong></td>
                                        <td>INV-{{ $rental->inventory_id }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Empleado:</strong></td>
                                        <td>{{ $rental->staff ? $rental->staff->full_name : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Fecha Renta:</strong></td>
                                        <td>{{ $rental->rental_date->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    @if($rental->return_date)
                                        <tr>
                                            <td><strong>Fecha Retorno:</strong></td>
                                            <td>{{ $rental->return_date->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>

                        <!-- Ayuda -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="bi bi-question-circle"></i> Ayuda</h6>
                            </div>
                            <div class="card-body">
                                <h6>Campos Editables:</h6>
                                <ul class="list-unstyled small">
                                    <li><i class="bi bi-check text-success"></i> Fecha de renta</li>
                                    <li><i class="bi bi-check text-success"></i> Cliente</li>
                                    <li><i class="bi bi-check text-success"></i> Inventario</li>
                                    <li><i class="bi bi-check text-success"></i> Empleado</li>
                                    <li><i class="bi bi-check text-success"></i> Estado de devolución</li>
                                </ul>
                                
                                <hr>
                                
                                <h6>Restricciones:</h6>
                                <ul class="list-unstyled small">
                                    <li><i class="bi bi-exclamation-triangle text-warning"></i> El inventario debe estar disponible</li>
                                    <li><i class="bi bi-exclamation-triangle text-warning"></i> El cliente debe estar activo</li>
                                    <li><i class="bi bi-exclamation-triangle text-warning"></i> La fecha no puede ser futura</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Estadísticas del Cliente -->
                        @if($rental->customer)
                            @php
                                $customerStats = [
                                    'total_rentals' => \App\Models\Sakila\Rental::where('customer_id', $rental->customer->customer_id)->count(),
                                    'active_rentals' => \App\Models\Sakila\Rental::where('customer_id', $rental->customer->customer_id)->whereNull('return_date')->count(),
                                    'overdue_rentals' => \App\Models\Sakila\Rental::where('customer_id', $rental->customer->customer_id)
                                        ->whereNull('return_date')
                                        ->where('rental_date', '<', now()->subDays(3))
                                        ->count()
                                ];
                            @endphp
                            
                            <div class="card">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0"><i class="bi bi-graph-up"></i> Estadísticas del Cliente</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-12 mb-2">
                                            <div class="border rounded p-2">
                                                <h5 class="mb-1">{{ $customerStats['total_rentals'] }}</h5>
                                                <small class="text-muted">Total Rentas</small>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-2">
                                            <div class="border rounded p-2">
                                                <h6 class="mb-1 text-warning">{{ $customerStats['active_rentals'] }}</h6>
                                                <small class="text-muted">Activas</small>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-2">
                                            <div class="border rounded p-2">
                                                <h6 class="mb-1 text-danger">{{ $customerStats['overdue_rentals'] }}</h6>
                                                <small class="text-muted">Atrasadas</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Referencias a elementos
    const customerSelect = document.getElementById('customer_id');
    const inventorySelect = document.getElementById('inventory_id');
    const inventorySearch = document.getElementById('inventory_search');
    const clearSearchBtn = document.getElementById('clear-search');
    const customerInfo = document.getElementById('customer-info');
    const inventoryInfo = document.getElementById('inventory-info');

    // Función para actualizar info del cliente
    function updateCustomerInfo() {
        const selectedOption = customerSelect.options[customerSelect.selectedIndex];
        if (selectedOption.value) {
            const email = selectedOption.dataset.email;
            const store = selectedOption.dataset.store;
            customerInfo.innerHTML = `
                <strong>Email:</strong> ${email}<br>
                <strong>Tienda:</strong> #${store}<br>
                <strong>Estado:</strong> <span class="badge bg-success">Activo</span>
            `;
        } else {
            customerInfo.innerHTML = 'Seleccione un cliente para ver su información';
        }
    }

    // Función para actualizar info del inventario
    function updateInventoryInfo() {
        const selectedOption = inventorySelect.options[inventorySelect.selectedIndex];
        if (selectedOption.value) {
            const film = selectedOption.dataset.film;
            const year = selectedOption.dataset.year;
            const rating = selectedOption.dataset.rating;
            const length = selectedOption.dataset.length;
            const store = selectedOption.dataset.store;
            
            inventoryInfo.innerHTML = `
                <strong>Película:</strong> ${film}<br>
                <strong>Año:</strong> ${year}<br>
                <strong>Duración:</strong> ${length} min<br>
                <strong>Rating:</strong> ${rating}<br>
                <strong>Tienda:</strong> #${store}
            `;
        } else {
            inventoryInfo.innerHTML = 'Seleccione un inventario para ver la información de la película';
        }
    }

    // Función de búsqueda de inventario
    function filterInventory() {
        const searchTerm = inventorySearch.value.toLowerCase();
        const options = inventorySelect.options;
        
        for (let i = 1; i < options.length; i++) { // Empezar en 1 para omitir la opción vacía
            const option = options[i];
            const filmTitle = option.dataset.film ? option.dataset.film.toLowerCase() : '';
            const optionText = option.textContent.toLowerCase();
            
            if (filmTitle.includes(searchTerm) || optionText.includes(searchTerm)) {
                option.style.display = '';
            } else {
                option.style.display = 'none';
            }
        }
    }

    // Event listeners
    customerSelect.addEventListener('change', updateCustomerInfo);
    inventorySelect.addEventListener('change', updateInventoryInfo);
    inventorySearch.addEventListener('input', filterInventory);
    
    clearSearchBtn.addEventListener('click', function() {
        inventorySearch.value = '';
        filterInventory();
        inventorySearch.focus();
    });

    // Inicializar
    updateCustomerInfo();
    updateInventoryInfo();
});
</script>
@endsection
@endsection