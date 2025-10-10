@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-envelope-check"></i> Verifica Tu Email
                    </h4>
                </div>

                <div class="card-body p-5">
                    @if (session('resent'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle"></i>
                            <strong>¡Éxito!</strong> Se ha enviado un nuevo enlace de verificación a tu email.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="alert alert-warning" role="alert">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>Acción Requerida:</strong> Antes de continuar, por favor verifica tu email.
                    </div>

                    <p class="mb-3">
                        <strong>Hola, {{ auth()->user()->name }}!</strong>
                    </p>

                    <p class="text-muted">
                        Hemos enviado un enlace de verificación a tu email:
                        <strong class="text-dark">{{ auth()->user()->email }}</strong>
                    </p>

                    <p class="text-muted">
                        Por favor, haz clic en el enlace que encontrarás en tu correo para completar el registro.
                    </p>

                    <div class="my-4">
                        <p class="text-muted small">
                            <i class="bi bi-info-circle"></i>
                            <strong>Nota:</strong> El enlace expira en 24 horas.
                        </p>
                    </div>

                    <hr class="my-4">

                    <p class="text-muted mb-3">¿No recibiste el correo?</p>

                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100 mb-2">
                            <i class="bi bi-send"></i> Enviar Correo de Verificación de Nuevo
                        </button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary w-100">
                            <i class="bi bi-box-arrow-left"></i> Cerrar Sesión
                        </button>
                    </form>

                    <hr class="my-4">

                    <div class="alert alert-info small">
                        <p class="mb-1"><strong>💡 Consejos:</strong></p>
                        <ul class="mb-0">
                            <li>Revisa tu carpeta de spam o correo no deseado</li>
                            <li>El correo viene de: {{ config('mail.from.address') }}</li>
                            <li>Si sigues sin recibirlo, contacta con soporte</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection