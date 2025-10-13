@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">Validación de Cliente</h4>
                </div>

                <div class="card-body">
                    <h5>Cliente: {{ $customer->first_name }} {{ $customer->last_name }}</h5>
                    <p class="text-muted">{{ $customer->email }}</p>

                    @if(!$customer->active)
                        <div class="alert alert-danger" role="alert">
                            <strong>⚠️ Cliente Inactivo</strong><br>
                            Este cliente no puede rentar películas.
                        </div>
                    @endif

                    @if($pendingRentals->count() > 0)
                        <div class="alert alert-warning" role="alert">
                            <strong>⚠️ Rentas Pendientes</strong><br>
                            Este cliente tiene {{ $pendingRentals->count() }} película(s) sin devolver.

                            @if($overdueRentals->count() > 0)
                                <span class="badge bg-danger">{{ $overdueRentals->count() }} VENCIDAS</span>
                            @endif
                        </div>

                        <div class="table-responsive mb-3">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Película</th>
                                        <th>Fecha Renta</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingRentals as $rental)
                                        <tr class="{{ $rental->isOverdue() ? 'table-danger' : '' }}">
                                            <td>{{ $rental->inventory->film->title }}</td>
                                            <td>{{ $rental->rental_date->format('d/m/Y') }}</td>
                                            <td>
                                                @if($rental->isOverdue())
                                                    <span class="badge bg-danger">VENCIDO</span>
                                                @else
                                                    <span class="badge bg-warning">Pendiente</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <div class="alert {{ $canRent ? 'alert-success' : 'alert-danger' }}" role="alert">
                        @if($canRent)
                            ✅ <strong>Cliente Válido</strong> - Puede rentar películas
                        @else
                            ❌ <strong>Cliente No Válido</strong> - No puede rentar películas
                        @endif
                    </div>

                    <div class="d-grid gap-2">
                        @if($canRent)
                            <a href="{{ route('rentals.create') }}" class="btn btn-success btn-lg">
                                <i class="bi bi-plus-circle"></i> Continuar con Nueva Renta
                            </a>
                        @else
                            <a href="{{ route('rentals.create') }}" class="btn btn-secondary btn-lg" disabled>
                                <i class="bi bi-x-circle"></i> No Puede Rentar
                            </a>
                        @endif

                        <a href="{{ route('rentals.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Volver a Rentas
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection