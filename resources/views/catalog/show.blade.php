<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>{{ $film->title }} | Detalle</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
  <div class="max-w-5xl mx-auto p-6">
    <a href="{{ url()->previous() }}" class="text-indigo-600 hover:underline">&larr; Volver</a>

    <div class="bg-white rounded-xl shadow p-6 mt-4">
      <div class="flex items-start justify-between">
        <h1 class="text-2xl font-bold">{{ $film->title }}</h1>
        <span class="text-sm px-2 py-1 rounded bg-gray-100">#{{ $film->film_id }}</span>
      </div>

      <p class="mt-2 text-gray-700">{{ $film->description }}</p>

      <div class="grid sm:grid-cols-2 gap-4 mt-4 text-sm">
        <div><span class="text-gray-500">Año:</span> {{ $film->release_year }}</div>
        <div><span class="text-gray-500">Idioma:</span> {{ $film->language->name ?? 'N/A' }}</div>
        <div><span class="text-gray-500">Duración:</span> {{ $film->length }} min</div>
        <div><span class="text-gray-500">Clasificación:</span> {{ $film->rating }}</div>
        <div class="sm:col-span-2">
          <span class="text-gray-500">Categorías:</span>
          @forelse($film->categories as $c)
            <span class="inline-block text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded mr-1 mt-1">{{ $c->name }}</span>
          @empty
            <span class="text-gray-600">N/A</span>
          @endforelse
        </div>
        <div class="sm:col-span-2">
          <span class="text-gray-500">Actores:</span>
          @forelse($film->actors as $a)
            <span class="inline-block text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded mr-1 mt-1">
              {{ $a->first_name }} {{ $a->last_name }}
            </span>
          @empty
            <span class="text-gray-600">N/A</span>
          @endforelse
        </div>
      </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6 mt-6">
      <h2 class="text-lg font-semibold mb-3">Disponibilidad por tienda</h2>
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead>
            <tr class="text-left text-gray-600">
              <th class="py-2 pr-4">Tienda</th>
              <th class="py-2 pr-4">Dirección</th>
              <th class="py-2 pr-4">Copias totales</th>
              <th class="py-2 pr-4">Disponibles ahora</th>
            </tr>
          </thead>
          <tbody>
          @forelse($disponibilidad as $row)
            <tr class="border-t">
              <td class="py-2 pr-4">#{{ $row['store_id'] }}</td>
              <td class="py-2 pr-4">{{ $row['store_address'] ?? 'N/A' }}</td>
              <td class="py-2 pr-4">{{ $row['total_copies'] }}</td>
              <td class="py-2 pr-4">
                @if($row['available_copies'] > 0)
                  <span class="text-green-700 font-medium">{{ $row['available_copies'] }}</span>
                @else
                  <span class="text-red-700 font-medium">0</span>
                @endif
              </td>
            </tr>
          @empty
            <tr class="border-t">
              <td class="py-3 text-gray-600" colspan="4">Sin inventario para esta película.</td>
            </tr>
          @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
