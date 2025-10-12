<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Nuevo Cliente</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 mb-0"><i class="bi bi-person-plus"></i> Nuevo Cliente</h1>
            <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>

        <form action="{{ route('customers.store') }}" method="POST" class="card card-body">
            @csrf
            @include('customers._form', ['stores' => $stores ?? []])
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
                <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</body>

</html>