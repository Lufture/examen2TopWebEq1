@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                    </h4>
                </div>

                <div class="card-body p-5">
                    <p class="text-center text-muted mb-4">
                        Bienvenido a <strong>Sakila Rentals</strong>
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-circle"></i>
                            <strong>Error de Autenticación</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   autofocus
                                   placeholder="tu_email@gmail.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="password"
                                   name="password"
                                   required
                                   placeholder="Tu contraseña">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   id="remember"
                                   name="remember"
                                   {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">
                                Recuérdame en este dispositivo
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                        </button>
                    </form>

                    <hr class="my-4">

                    <div class="row">
                        <div class="col-6">
                            <a href="{{ route('password.request') }}" class="btn btn-link btn-sm w-100">
                                <i class="bi bi-key"></i> Olvidé mi contraseña
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('register') }}" class="btn btn-link btn-sm w-100">
                                <i class="bi bi-person-plus"></i> Crear Cuenta
                            </a>
                        </div>
                    </div>

                    <div class="alert alert-info small mt-4">
                        <p class="mb-1"><strong>📝 Credenciales de Prueba:</strong></p>
                        <ul class="mb-0">
                            <li><strong>Admin:</strong> admin@sakila.com / admin123</li>
                            <li><strong>Empleado:</strong> test.empleado@test.com / test123</li>
                            <li><strong>Cliente:</strong> test.cliente@test.com / test123</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection