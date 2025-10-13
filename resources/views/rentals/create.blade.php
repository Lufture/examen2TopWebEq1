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
                            <!-- Cliente -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="customer_id" class="form-label fw-bold">
                                        <i class="bi bi-person"></i> Cliente *
                                    </label>
                                    <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                                        <option value="">Seleccionar cliente...</option>
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->customer_id }}" 
                                                    {{ old('customer_id') == $customer->customer_id ? 'selected' : '' }}
                                                    data-email="{{ $customer->email }}"
                                                    data-store="{{ $customer->store->store_id ?? '' }}">
                                                {{ $customer->first_name }} {{ $customer->last_name }}
                                                @if($customer->email)
                                                    ({{ $customer->email }})
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('customer_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Empleado -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="staff_id" class="form-label fw-bold">
                                        <i class="bi bi-person-badge"></i> Empleado *
                                    </label>
                                    <select name="staff_id" id="staff_id" class="form-select @error('staff_id') is-invalid @enderror" required>
                                        <option value="">Seleccionar empleado...</option>
                                        @foreach($staff as $employee)
                                            <option value="{{ $employee->staff_id }}" 
                                                    {{ old('staff_id') == $employee->staff_id ? 'selected' : '' }}
                                                    data-store="{{ $employee->store_id }}">
                                                {{ $employee->first_name }} {{ $employee->last_name }}
                                                @if($employee->store)
                                                    - Tienda {{ $employee->store_id }}
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('staff_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Búsqueda de Películas -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-search"></i> Buscar Película
                            </label>
                            <div class="input-group">
                                <input type="text" id="filmSearch" class="form-control" placeholder="Buscar por título, categoría o actor...">
                                <button type="button" class="btn btn-outline-secondary" id="clearSearch">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Película Seleccionada -->
                        <div class="mb-3">
                            <label for="film_id" class="form-label fw-bold">
                                <i class="bi bi-film"></i> Película a Rentar *
                            </label>
                            <select name="film_id" id="film_id" class="form-select @error('film_id') is-invalid @enderror" required>
                                <option value="">Seleccionar película...</option>
                                @foreach($films as $film)
                                    <option value="{{ $film->film_id }}" 
                                            {{ old('film_id') == $film->film_id ? 'selected' : '' }}
                                            data-title="{{ $film->title }}"
                                            data-description="{{ $film->description ?? '' }}"
                                            data-rating="{{ $film->rating ?? '' }}"
                                            data-length="{{ $film->length ?? '' }}"
                                            data-available="{{ $film->inventories->count() }}"
                                            data-categories="{{ $film->categories->pluck('name')->implode(', ') }}"
                                            data-actors="{{ $film->actors->take(3)->pluck('first_name')->implode(', ') }}">
                                        {{ $film->title }} ({{ $film->inventories->count() }} disponibles)
                                        @if($film->rating)
                                            - {{ $film->rating }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('film_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Información de la Película Seleccionada -->
                        <div id="filmInfo" class="alert alert-info d-none">
                            <h6 class="mb-2"><i class="bi bi-info-circle"></i> Información de la Película</h6>
                            <div id="filmDetails"></div>
                        </div>
                    </div>
                </div>

                <!-- Botones -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Crear Renta
                    </button>
                    <a href="{{ route('rentals.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </a>
                </div>
            </div>

            <!-- Panel Lateral -->
            <div class="col-lg-4">
                <!-- Resumen -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0">
                            <i class="bi bi-info-circle"></i> Resumen
                        </h6>
                    </div>
                    <div class="card-body">
                        <div id="rentalSummary">
                            <p class="text-muted">Selecciona un cliente y una película para ver el resumen</p>
                        </div>
                    </div>
                </div>

                <!-- Validaciones -->
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0">
                            <i class="bi bi-shield-check"></i> Validaciones
                        </h6>
                    </div>
                    <div class="card-body">
                        <div id="validationChecks">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-circle text-muted me-2"></i>
                                <small>Cliente sin rentas pendientes</small>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-circle text-muted me-2"></i>
                                <small>Película disponible</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-circle text-muted me-2"></i>
                                <small>Empleado activo</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('styles')
<style>
    .film-option {
        transition: all 0.2s ease;
    }
    .film-option:hover {
        background-color: #f8f9fa;
    }
    .availability-badge {
        font-size: 0.75rem;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filmSearch = document.getElementById('filmSearch');
    const filmSelect = document.getElementById('film_id');
    const filmInfo = document.getElementById('filmInfo');
    const filmDetails = document.getElementById('filmDetails');
    const clearSearch = document.getElementById('clearSearch');
    const customerSelect = document.getElementById('customer_id');
    const staffSelect = document.getElementById('staff_id');
    const rentalSummary = document.getElementById('rentalSummary');

    // Filtro de búsqueda de películas
    filmSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const options = filmSelect.querySelectorAll('option');
        
        options.forEach(option => {
            if (option.value === '') return; // Skip placeholder
            
            const title = option.dataset.title?.toLowerCase() || '';
            const categories = option.dataset.categories?.toLowerCase() || '';
            const actors = option.dataset.actors?.toLowerCase() || '';
            
            const matches = title.includes(searchTerm) || 
                          categories.includes(searchTerm) || 
                          actors.includes(searchTerm);
            
            option.style.display = matches ? 'block' : 'none';
        });
    });

    // Limpiar búsqueda
    clearSearch.addEventListener('click', function() {
        filmSearch.value = '';
        const options = filmSelect.querySelectorAll('option');
        options.forEach(option => {
            option.style.display = 'block';
        });
    });

    // Mostrar información de película seleccionada
    filmSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        
        if (selectedOption.value) {
            const title = selectedOption.dataset.title;
            const description = selectedOption.dataset.description;
            const rating = selectedOption.dataset.rating;
            const length = selectedOption.dataset.length;
            const available = selectedOption.dataset.available;
            const categories = selectedOption.dataset.categories;
            
            let html = `
                <strong>${title}</strong><br>
                <small class="text-muted">${description}</small><br>
                <div class="mt-2">
                    <span class="badge bg-primary">${rating}</span>
                    <span class="badge bg-secondary">${length} min</span>
                    <span class="badge bg-success">${available} disponibles</span>
                </div>
            `;
            
            if (categories) {
                html += `<div class="mt-1"><small><strong>Categorías:</strong> ${categories}</small></div>`;
            }
            
            filmDetails.innerHTML = html;
            filmInfo.classList.remove('d-none');
        } else {
            filmInfo.classList.add('d-none');
        }
        
        updateSummary();
    });

    // Actualizar resumen cuando cambian las selecciones
    customerSelect.addEventListener('change', updateSummary);
    staffSelect.addEventListener('change', updateSummary);

    function updateSummary() {
        const customer = customerSelect.options[customerSelect.selectedIndex];
        const staff = staffSelect.options[staffSelect.selectedIndex];
        const film = filmSelect.options[filmSelect.selectedIndex];
        
        let html = '';
        
        if (customer.value) {
            html += `<div class="mb-2"><strong>Cliente:</strong><br>${customer.text}</div>`;
        }
        
        if (staff.value) {
            html += `<div class="mb-2"><strong>Empleado:</strong><br>${staff.text}</div>`;
        }
        
        if (film.value) {
            html += `<div class="mb-2"><strong>Película:</strong><br>${film.dataset.title}</div>`;
            html += `<div class="mb-2"><strong>Disponibles:</strong> ${film.dataset.available}</div>`;
        }
        
        if (html) {
            html += `<hr><div class="text-muted small">Fecha: ${new Date().toLocaleDateString()}</div>`;
        } else {
            html = '<p class="text-muted">Selecciona un cliente y una película para ver el resumen</p>';
        }
        
        rentalSummary.innerHTML = html;
    }
});
</script>
@endpush
@endsection