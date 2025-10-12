<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Catálogo | Sakila</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  {{-- Tailwind vía CDN para ir rápido (en producción usa Vite) --}}
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
  <div class="max-w-7xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Catálogo de Películas (Sakila)</h1>

    {{-- Filtros --}}
    <form method="GET" action="{{ route('catalog.index') }}" class="grid grid-cols-1 md:grid-cols-6 gap-3 bg-white p-4 rounded-xl shadow">
      <input name="titulo" value="{{ $filters['titulo'] ?? '' }}" placeholder="Título" class="md:col-span-2 px-3 py-2 border rounded-lg">

      <input name="categoria" value="{{ $filters['categoria'] ?? '' }}" placeholder="Categoría" class="px-3 py-2 border rounded-lg">
      <input name="actor" value="{{ $filters['actor'] ?? '' }}" placeholder="Actor" class="px-3 py-2 border rounded-lg">
      <input name="idioma" value="{{ $filters['idioma'] ?? '' }}" placeholder="Idioma" class="px-3 py-2 border rounded-lg">

      <select name="store_id" class="px-3 py-2 border rounded-lg">
        <option value="">Todas las tiendas</option>
        @foreach($stores as $s)
          <option value="{{ $s->store_id }}" @selected(($filters['store_id'] ?? '') == $s->store_id)>
            Tienda #{{ $s->store_id }} — {{ $s->address->address ?? 's/dirección' }}
          </option>
        @endforeach
      </select>

      <label class="inline-flex items-center gap-2 px-3 py-2">
        <input type="checkbox" name="inmediata" value="1" @checked(!empty($filters['inmediata']))>
        <span>Solo disponibilidad inmediata</span>
      </label>

      <div class="md:col-span-6 flex gap-2">
        <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Buscar</button>
        <a href="{{ route('catalog.index') }}" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">Limpiar</a>
      </div>
    </form>

    {{-- Resultados --}}
    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      @forelse ($films as $f)
        <a href="{{ route('catalog.show', $f->film_id) }}" class="block bg-white rounded-xl shadow p-4 hover:shadow-md transition">
          <div class="flex items-start justify-between">
            <h2 class="font-semibold text-lg pr-2">{{ $f->title }}</h2>
            @if(($f->available_copies ?? 0) > 0)
              <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">Disponible</span>
            @else
              <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded">No disponible</span>
            @endif
          </div>
          <p class="text-sm text-gray-600 mt-1 line-clamp-3">{{ $f->description }}</p>
          <div class="mt-3 text-sm grid grid-cols-2 gap-y-1">
            <div><span class="text-gray-500">Año:</span> {{ $f->release_year }}</div>
            <div><span class="text-gray-500">Idioma:</span> {{ $f->language->name ?? 'N/A' }}</div>
            <div><span class="text-gray-500">Duración:</span> {{ $f->length }} min</div>
            <div><span class="text-gray-500">Clasificación:</span> {{ $f->rating }}</div>
          </div>
          <div class="mt-3 text-sm">
            <span class="text-gray-500">Copias:</span>
            <span class="font-medium">{{ $f->available_copies }}</span> / {{ $f->total_copies }}
          </div>
        </a>
      @empty
        <div class="col-span-full bg-white rounded-xl p-6 text-center text-gray-600">
          No se encontraron películas con esos filtros.
        </div>
      @endforelse
    </div>

    {{-- Paginación --}}
    <div class="mt-6">
      {{ $films->links() }}
    </div>
  </div>
</body>
</html>
