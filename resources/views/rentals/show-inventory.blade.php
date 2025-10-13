@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Inventario Disponible</h4>
                </div>

                <div class="card-body">
                    <h5 class="mb-4">{{ $film->title }}</h5>

                    @if($availableInventory->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID Inventario</th>
                                        <th>Tienda</th>
                                        <th>Estado</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($availableInventory as $inventory)
                                        <tr>
                                            <td>{{ $inventory->inventory_id }}</td>
                                            <td>Tienda #{{ $inventory->store_id }}</td>
                                            <td>
                                                <span class="badge bg-success">Disponible</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('rentals.create', ['inventory_id' => $inventory->inventory_id]) }}"
                                                   class="btn btn-sm btn-primary">
                                                    Seleccionar
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-warning" role="alert">
                            <strong>No hay inventario disponible</strong> para esta película en este momento.
                        </div>
                    @endif

                    <div class="mt-3">
                        <a href="{{ route('rentals.create') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection