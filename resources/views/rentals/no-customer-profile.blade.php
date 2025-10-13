@extends('layouts.app')

@section('title', 'Perfil de Cliente Requerido')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="bi bi-person-plus-fill text-primary" style="font-size: 4rem;"></i>
                    </div>
                    
                    <h3 class="card-title mb-3">Perfil de Cliente Requerido</h3>
                    
                    <p class="card-text mb-4">
                        {{ $message }}
                    </p>
                    
                    @if(isset($suggested_customer))
                        <div class="alert alert-warning mb-4">
                            <h6><i class="bi bi-person-check"></i> Cliente Sugerido</h6>
                            <p class="mb-2">
                                <strong>{{ $suggested_customer->first_name }} {{ $suggested_customer->last_name }}</strong><br>
                                Email: {{ $suggested_customer->email }}<br>
                                ID Cliente: {{ $suggested_customer->customer_id }}
                            </p>
                            <small class="text-muted">
                                Si este es tu perfil, contacta al personal para vincularlo a tu cuenta.
                            </small>
                        </div>
                    @endif
                    
                    <div class="alert alert-info mb-4">
                        <h6><i class="bi bi-info-circle"></i> ¿Qué puedes hacer?</h6>
                        <ul class="list-unstyled mb-0 text-start">
                            <li><i class="bi bi-check"></i> Contacta al personal de la tienda para vincular tu cuenta</li>
                            <li><i class="bi bi-check"></i> Verifica que tu email coincida con el registro de cliente</li>
                            <li><i class="bi bi-check"></i> Si eres nuevo, solicita la creación de tu perfil de cliente</li>
                        </ul>
                    </div>
                    
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">
                            <i class="bi bi-house"></i> Ir al Dashboard
                        </a>
                        <a href="{{ route('catalog') }}" class="btn btn-outline-primary">
                            <i class="bi bi-film"></i> Ver Catálogo
                        </a>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="text-muted">
                        <small>
                            <strong>Tu información:</strong><br>
                            Nombre: {{ $user->name }}<br>
                            Email: {{ $user->email }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection