@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3><i class="bi bi-pencil"></i> Editar Cliente: {{ $customer->full_name }}</h3>
                    <p class="text-muted mb-0">Modifica la información del cliente</p>
                </div>
                <div>
                    <a href="{{ route('customers.show', $customer) }}" class="btn btn-info me-2">
                        <i class="bi bi-eye"></i> Ver Cliente
                    </a>
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver a Lista
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <!-- Información Actual -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="bi bi-info-circle"></i> Información Actual</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>ID:</strong> {{ $customer->customer_id }}<br>
                                    <strong>Email Actual:</strong> {{ $customer->email }}<br>
                                    <strong>Tienda Actual:</strong> Tienda #{{ $customer->store_id }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Estado:</strong> 
                                    <span class="badge {{ $customer->active ? 'bg-success' : 'bg-danger' }}">
                                        {{ $customer->active ? 'Activo' : 'Inactivo' }}
                                    </span><br>
                                    <strong>Fecha Registro:</strong> {{ $customer->create_date?->format('d/m/Y H:i') ?? 'N/A' }}<br>
                                    <strong>Última Actualización:</strong> {{ $customer->last_update?->format('d/m/Y H:i') ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('customers.update', $customer) }}">
                        @csrf
                        @method('PUT')
                        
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
                                                   value="{{ old('first_name', $customer->first_name) }}" 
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
                                                   value="{{ old('last_name', $customer->last_name) }}" 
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
                                                   value="{{ old('email', $customer->email) }}" 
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
                                                            {{ (old('address_id', $customer->address_id) == $address->address_id) ? 'selected' : '' }}>
                                                        #{{ $address->address_id }} - {{ $address->address }}
                                                        @if($address->address2), {{ $address->address2 }}@endif
                                                        , {{ $address->district }}
                                                        @if($address->city), {{ $address->city->city ?? 'N/A' }}@endif
                                                        @if($address->postal_code) ({{ $address->postal_code }})@endif
                                                        @if($address->address_id == $customer->address_id)
                                                            <strong>(ACTUAL)</strong>
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('address_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">
                                                Dirección actual del cliente.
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
                                                    id="store_id" name="store_id" required
                                                    data-original="{{ $customer->store_id }}">
                                                <option value="">Seleccionar tienda...</option>
                                                @foreach($stores as $store)
                                                    <option value="{{ $store->store_id }}" 
                                                            {{ (old('store_id', $customer->store_id) == $store->store_id) ? 'selected' : '' }}>
                                                        Tienda #{{ $store->store_id }}
                                                        @if($store->manager)
                                                            - Manager: {{ $store->manager->full_name }}
                                                        @endif
                                                        @if($store->store_id == $customer->store_id)
                                                            <strong>(ACTUAL)</strong>
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('store_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">
                                                Cambiar la tienda transferirá al cliente.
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
                                                       {{ old('active', $customer->active) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="active">
                                                    <i class="bi bi-check-circle"></i> Cliente activo
                                                </label>
                                            </div>
                                            <div class="form-text">
                                                Solo clientes activos pueden realizar nuevas rentas.
                                            </div>
                                        </div>

                                        <!-- Información adicional -->
                                        <div class="alert alert-warning">
                                            <i class="bi bi-exclamation-triangle"></i>
                                            <strong>Advertencia:</strong>
                                            <ul class="mb-0 mt-2">
                                                <li>Cambiar el email puede afectar el acceso del cliente</li>
                                                <li>Desactivar impedirá nuevas rentas</li>
                                                <li>Los cambios de tienda son irreversibles</li>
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
                                                    <i class="bi bi-check-lg"></i> Actualizar Cliente
                                                </button>
                                            </div>
                                            <div class="col-md-6">
                                                <a href="{{ route('customers.show', $customer) }}" class="btn btn-outline-secondary w-100">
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

                <!-- Panel de Estadísticas e Información -->
                <div class="col-md-4">
                    @php
                        use Illuminate\Support\Facades\DB;
                        $rentalsCount = DB::table('rental')->where('customer_id', $customer->customer_id)->count();
                        $paymentsCount = DB::table('payment')->where('customer_id', $customer->customer_id)->count();
                        $totalPayments = DB::table('payment')->where('customer_id', $customer->customer_id)->sum('amount');
                    @endphp

                    <!-- Estadísticas del Cliente -->
                    <div class="card mb-3">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0"><i class="bi bi-bar-chart"></i> Estadísticas del Cliente</h6>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="border-end">
                                        <h4 class="text-primary">{{ $rentalsCount }}</h4>
                                        <small>Rentas Totales</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h4 class="text-success">{{ $paymentsCount }}</h4>
                                    <small>Pagos Realizados</small>
                                </div>
                            </div>
                            @if($totalPayments > 0)
                                <hr>
                                <div class="text-center">
                                    <h5 class="text-info">${{ number_format($totalPayments, 2) }}</h5>
                                    <small>Total Pagado</small>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Panel de Ayuda -->
                    <div class="card">
                        <div class="card-header bg-warning text-dark">
                            <h6 class="mb-0"><i class="bi bi-question-circle"></i> Información Importante</h6>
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

                            <h6>Restricciones:</h6>
                            <ul class="list-unstyled text-muted small">
                                @if($rentalsCount > 0)
                                    <li><i class="bi bi-exclamation-triangle text-warning"></i> No se puede eliminar (tiene {{ $rentalsCount }} renta(s))</li>
                                @endif
                                <li><i class="bi bi-info-circle text-info"></i> Email debe ser único</li>
                                <li><i class="bi bi-info-circle text-info"></i> Solo clientes activos pueden rentar</li>
                            </ul>

                            @if($rentalsCount > 0)
                                <hr>
                                <div class="text-center">
                                    <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-list"></i> Ver Historial de Rentas
                                    </a>
                                </div>
                            @endif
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

        // Confirmación de cambios importantes
        const storeSelect = document.getElementById('store_id');
        const activeCheckbox = document.getElementById('active');
        
        storeSelect.addEventListener('change', function() {
            // Confirmación para cambio de tienda
            const originalStoreId = this.getAttribute('data-original');
            if (this.value != originalStoreId) {
                if (!confirm('¿Está seguro de cambiar la tienda del cliente? Esto puede afectar su historial.')) {
                    this.value = originalStoreId;
                }
            }
        });

        activeCheckbox.addEventListener('change', function() {
            // Confirmación para desactivar cliente
            if (!this.checked) {
                if (!confirm('¿Está seguro de desactivar este cliente? No podrá realizar nuevas rentas.')) {
                    this.checked = true;
                }
            }
        });
    });
</script>
@endsection
