@extends('layouts.app')

@section('title', 'Crear Cliente')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3><i class="bi bi-person-plus"></i> Crear Nuevo Cliente</h3>
                    <p class="text-muted mb-0">Complete la información del nuevo cliente</p>
                </div>
                <div>
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver a Lista
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <form method="POST" action="{{ route('customers.store') }}">
                        @csrf
                        
                        <div class="row">
                            <!-- Información Personal -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0"><i class="bi bi-person"></i> Información Personal</h6>
                                    </div>
                                    <div class="card-body">
                                        <!-- Nombre -->
                                        <div class="mb-3">
                                            <label for="first_name" class="form-label">
                                                <i class="bi bi-person-badge"></i> Nombre *
                                            </label>
                                            <input type="text" 
                                                   class="form-control @error('first_name') is-invalid @enderror" 
                                                   id="first_name" 
                                                   name="first_name" 
                                                   value="{{ old('first_name') }}" 
                                                   required
                                                   maxlength="45"
                                                   placeholder="Ej: Juan">
                                            @error('first_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Apellido -->
                                        <div class="mb-3">
                                            <label for="last_name" class="form-label">
                                                <i class="bi bi-person-badge"></i> Apellido *
                                            </label>
                                            <input type="text" 
                                                   class="form-control @error('last_name') is-invalid @enderror" 
                                                   id="last_name" 
                                                   name="last_name" 
                                                   value="{{ old('last_name') }}" 
                                                   required
                                                   maxlength="45"
                                                   placeholder="Ej: Pérez">
                                            @error('last_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Email -->
                                        <div class="mb-3">
                                            <label for="email" class="form-label">
                                                <i class="bi bi-envelope"></i> Correo Electrónico *
                                            </label>
                                            <input type="email" 
                                                   class="form-control @error('email') is-invalid @enderror" 
                                                   id="email" 
                                                   name="email" 
                                                   value="{{ old('email') }}" 
                                                   required
                                                   placeholder="Ej: juan.perez@email.com">
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Dirección -->
                                        <div class="mb-3">
                                            <label for="address_id" class="form-label">
                                                <i class="bi bi-geo-alt"></i> Dirección *
                                            </label>
                                            <select class="form-select @error('address_id') is-invalid @enderror" 
                                                    id="address_id" name="address_id" required>
                                                <option value="">Seleccionar dirección...</option>
                                                @foreach(\App\Models\Address::with('city')->orderBy('address')->get() as $address)
                                                    <option value="{{ $address->address_id }}" 
                                                            {{ old('address_id') == $address->address_id ? 'selected' : '' }}>
                                                        #{{ $address->address_id }} - {{ $address->address }}
                                                        @if($address->address2), {{ $address->address2 }}@endif
                                                        , {{ $address->district }}
                                                        @if($address->city), {{ $address->city->city ?? 'N/A' }}@endif
                                                        @if($address->postal_code) ({{ $address->postal_code }})@endif
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('address_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">
                                                Selecciona la dirección del cliente de la lista disponible.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Información de Negocio -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0"><i class="bi bi-shop"></i> Información de Negocio</h6>
                                    </div>
                                    <div class="card-body">
                                        <!-- Tienda -->
                                        <div class="mb-3">
                                            <label for="store_id" class="form-label">
                                                <i class="bi bi-shop"></i> Tienda Asignada *
                                            </label>
                                            <select class="form-select @error('store_id') is-invalid @enderror" 
                                                    id="store_id" name="store_id" required>
                                                <option value="">Seleccionar tienda...</option>
                                                @foreach($stores as $store)
                                                    <option value="{{ $store->store_id }}" 
                                                            {{ old('store_id') == $store->store_id ? 'selected' : '' }}>
                                                        Tienda #{{ $store->store_id }}
                                                        @if($store->manager)
                                                            - Manager: {{ $store->manager->full_name }}
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('store_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">
                                                Tienda donde el cliente será registrado.
                                            </div>
                                        </div>

                                        <!-- Estado Activo -->
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       id="active" 
                                                       name="active" 
                                                       value="1"
                                                       {{ old('active', true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="active">
                                                    <i class="bi bi-check-circle"></i> Cliente activo
                                                </label>
                                            </div>
                                            <div class="form-text">
                                                Los clientes activos pueden realizar rentas en el sistema.
                                            </div>
                                        </div>

                                        <!-- Información adicional -->
                                        <div class="alert alert-info">
                                            <i class="bi bi-info-circle"></i>
                                            <strong>Información:</strong>
                                            <ul class="mb-0 mt-2">
                                                <li>El cliente será registrado con la fecha actual</li>
                                                <li>Se puede activar/desactivar después de la creación</li>
                                                <li>El email debe ser único en el sistema</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <button type="submit" class="btn btn-primary w-100">
                                                    <i class="bi bi-check-lg"></i> Crear Cliente
                                                </button>
                                            </div>
                                            <div class="col-md-6">
                                                <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary w-100">
                                                    <i class="bi bi-x-lg"></i> Cancelar
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Panel de Ayuda -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0"><i class="bi bi-question-circle"></i> Ayuda</h6>
                        </div>
                        <div class="card-body">
                            <h6>Campos Requeridos:</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check text-success"></i> Nombre y apellido</li>
                                <li><i class="bi bi-check text-success"></i> Correo electrónico único</li>
                                <li><i class="bi bi-check text-success"></i> Dirección válida</li>
                                <li><i class="bi bi-check text-success"></i> Tienda asignada</li>
                            </ul>

                            <hr>

                            <h6>Información de Direcciones:</h6>
                            <p class="text-muted small">
                                Las direcciones mostradas son las disponibles en el sistema. 
                                Si necesita una nueva dirección, contacte al administrador.
                            </p>

                            <hr>

                            <h6>Gestión de Clientes:</h6>
                            <p class="text-muted small">
                                Una vez creado, podrá editar la información del cliente, 
                                cambiar su estado activo/inactivo y ver su historial de rentas.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Validación del formulario en tiempo real
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        const requiredFields = form.querySelectorAll('input[required], select[required]');
        
        requiredFields.forEach(field => {
            field.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
        });

        // Validación de email
        const emailField = document.getElementById('email');
        emailField.addEventListener('blur', function() {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (this.value && !emailPattern.test(this.value)) {
                this.classList.add('is-invalid');
            }
        });
    });
</script>
@endsection
