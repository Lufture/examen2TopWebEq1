<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Categorías (Admin)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">
    <div class="max-w-3xl mx-auto p-6">
        <a href="{{ route('admin.catalog.index') }}" class="text-indigo-600 hover:underline">&larr; Catálogo</a>
        <h1 class="text-2xl font-bold mt-3">Categorías</h1>

        @if(session('ok'))
        <div class="mt-3 p-3 rounded bg-emerald-100 text-emerald-800">{{ session('ok') }}</div> @endif
        @if($errors->any())
        <div class="mt-3 p-3 rounded bg-red-100 text-red-800">{{ $errors->first() }}</div>@endif

        <form class="bg-white p-4 rounded-xl shadow mt-4 flex gap-2" method="POST"
            action="{{ route('admin.catalog.categories.store') }}">
            @csrf
            <input name="name" class="flex-1 px-3 py-2 border rounded" placeholder="Nombre de categoría">
            <button class="px-4 py-2 bg-indigo-600 text-white rounded">Agregar</button>
        </form>

        <div class="bg-white p-4 rounded-xl shadow mt-4">
            <ul class="grid grid-cols-2 gap-2">
                @forelse($categories as $c)
                    <li class="px-3 py-2 bg-gray-100 rounded">{{ $c->name }}</li>
                @empty
                    <li class="text-gray-600">Aún no hay categorías.</li>
                @endforelse
            </ul>
        </div>
    </div>
</body>

</html>