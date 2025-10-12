@php
  // modo de uso (create|edit)
  $isEdit = ($mode ?? 'create') === 'edit';

  // si la vista "create" no trae $film, lo definimos como null
  $film = $film ?? null;
  $languages = $languages ?? [];
  $categories = $categories ?? [];

  // categorías seleccionadas (old() o las del film si estamos editando)
  $selectedCategories = collect(
    old('categories', $isEdit && $film ? $film->categories->pluck('name')->all() : [])
  );
@endphp

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>{{ ($mode ?? 'create') === 'edit' ? 'Editar' : 'Nueva' }} película</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">
    <div class="max-w-4xl mx-auto p-6">
        <a href="{{ route('admin.catalog.index') }}" class="text-indigo-600 hover:underline">&larr; Catálogo</a>

        <h1 class="text-2xl font-bold mt-3">
            {{ ($mode ?? 'create') === 'edit' ? 'Editar' : 'Nueva' }} película
        </h1>

        @if(session('ok'))
        <div class="mt-3 p-3 rounded bg-emerald-100 text-emerald-800">{{ session('ok') }}</div> @endif
        @if($errors->any())
            <div class="mt-3 p-3 rounded bg-red-100 text-red-800">
                <ul class="list-disc ml-6">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        @php
            $isEdit = ($mode ?? 'create') === 'edit';
            $action = $isEdit ? route('admin.catalog.update', $film->film_id) : route('admin.catalog.store');
          @endphp

        <form class="bg-white p-6 rounded-xl shadow mt-4 grid gap-4" method="POST" action="{{ $action }}">
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Título</label>
                    <input name="title" class="w-full px-3 py-2 border rounded"
                        value="{{ old('title', $film->title ?? '') }}" required>
                </div>

                <div>
                    <label class="block text-sm text-gray-600 mb-1">Año</label>
                    <input name="release_year" type="number" class="w-full px-3 py-2 border rounded"
                        value="{{ old('release_year', $film->release_year ?? '') }}">
                </div>

                <div>
                    <label class="block text-sm text-gray-600 mb-1">Idioma (nombre)</label>
                    <input name="language" list="languages" class="w-full px-3 py-2 border rounded"
                        value="{{ old('language', $film->language->name ?? '') }}" required>
                    <datalist id="languages">
                        @foreach($languages as $lang)
                            <option value="{{ $lang->name }}"></option>
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label class="block text-sm text-gray-600 mb-1">Duración (min)</label>
                    <input name="length" type="number" class="w-full px-3 py-2 border rounded"
                        value="{{ old('length', $film->length ?? '') }}">
                </div>

                <div>
                    <label class="block text-sm text-gray-600 mb-1">Clasificación</label>
                    <input name="rating" class="w-full px-3 py-2 border rounded"
                        value="{{ old('rating', $film->rating ?? '') }}" placeholder="G, PG, PG-13, R, NC-17">
                </div>
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Descripción</label>
                <textarea name="description" rows="3"
                    class="w-full px-3 py-2 border rounded">{{ old('description', $film->description ?? '') }}</textarea>
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Categorías (separadas por coma o selecciona)</label>
                <input name="categories[]" class="hidden"> {{-- evita warning de array vacío --}}
                <div class="flex flex-wrap gap-2">
                    @foreach($categories as $c)
                        <label class="inline-flex items-center gap-2 bg-gray-100 px-2 py-1 rounded">
                            <input type="checkbox" name="categories[]" value="{{ $c->name }}"
                                @checked(collect(old('categories', $film->categories->pluck('name')->all() ?? []))->contains($c->name))>
                            <span>{{ $c->name }}</span>
                        </label>
                    @endforeach
                </div>
                <input class="mt-2 w-full px-3 py-2 border rounded" placeholder="o escríbelas separadas por coma"
                    onblur="mergeCategories(this.value)">
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Actores (separados por coma)</label>
                <input name="actors" class="w-full px-3 py-2 border rounded"
                    value="{{ old('actors', $actors_str ?? '') }}" placeholder="Keanu Reeves, Carrie-Anne Moss">
            </div>

            <div class="flex gap-2">
                <button
                    class="px-4 py-2 bg-indigo-600 text-white rounded">{{ $isEdit ? 'Guardar cambios' : 'Crear' }}</button>
                @if($isEdit)
                    <a class="px-4 py-2 bg-gray-200 rounded"
                        href="{{ route('admin.catalog.inventory', $film->film_id) }}">Inventario</a>
                @endif
            </div>
        </form>
    </div>

    <script>
        function mergeCategories(input) {
            if (!input) return;
            const hiddenInputs = document.querySelectorAll('input[name="categories[]"]');
            const values = new Set(Array.from(hiddenInputs).values()
                .map(i => i.value).filter(v => v));

            // checkboxes marcados
            document.querySelectorAll('input[name="categories[]"]:checked').forEach(cb => values.add(cb.value));

            // nuevas por coma
            input.split(',').map(s => s.trim()).filter(Boolean).forEach(v => values.add(v));

            // recrea inputs ocultos con todas
            const form = document.querySelector('form');
            document.querySelectorAll('input[name="categories[]"]').forEach(e => e.remove());
            values.forEach(v => {
                const i = document.createElement('input');
                i.type = 'hidden'; i.name = 'categories[]'; i.value = v;
                form.appendChild(i);
            });
        }
    </script>
</body>

</html>