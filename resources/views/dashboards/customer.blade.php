@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-3">Mi Dashboard</h1>
            <p class="text-muted">Bienvenido, {{ auth()->user()->name }}</p>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Rentas Activas</h5>
                    {{-- <h2 class="mb-0">{{ $stats['active_rentals'] }}</h2> --}}
                    <small>Pendientes de devolución</small>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total de Rentas</h5>
                    {{-- <h2 class="mb-0">{{ $stats['total_rentals'] }}</h2> --}}
                    <small>Rentas realizadas</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Mis Rentas -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Mis Rentas Recientes</h5>
                    <a href="{{ route('client.my-rentals') }}" class="btn btn-sm btn-primary">Ver Todas</a>
                </div>
                <div class="card-body">
                    {{-- @if($myRentals->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Película</th>
                                        <th>Fecha Renta</th>
                                        <th>Devolución</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- @foreach($myRentals as $rental)
                                        <tr>
                                            <td>
                                                <strong>{{ $rental->inventory->film->title ?? 'N/A' }}</strong>
                                            </td>
                                            <td>
                                                <small>{{ $rental->rental_date->format('d/m/Y H:i') }}</small>
                                            </td>
                                            <td>
                                                @if($rental->return_date)
                                                    <small class="text-success">
                                                        {{ $rental->return_date->format('d/m/Y H:i') }}
                                                    </small>
                                                @else
                                                    <small class="text-muted">Pendiente</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($rental->return_date)
                                                    <span class="badge bg-success">Devuelto</span>
                                                @else
                                                    <span class="badge bg-warning">Activo</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-muted py-4">No tienes rentas registradas</p>
                    @endif --}}
                </div>
            </div>

            <!-- Mi Actividad -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Mi Actividad Reciente</h5>
                </div>
                <div class="card-body">
                    @if($myActivity->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($myActivity as $log)
                                <div class="list-group-item px-0">
                                    <h6 class="mb-1">{{ $log->action_name }}</h6>
                                    <p class="mb-1 text-muted small">{{ $log->description }}</p>
                                    <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-center text-muted">No hay actividad reciente</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Información y Accesos -->
        <div class="col-md-4">
            <!-- Accesos Rápidos -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Accesos Rápidos</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('client.catalog') }}" class="btn btn-outline-primary">
                            <i class="bi bi-film"></i> Ver Catálogo
                        </a>
                        <a href="{{ route('client.my-rentals') }}" class="btn btn-outline-success">
                            <i class="bi bi-collection"></i> Mis Rentas
                        </a>
                        <a href="{{ route('profile') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-person"></i> Mi Perfil
                        </a>
                    </div>
                </div>
            </div>

            <!-- Mi Información -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Mi Información</h5>
                </div>
                <div class="card-body">
                    @if(auth()->user()->customer)
                        <p class="mb-2"><strong>Nombre:</strong> {{ auth()->user()->customer->full_name }}</p>
                        <p class="mb-2"><strong>Email:</strong> {{ auth()->user()->email }}</p>
                        <p class="mb-2"><strong>Cliente desde:</strong><br>
                            <small class="text-muted">{{ auth()->user()->customer->create_date?->format('d/m/Y') ?? 'N/A' }}</small>
                        </p>
                        <p class="mb-2"><strong>Estado:</strong>
                            @if(auth()->user()->customer->active)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-danger">Inactivo</span>
                            @endif
                        </p>
                        <p class="mb-0"><strong>Último acceso:</strong><br>
                            <small class="text-muted">{{ auth()->user()->last_login_at?->format('d/m/Y H:i') ?? 'N/A' }}</small>
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection