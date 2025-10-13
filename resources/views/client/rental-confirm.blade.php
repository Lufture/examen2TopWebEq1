@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-shopping-cart"></i> Confirmar Renta
                    </h4>
                </div>
                <div class="card-body">
                    {{-- Información de la película --}}
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center justify-content-center bg-gradient"
                                 style="height: 250px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="fas fa-film fa-4x text-white opacity-50"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <h3>{{ $film->title }}</h3>
                            <div class="mb-2">
                                @foreach($film->categories as $category)
                                    <span class="badge bg-info text-dark me-1">{{ $category->name }}</span>
                                @endforeach
                                <span class="badge bg-warning text-dark">{{ $film->rating }}</span>
                            </div>
                            <p class="text-muted">{{ Str::limit($film->description, 150) }}</p>

                            <div class="mt-3">
                                <p class="mb-1"><strong>Año:</strong> {{ $film->release_year }}</p>
                                <p class="mb-1"><strong>Duración:</strong> {{ $film->length }} minutos</p>
                                <p class="mb-1"><strong>Idioma:</strong> {{ $film->language->name }}</p>
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- Detalles de la renta --}}
                    <h5 class="mb-3"><i class="fas fa-file-invoice-dollar"></i> Detalles de la Renta</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <td><strong>Película:</strong></td>
                                    <td>{{ $film->title }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Cliente:</strong></td>
                                    <td>{{ Auth::user()->full_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Fecha de renta:</strong></td>
                                    <td>{{ now()->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Fecha límite de devolución:</strong></td>
                                    <td>
                                        {{ now()->addDays($film->rental_duration)->format('d/m/Y') }}
                                        <span class="badge bg-info">{{ $film->rental_duration }} días</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Tienda:</strong></td>
                                    <td>Tienda #{{ $inventory->store_id }}</td>
                                </tr>
                                <tr class="table-primary">
                                    <td><strong>Costo de renta:</strong></td>
                                    <td><strong class="text-primary">${{ number_format($film->rental_rate, 2) }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Términos y condiciones --}}
                    <div class="alert alert-info mt-4">
                        <h6><i class="fas fa-info-circle"></i> Términos y Condiciones</h6>
                        <ul class="mb-0 small">
                            <li>La película debe ser devuelta antes de la fecha límite indicada.</li>
                            <li>Se aplicará una multa de <strong>$1.00 por día</strong> de retraso.</li>
                            <li>Solo puedes tener una película rentada a la vez.</li>
                            <li>El costo de reposición en caso de daño o pérdida es de <strong>${{ number_format($film->replacement_cost, 2) }}</strong>.</li>
                            <li>Puedes verificar el estado de tu renta en la sección "Mis Rentas".</li>
                        </ul>
                    </div>

                    {{-- Botones de acción --}}
                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('client.film.show', $film) }}" class="btn btn-outline-secondary flex-fill">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                        <form action="{{ route('client.rental.process', $film) }}" method="POST" class="flex-fill">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100" id="confirmBtn">
                                <i class="fas fa-check"></i> Confirmar Renta
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const confirmBtn = document.getElementById('confirmBtn');

    form.addEventListener('submit', function(e) {
        confirmBtn.disabled = true;
        confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
    });
});
</script>
@endsection