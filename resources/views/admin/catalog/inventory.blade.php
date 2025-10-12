<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Inventario — {{ $film->title }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">
    <div class="max-w-4xl mx-auto p-6">
        <a href="{{ route('admin.catalog.edit', $film->film_id) }}" class="text-indigo-600 hover:underline">&larr;
            Volver</a>
        <h1 class="text-2xl font-bold mt-3">Inventario: {{ $film->title }}</h1>

        @if(session('ok'))
        <div class="mt-3 p-3 rounded bg-emerald-100 text-emerald-800">{{ session('ok') }}</div> @endif
        @if($errors->any())
            <div class="mt-3 p-3 rounded bg-red-100 text-red-800">
                @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        @endif

        <form class="bg-white p-6 rounded-xl shadow mt-4" method="POST"
            action="{{ route('admin.catalog.inventory.update', $film->film_id) }}">
            @csrf @method('PUT')
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-600">
                        <th class="py-2 pr-4">Tienda</th>
                        <th class="py-2 pr-4">Dirección</th>
                        <th class="py-2 pr-4">Actual</th>
                        <th class="py-2 pr-4">Disponibles</th>
                        <th class="py-2 pr-4">Nuevo total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stores as $s)
                        @php
                            $stats = $perStore->get($s->store_id) ?? ['total' => 0, 'available' => 0];
                        @endphp
                        <tr class="border-t">
                            <td class="py-2 pr-4">#{{ $s->store_id }}</td>
                            <td class="py-2 pr-4">{{ $s->address->address ?? 's/dirección' }}</td>
                            <td class="py-2 pr-4">{{ $stats['total'] }}</td>
                            <td class="py-2 pr-4">{{ $stats['available'] }}</td>
                            <td class="py-2 pr-4">
                                <input name="stores[{{ $s->store_id }}]" type="number" min="0"
                                    class="w-24 px-2 py-1 border rounded" value="{{ $stats['total'] }}">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded">Aplicar cambios</button>
            </div>
        </form>
    </div>
</body>

</html>