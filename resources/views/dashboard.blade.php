@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Dashboard</h4>
                </div>
                <div class="card-body text-center py-5">
                    <i class="bi bi-speedometer2 display-1 text-primary mb-3"></i>
                    <h4>{{ $message }}</h4>

                    <div class="mt-4 p-4 bg-light rounded">
                        <p class="mb-2"><strong>Usuario:</strong> {{ $user->name }}</p>
                        <p class="mb-2"><strong>Email:</strong> {{ $user->email }}</p>
                        <p class="mb-2"><strong>Rol:</strong>
                            <span class="badge bg-primary">{{ ucfirst($user->role) }}</span>
                        </p>
                        <p class="mb-0"><strong>Email verificado:</strong>
                            @if($user->hasVerifiedEmail())
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle"></i> Verificado
                                </span>
                            @else
                                <span class="badge bg-warning">
                                    <i class="bi bi-exclamation-circle"></i> Pendiente
                                </span>
                            @endif
                        </p>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('profile') }}" class="btn btn-primary">
                            <i class="bi bi-person"></i> Ver Mi Perfil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection