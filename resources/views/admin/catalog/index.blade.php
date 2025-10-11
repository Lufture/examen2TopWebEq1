<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Admin Catálogo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">
    <div class="max-w-7xl mx-auto p-6">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-bold">Catálogo (Admin)</h1>
            <div class="flex gap-2">
                <a class="px-3 py-2 bg-indigo-600 text-white rounded-lg"
                    href="{{ route('admin.catalog.create') }}">Nueva película</a>
                <a class="px-3 py-2 bg-gray-200 rounded-lg"
                    href="{{ route('admin.catalog.categories') }}">Categorías</a>
                <a class="px-3 py-2 bg-gray-200 rounded-lg" href="{{ route('admin.catalog.languages') }}">Idiomas</a>
            </div>
        </div>

        @if(session('ok'))
        <div class="mb-3 p-3 rounded bg-emerald-100 text-emerald-800">{{ session('ok') }}</div> @endif
        @if(session('err'))
        <div class="mb-3 p-3 rounded bg-red-100 text-red-800">{{ session('err') }}</div>@endif

        {{-- Filtros --}}
        <form class="grid md:grid-cols-6 gap-3 bg-white p-4 rounded-xl shadow mb-4" method="GET">
            <input class="px-3 py-2 border rounded" name="titulo" value="{{ $filters['titulo'] ?? '' }}"
                placeholder="Título">
            <input class="px-3 py-2 border rounded" name="anio" value="{{ $filters['anio'] ?? '' }}" placeholder="Año">
            <input class="px-3 py-2 border rounded" name="idioma" value="{{ $filters['idioma'] ?? '' }}"
                placeholder="Idioma">
            <input class="px-3 py-2 border rounded" name="categoria" value="{{ $filters['categoria'] ?? '' }}"
                placeholder="Categoría">
            <div class="md:col-span-2 flex gap-2">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded">Buscar</button>
                <a class="px-4 py-2 bg-gray-200 rounded" href="{{ route('admin.catalog.index') }}">Limpiar</a>
            </div>
        </form>

        {{-- Import rápido OMDb --}}
        <form class="bg-white p-4 rounded-xl shadow mb-6 flex gap-2 items-center" method="POST"
            action="{{ route('admin.catalog.omdb.import') }}">
            @csrf
            <input class="flex-1 px-3 py-2 border rounded" name="titulo" placeholder="Importar por título (OMDb)">
            <button class="px-4 py-2 bg-emerald-600 text-white rounded">Importar</button>
        </form>

        {{-- Listado --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($films as $f)
                <div class="bg-white p-4 rounded-xl shadow">
                    <div class="flex items-start justify-between">
                        <h3 class="font-semibold pr-2">{{ $f->title }}</h3>
                        <a class="text-sm px-2 py-1 bg-indigo-50 text-indigo-700 rounded"
                            href="{{ route('admin.catalog.edit', $f->film_id) }}">Editar</a>
                    </div>
                    <p class="text-sm text-gray-600 mt-1 line-clamp-3">{{ $f->description }}</p>
                    <div class="mt-2 text-sm grid grid-cols-2 gap-y-1">
                        <div><span class="text-gray-500">Año:</span> {{ $f->release_year }}</div>
                        <div><span class="text-gray-500">Idioma:</span> {{ $f->language->name ?? 'N/A' }}</div>
                        <div><span class="text-gray-500">Duración:</span> {{ $f->length }} min</div>
                        <div><span class="text-gray-500">Clasif.:</span> {{ $f->rating }}</div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-6 rounded-xl text-center text-gray-600">Sin resultados.</div>
            @endforelse
        </div>

        <div class="mt-6">{{ $films->links() }}</div>
    </div>
</body>

</html>