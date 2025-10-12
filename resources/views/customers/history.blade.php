<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Historial de Rentas por Sucursal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 mb-0"><i class="bi bi-clock-history"></i> Historial por sucursal</h1>
            <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>

        {{-- Filtros --}}
        <form method="GET" class="card card-body mb-3">
            <div class="row g-2">
                <div class="col-md-2">
                    <label class="form-label">Sucursal*</label>
                    <input name="store_id" class="form-control" required value="{{ request('store_id') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cliente (ID)</label>
                    <input name="customer_id" class="form-control" value="{{ request('customer_id') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Email</label>
                    <input name="email" class="form-control" value="{{ request('email') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nombre</label>
                    <input name="nombre" class="form-control" value="{{ request('nombre') }}"
                        placeholder="Nombre o apellido">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Desde</label>
                    <input type="date" name="fecha_inicio" class="form-control" value="{{ request('fecha_inicio') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Hasta</label>
                    <input type="date" name="fecha_fin" class="form-control" value="{{ request('fecha_fin') }}">
                </div>
                <div class="col-md-3 d-grid d-md-flex align-items-end gap-2">
                    <button class="btn btn-primary"><i class="bi bi-search"></i> Buscar</button>
                    <a class="btn btn-outline-secondary" href="{{ route('customers.history') }}">Limpiar</a>
                </div>
            </div>
        </form>

        {{-- Resultados (espera paginate() del controller) --}}
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Fecha renta</th>
                            <th>Película</th>
                            <th>Cliente</th>
                            <th>Regreso</th>
                            <th>Pagado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($history as $r)
                            @php
                                $film = $r->inventory?->film;
                                $cust = $r->customer;
                              @endphp
                            <tr>
                                <td>{{ $r->rental_date?->format('Y-m-d H:i') }}</td>
                                <td>#{{ $film?->film_id }} — {{ $film?->title }}</td>
                                <td>#{{ $cust?->customer_id }} — {{ $cust?->first_name }} {{ $cust?->last_name }}
                                    <br><small class="text-muted">{{ $cust?->email }}</small>
                                </td>
                                <td>{{ $r->return_date?->format('Y-m-d H:i') ?? '—' }}</td>
                                <td>${{ number_format($r->paid_amount ?? 0, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if(isset($history))
            <div class="card-footer">{{ $history->links() }}</div> @endif
        </div>
    </div>
</body>

</html>