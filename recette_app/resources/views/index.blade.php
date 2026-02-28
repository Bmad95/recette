<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
    }
  </script>
  <title>Liste des recettes</title>
</head>
    <body class="bg-gray-100 dark:bg-gray-900 min-h-screen flex items-center justify-center p-6 transition-colors duration-300">
        <div class="w-full max-w-6xl px-6">

            <!-- Header -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Liste des recettes</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Découvrez nos délicieuses recettes</p>
                </div>
                <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    <a href="{{ route('recettes.create') }}">                    Ajouter une recette</a>
                </button>
                <button
                    onclick="document.documentElement.classList.toggle('dark')"
                    class="text-sm px-4 py-2 rounded-full border border-gray-300 dark:border-gray-600 text-gray-500 dark:text-gray-400 hover:border-indigo-500 hover:text-indigo-500 dark:hover:border-indigo-400 dark:hover:text-indigo-400 transition-colors"
                >
                    🌙 Thème
                </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            @foreach($recipes as $recipe)
                <div class="card border rounded-lg shadow-sm overflow-hidden bg-white">
                    <img src="{{ asset('storage/' . $recipe->photo) }}" alt="{{ $recipe->title }}" class="w-full h-48 object-cover">

                    <div class="p-4">
                        <h3 class="text-xl font-bold">{{ $recipe->title }}</h3>

                        <div class="flex items-center mt-2">
                            <span class="text-gray-600">{{ $recipe->prep_time }} min</span>

                        </div>

                        <p class="mt-2 text-sm text-gray-500">
                            {{ count($recipe->ingredients) }} ingrédients
                        </p>
                        @if($recipe->prep_time > 60)
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold uppercase">
                                Long
                            </span>
                        @endif
                   </div>
            </div>
            @endforeach
        </div>
    </body>
</html>