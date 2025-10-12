@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="bi bi-person-plus"></i> Nuevo Empleado</h4>
                    <a href="{{ route('staff.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('staff.store') }}">
                        @csrf

                        <div class="row">
                            <!-- Información Personal -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0"><i class="bi bi-person"></i> Información Personal</h6>
                                    </div>
                                    <div class="card-body">
                                        <!-- First Name -->
                                        <div class="mb-3">
                                            <label for="first_name" class="form-label">Nombre *</label>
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

                                        <!-- Last Name -->
                                        <div class="mb-3">
                                            <label for="last_name" class="form-label">Apellido *</label>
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
                                            <label for="email" class="form-label">Email *</label>
                                            <input type="email" 
                                                   class="form-control @error('email') is-invalid @enderror" 
                                                   id="email" 
                                                   name="email" 
                                                   value="{{ old('email') }}" 
                                                   required
                                                   maxlength="50"
                                                   placeholder="empleado@tienda.com">
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Address Selection -->
                                        <div class="mb-3">
                                            <label for="address_id" class="form-label">Dirección *</label>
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
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('address_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">
                                                Selecciona la dirección del empleado de la lista disponible
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Información Laboral -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0"><i class="bi bi-briefcase"></i> Información Laboral</h6>
                                    </div>
                                    <div class="card-body">
                                        <!-- Store -->
                                        <div class="mb-3">
                                            <label for="store_id" class="form-label">Tienda *</label>
                                            <select class="form-select @error('store_id') is-invalid @enderror" 
                                                    id="store_id" name="store_id" required>
                                                <option value="">Seleccionar tienda...</option>
                                                @foreach($stores as $store)
                                                    <option value="{{ $store->store_id }}" 
                                                            {{ old('store_id', request('store_id')) == $store->store_id ? 'selected' : '' }}>
                                                        Tienda #{{ $store->store_id }} 
                                                        - Manager: {{ $store->manager->full_name ?? 'Sin manager' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('store_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Username -->
                                        <div class="mb-3">
                                            <label for="username" class="form-label">Username *</label>
                                            <input type="text" 
                                                   class="form-control @error('username') is-invalid @enderror" 
                                                   id="username" 
                                                   name="username" 
                                                   value="{{ old('username') }}" 
                                                   required
                                                   maxlength="16"
                                                   placeholder="Ej: jperez">
                                            @error('username')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Password Fields (Only when creating user account) -->
                                        <div id="password_fields" style="display: {{ old('create_user_account', true) ? 'block' : 'none' }}">>
                                            <!-- Password -->
                                            <div class="mb-3">
                                                <label for="password" class="form-label">Contraseña *</label>
                                                <input type="password" 
                                                       class="form-control @error('password') is-invalid @enderror" 
                                                       id="password" 
                                                       name="password" 
                                                       minlength="6"
                                                       placeholder="Mínimo 6 caracteres">
                                                @error('password')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Password Confirmation -->
                                            <div class="mb-3">
                                                <label for="password_confirmation" class="form-label">Confirmar Contraseña *</label>
                                                <input type="password" 
                                                       class="form-control @error('password_confirmation') is-invalid @enderror" 
                                                       id="password_confirmation" 
                                                       name="password_confirmation" 
                                                       minlength="6"
                                                       placeholder="Repetir contraseña">
                                                @error('password_confirmation')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Active Status -->
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       id="active" 
                                                       name="active" 
                                                       value="1"
                                                       {{ old('active', true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="active">
                                                    Empleado activo
                                                </label>
                                            </div>
                                            <div class="form-text">
                                                Empleados inactivos no pueden realizar operaciones
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Cuenta de Usuario -->
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0"><i class="bi bi-person-gear"></i> Configuración de Cuenta de Usuario</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <!-- Create User Account -->
                                                <div class="mb-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input" 
                                                               type="checkbox" 
                                                               id="create_user_account" 
                                                               name="create_user_account" 
                                                               value="1"
                                                               {{ old('create_user_account', true) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="create_user_account">
                                                            <strong>Crear cuenta de usuario del sistema</strong>
                                                        </label>
                                                    </div>
                                                    <div class="form-text">
                                                        Permite al empleado acceder al sistema web
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <!-- User Role -->
                                                <div class="mb-3" id="user_role_container">
                                                    <label for="user_role" class="form-label">Rol del Usuario</label>
                                                    <select class="form-select @error('user_role') is-invalid @enderror" 
                                                            id="user_role" name="user_role">
                                                        <option value="">Seleccionar rol...</option>
                                                        <option value="empleado" 
                                                                {{ old('user_role', 'empleado') == 'empleado' ? 'selected' : '' }}>
                                                            Empleado
                                                        </option>
                                                        <option value="administrador" 
                                                                {{ old('user_role') == 'administrador' ? 'selected' : '' }}>
                                                            Administrador
                                                        </option>
                                                    </select>
                                                    @error('user_role')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="form-text">
                                                        Administradores tienen acceso completo al sistema
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-circle"></i> Crear Empleado
                                </button>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary w-100">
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
    // Toggle user role and password fields visibility
    document.getElementById('create_user_account').addEventListener('change', function() {
        const roleContainer = document.getElementById('user_role_container');
        const roleSelect = document.getElementById('user_role');
        const passwordFields = document.getElementById('password_fields');
        const passwordInput = document.getElementById('password');
        const passwordConfirmation = document.getElementById('password_confirmation');
        
        if (this.checked) {
            roleContainer.style.display = 'block';
            passwordFields.style.display = 'block';
            roleSelect.required = true;
            passwordInput.required = true;
            passwordConfirmation.required = true;
        } else {
            roleContainer.style.display = 'none';
            passwordFields.style.display = 'none';
            roleSelect.required = false;
            passwordInput.required = false;
            passwordConfirmation.required = false;
            roleSelect.value = '';
            passwordInput.value = '';
            passwordConfirmation.value = '';
        }
    });

    // Initialize user role visibility
    document.addEventListener('DOMContentLoaded', function() {
        const createUserCheckbox = document.getElementById('create_user_account');
        createUserCheckbox.dispatchEvent(new Event('change'));
    });

    // Generate username from name
    document.getElementById('first_name').addEventListener('input', generateUsername);
    document.getElementById('last_name').addEventListener('input', generateUsername);

    function generateUsername() {
        const firstName = document.getElementById('first_name').value.toLowerCase();
        const lastName = document.getElementById('last_name').value.toLowerCase();
        const usernameField = document.getElementById('username');
        
        if (firstName && lastName && !usernameField.value) {
            const username = firstName.charAt(0) + lastName.replace(/\s+/g, '');
            usernameField.value = username.substring(0, 16); // Max 16 chars
        }
    }

    // Password confirmation validation
    document.getElementById('password_confirmation').addEventListener('input', function() {
        const password = document.getElementById('password').value;
        const confirmation = this.value;
        
        if (password !== confirmation) {
            this.setCustomValidity('Las contraseñas no coinciden');
        } else {
            this.setCustomValidity('');
        }
    });
</script>
@endsection