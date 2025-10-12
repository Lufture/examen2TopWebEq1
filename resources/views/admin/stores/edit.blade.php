@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="bi bi-pencil"></i> Editar Tienda #{{ $store->store_id }}</h4>
                    <div>
                        <a href="{{ route('stores.show', $store) }}" class="btn btn-info me-2">
                            <i class="bi bi-eye"></i> Ver
                        </a>
                        <a href="{{ route('stores.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('stores.update', $store) }}">
                        @csrf
                        @method('PUT')

                        <!-- Current Info Alert -->
                        <div class="alert alert-info">
                            <h6><i class="bi bi-info-circle"></i> Información Actual</h6>
                            <p class="mb-0">
                                <strong>Manager Actual:</strong> {{ $store->manager->full_name ?? 'Sin manager' }}<br>
                                <strong>Dirección Actual:</strong> 
                                @if($store->address)
                                    {{ $store->address->full_address }}
                                @else
                                    ID: {{ $store->address_id }} (Dirección no encontrada)
                                @endif
                            </p>
                        </div>

                        <!-- Manager Selection -->
                        <div class="mb-3">
                            <label for="manager_staff_id" class="form-label">
                                <i class="bi bi-person-gear"></i> Manager de la Tienda *
                            </label>
                            <select class="form-select @error('manager_staff_id') is-invalid @enderror" 
                                    id="manager_staff_id" name="manager_staff_id" required>
                                <option value="">Seleccionar manager...</option>
                                @foreach($availableManagers as $manager)
                                    <option value="{{ $manager->staff_id }}" 
                                            {{ (old('manager_staff_id', $store->manager_staff_id) == $manager->staff_id) ? 'selected' : '' }}>
                                        {{ $manager->full_name }} 
                                        ({{ $manager->email }}) - Tienda: {{ $manager->store->store_id ?? 'N/A' }}
                                        @if($manager->staff_id == $store->manager_staff_id)
                                            <strong>[ACTUAL]</strong>
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('manager_staff_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Empleados disponibles para ser manager de esta tienda.
                            </div>
                        </div>

                        <!-- Address Selection -->
                        <div class="mb-3">
                            <label for="address_id" class="form-label">
                                <i class="bi bi-geo-alt"></i> Dirección de la Tienda *
                            </label>
                            <select class="form-select @error('address_id') is-invalid @enderror" 
                                    id="address_id" name="address_id" required>
                                <option value="">Seleccionar dirección...</option>
                                @foreach($addresses as $address)
                                    <option value="{{ $address->address_id }}" 
                                            {{ (old('address_id', $store->address_id) == $address->address_id) ? 'selected' : '' }}>
                                        #{{ $address->address_id }} - {{ $address->address }}
                                        @if($address->address2), {{ $address->address2 }}@endif
                                        , {{ $address->district }}
                                        @if($address->city), {{ $address->city->city ?? 'N/A' }}@endif
                                        @if($address->postal_code) ({{ $address->postal_code }})@endif
                                        @if($address->phone) - Tel: {{ $address->phone }}@endif
                                    </option>
                                @endforeach
                            </select>
                            @error('address_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Selecciona la dirección donde estará ubicada la tienda.
                            </div>
                        </div>

                        <!-- Store Statistics -->
                        <div class="mb-3">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="bi bi-graph-up"></i> Estadísticas de la Tienda
                                    </h6>
                                    <div class="row text-center">
                                        <div class="col-md-3">
                                            <div class="border-end">
                                                <h5 class="text-primary">{{ $store->staff->count() }}</h5>
                                                <small class="text-muted">Empleados</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border-end">
                                                <h5 class="text-success">{{ $store->customers->count() }}</h5>
                                                <small class="text-muted">Clientes</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border-end">
                                                <h5 class="text-info">{{ $store->staff->where('active', true)->count() }}</h5>
                                                <small class="text-muted">Empleados Activos</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <h5 class="text-warning">{{ $store->customers->where('active', true)->count() }}</h5>
                                            <small class="text-muted">Clientes Activos</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-circle"></i> Actualizar Tienda
                                </button>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('stores.show', $store) }}" class="btn btn-outline-secondary w-100">
                                    <i class="bi bi-x-circle"></i> Cancelar
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Address validation
    document.getElementById('address_id').addEventListener('blur', function() {
        const addressId = this.value;
        if (addressId && addressId < 1) {
            this.classList.add('is-invalid');
        } else {
            this.classList.remove('is-invalid');
        }
    });

    // Manager selection feedback
    document.getElementById('manager_staff_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            console.log('Nuevo manager seleccionado:', selectedOption.text);
        }
    });
</script>
@endsection