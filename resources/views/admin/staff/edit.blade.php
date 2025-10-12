@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="bi bi-pencil"></i> Editar Empleado: {{ $staff->full_name }}</h4>
                    <div>
                        <a href="{{ route('staff.show', $staff) }}" class="btn btn-info me-2">
                            <i class="bi bi-eye"></i> Ver
                        </a>
                        <a href="{{ route('staff.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Alert Info -->
                    <div class="alert alert-info">
                        <h6><i class="bi bi-info-circle"></i> Información del Empleado</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>ID:</strong> {{ $staff->staff_id }}<br>
                                <strong>Tienda Actual:</strong> Tienda #{{ $staff->store_id }}<br>
                                <strong>Estado:</strong> 
                                <span class="badge {{ $staff->active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $staff->active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </div>
                            <div class="col-md-6">
                                <strong>Es Manager:</strong> {{ $staff->isManager() ? 'Sí' : 'No' }}<br>
                                <strong>Tiene Usuario:</strong> {{ $staff->hasUser() ? 'Sí' : 'No' }}<br>
                                <strong>Última Actualización:</strong> {{ $staff->last_update?->format('d/m/Y H:i') ?? 'N/A' }}
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('staff.update', $staff) }}">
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
                                        <!-- First Name -->
                                        <div class="mb-3">
                                            <label for="first_name" class="form-label">Nombre *</label>
                                            <input type="text" 
                                                   class="form-control @error('first_name') is-invalid @enderror" 
                                                   id="first_name" 
                                                   name="first_name" 
                                                   value="{{ old('first_name', $staff->first_name) }}" 
                                                   required
                                                   maxlength="45">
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
                                                   value="{{ old('last_name', $staff->last_name) }}" 
                                                   required
                                                   maxlength="45">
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
                                                   value="{{ old('email', $staff->email) }}" 
                                                   required
                                                   maxlength="50">
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Address Selection -->
                                        <div class="mb-3">
                                            <label for="address_id" class="form-label">Dirección *</label>
                                            <select class="form-select @error('address_id') is-invalid @enderror" 
                                                    id="address_id" name="address_id" required>
                                                @foreach($addresses as $address)
                                                    <option value="{{ $address->address_id }}" 
                                                            {{ old('address_id', $staff->address_id) == $address->address_id ? 'selected' : '' }}>
                                                        #{{ $address->address_id }} - {{ $address->address }}
                                                        @if($address->address2), {{ $address->address2 }}@endif
                                                        , {{ $address->district }}
                                                        @if($address->city), {{ $address->city->city ?? 'N/A' }}@endif
                                                        @if($address->postal_code) ({{ $address->postal_code }})@endif
                                                        @if($address->address_id == $staff->address_id)
                                                            <strong>[ACTUAL]</strong>
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('address_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">
                                                Dirección actual del empleado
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
                                                @foreach($stores as $store)
                                                    <option value="{{ $store->store_id }}" 
                                                            {{ old('store_id', $staff->store_id) == $store->store_id ? 'selected' : '' }}>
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
                                                   value="{{ old('username', $staff->username) }}" 
                                                   required
                                                   maxlength="16">
                                            @error('username')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Password -->
                                        <div class="mb-3">
                                            <label for="password" class="form-label">Nueva Contraseña</label>
                                            <input type="password" 
                                                   class="form-control @error('password') is-invalid @enderror" 
                                                   id="password" 
                                                   name="password" 
                                                   minlength="6"
                                                   placeholder="Dejar vacío para mantener actual">
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">
                                                Solo completar si desea cambiar la contraseña
                                            </div>
                                        </div>

                                        <!-- Password Confirmation -->
                                        <div class="mb-3">
                                            <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
                                            <input type="password" 
                                                   class="form-control" 
                                                   id="password_confirmation" 
                                                   name="password_confirmation" 
                                                   minlength="6"
                                                   placeholder="Confirmar nueva contraseña">
                                        </div>

                                        <!-- Active Status -->
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       id="active" 
                                                       name="active" 
                                                       value="1"
                                                       {{ old('active', $staff->active) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="active">
                                                    Empleado activo
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Usuario Asociado -->
                        @if($staff->user)
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header bg-warning text-dark">
                                        <h6 class="mb-0"><i class="bi bi-person-gear"></i> Cuenta de Usuario Asociada</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <strong>Email del Usuario:</strong> {{ $staff->user->email }}<br>
                                                <strong>Rol:</strong> <span class="badge bg-info">{{ ucfirst($staff->user->role) }}</span><br>
                                                <strong>Estado:</strong> 
                                                <span class="badge {{ $staff->user->active ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $staff->user->active ? 'Activo' : 'Bloqueado' }}
                                                </span>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('users.show', $staff->user) }}" 
                                                       class="btn btn-outline-info btn-sm">
                                                        <i class="bi bi-eye"></i> Ver Usuario
                                                    </a>
                                                    <form method="POST" action="{{ route('users.toggle-status', $staff->user) }}" 
                                                          style="display: inline;">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" 
                                                                class="btn btn-outline-{{ $staff->user->active ? 'warning' : 'success' }} btn-sm">
                                                            <i class="bi bi-{{ $staff->user->active ? 'lock' : 'unlock' }}"></i> 
                                                            {{ $staff->user->active ? 'Bloquear' : 'Desbloquear' }}
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Submit Buttons -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-circle"></i> Actualizar Empleado
                                </button>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('staff.show', $staff) }}" class="btn btn-outline-secondary w-100">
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
    // Password confirmation validation
    document.getElementById('password_confirmation').addEventListener('input', function() {
        const password = document.getElementById('password').value;
        const confirmation = this.value;
        
        if (password && password !== confirmation) {
            this.setCustomValidity('Las contraseñas no coinciden');
        } else {
            this.setCustomValidity('');
        }
    });

    // Confirmation for critical actions
    document.querySelectorAll('form[action*="toggle-status"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (confirm('¿Estás seguro de cambiar el estado de la cuenta de usuario?')) {
                this.submit();
            }
        });
    });
</script>
@endsection