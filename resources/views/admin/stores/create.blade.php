@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="bi bi-shop"></i> Nueva Tienda</h4>
                    <a href="{{ route('stores.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('stores.store') }}">
                        @csrf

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
                                            {{ old('manager_staff_id') == $manager->staff_id ? 'selected' : '' }}>
                                        {{ $manager->full_name }} 
                                        ({{ $manager->email }}) - Tienda: {{ $manager->store->store_id ?? 'N/A' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('manager_staff_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Solo empleados que no sean managers de otra tienda.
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
                                            {{ old('address_id') == $address->address_id ? 'selected' : '' }}>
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

                        <!-- Address Preview (opcional, si queremos mostrar la dirección) -->
                        <div class="mb-3">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="bi bi-info-circle"></i> Información Adicional
                                    </h6>
                                    <p class="card-text small mb-0">
                                        • El manager seleccionado será responsable de esta tienda<br>
                                        • La dirección debe existir en la base de datos<br>
                                        • Una vez creada, la tienda podrá tener empleados y clientes asignados
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-circle"></i> Crear Tienda
                                </button>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('stores.index') }}" class="btn btn-outline-secondary w-100">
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
    // Optional: Address lookup functionality
    document.getElementById('address_id').addEventListener('blur', function() {
        const addressId = this.value;
        if (addressId) {
            // Aquí podrías hacer una llamada AJAX para obtener y mostrar la dirección
            // Por ahora solo validamos que sea un número positivo
            if (addressId < 1) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        }
    });

    // Manager selection change
    document.getElementById('manager_staff_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            console.log('Manager seleccionado:', selectedOption.text);
        }
    });
</script>
@endsection