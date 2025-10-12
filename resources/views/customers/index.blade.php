<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Clientes — Empleado</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Bootstrap 5 + Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 mb-0">
                <i class="bi bi-people"></i> Clientes
                @if($currentStore)
                    <span class="badge text-bg-info ms-2">
                        Sucursal #{{ $currentStore->store_id }}
                        — {{ data_get($currentStore, 'address.address', 's/dirección') }}
                    </span>
                @else
                    <span class="badge text-bg-secondary ms-2">Todas las sucursales</span>
                @endif
            </h1>
            <div class="d-flex gap-2">
                <a href="{{ route('customers.create') }}" class="btn btn-primary"><i class="bi bi-person-plus"></i>
                    Nuevo</a>
                <a href="{{ route('customers.history', ['store_id' => request('store_id')]) }}"
                    class="btn btn-outline-secondary">
                    <i class="bi bi-clock-history"></i> Historial por sucursal
                </a>
            </div>
        </div>

        @if(session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div> @endif
        @if(session('err'))
        <div class="alert alert-danger">{{ session('err') }}</div> @endif

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex gap-2">
                <a href="{{ route('customers.create') }}" class="btn btn-primary">
                    <i class="bi bi-person-plus"></i> Nuevo
                </a>
                <a href="{{ route('customers.history', ['store_id' => $currentStore->store_id ?? request('store_id')]) }}"
                    class="btn btn-outline-secondary">
                    <i class="bi bi-clock-history"></i> Historial por sucursal
                </a>
            </div>
        </div>

        {{-- Filtros --}}
        <form method="GET" class="card card-body mb-3">
            <div class="row g-2">
                <div class="col-md-3">
                    <input name="nombre" value="{{ request('nombre') }}" class="form-control"
                        placeholder="Nombre o apellido">
                </div>
                <div class="col-md-3">
                    <input name="email" value="{{ request('email') }}" class="form-control" placeholder="Email">
                </div>
                <div class="col-md-3">
                    <input name="store_id" value="{{ request('store_id') }}" class="form-control"
                        placeholder="ID Sucursal">
                </div>
                <div class="col-md-3 d-grid d-md-flex gap-2">
                    <button class="btn btn-primary"><i class="bi bi-search"></i> Buscar</button>
                    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                </div>
            </div>
        </form>

        {{-- Tabla --}}
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Cliente</th>
                            <th>Email</th>
                            <th>Sucursal</th>
                            <th>Activo</th>
                            <th style="width:130px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $c)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $c->first_name }} {{ $c->last_name }}</div>
                                    <small class="text-muted">ID {{ $c->customer_id }}</small>
                                </td>
                                <td>{{ $c->email ?? '—' }}</td>
                                <td>#{{ $c->store_id }}</td>
                                <td>
                                    @if($c->active)
                                        <span class="badge text-bg-success">Sí</span>
                                    @else
                                        <span class="badge text-bg-secondary">No</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('customers.edit', $c->customer_id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Editar
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Sin resultados</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if(isset($customers))
            <div class="card-footer">{{ $customers->links() }}</div> @endif
        </div>
    </div>
</body>

</html>