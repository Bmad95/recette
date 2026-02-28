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
  <title>Créer une recette</title>
</head>
<body class="bg-gray-100 dark:bg-gray-900 min-h-screen flex items-center justify-center p-6 transition-colors duration-300">

  <div class="w-full max-w-2xl">

    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
      <div>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Créer une recette</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Remplissez les informations de votre recette</p>
      </div>
      <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
        <a href="{{ route('recettes.index') }}">Liste</a>
      </button>
      <button
        onclick="document.documentElement.classList.toggle('dark')"
        class="text-sm px-4 py-2 rounded-full border border-gray-300 dark:border-gray-600 text-gray-500 dark:text-gray-400 hover:border-indigo-500 hover:text-indigo-500 dark:hover:border-indigo-400 dark:hover:text-indigo-400 transition-colors"
      >
        🌙 Thème
      </button>
    </div>

    <!-- Card -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">

      <form method="POST" action="{{ route('recettes.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="grid gap-6 sm:grid-cols-6">

          <!-- Titre -->
          <div class="sm:col-span-3">
            <label for="titre" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Titre
            </label>
            <input
              id="titre"
              type="text"
              name="titre"
              placeholder="Ex: Tarte tatin…"
              class="block w-full rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 px-3 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-400 focus:border-transparent transition"
            />
          </div>

          <!-- Temps de préparation -->
          <div class="sm:col-span-3">
            <label for="temps" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Temps de préparation
            </label>
            <input
              id="temps"
              type="text"
              name="temps"
              placeholder="Ex: 30 min"
              class="block w-full rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 px-3 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-400 focus:border-transparent transition"
            />
          </div>

          <!-- Photo -->
          <div x-data="{ imageUrl: null }" class="sm:col-span-4">
            <label for="photo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Photo
            </label>
            <input
              id="photo"
              type="file"
              name="photo"
              accept="image/*"
              @change="const file = $event.target.files[0];
                    if (file) { imageUrl = URL.createObjectURL(file) }"
              class="block w-full rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 px-3 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-400 focus:border-transparent transition"
            />
            <template x-if="imageUrl">
              <div class="mt-2">
                  <img :src="imageUrl" class="w-32 h-32 object-cover rounded shadow">
              </div>
            </template>
          </div>
          <div class="sm:col-span-4 py-4" id="ingredients-container">
          <div class="ingredient-row">

            <div x-data="{ ingredients: [''] }"> <label for="photo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Ingrédients</label>

    <template x-for="(ingredient, index) in ingredients" :key="index">
        <div class="flex gap-2 mb-2">
            <input type="text"
                   name="ingredients[]"
                   x-model="ingredients[index]"
                   placeholder="Ex: 2 œufs"
                   class="block min-w-0 flex-1 w-full rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 px-3 py-2.5 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-400 focus:border-transparent transition" required>

                  <button type="button"
                          x-show="ingredients.length > 1"
                          @click="ingredients.splice(index, 1)"
                          class="px-1 py-1 text-sm font-medium bg-red-600 hover:bg-red-700 text-white rounded-lg transition">
                      Supprimer
                  </button>
        </div>
    </template>

            <button type="button"
                    @click="ingredients.push('')"
                    class="px-5 py-2 text-sm font-medium bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                + Ajouter un ingrédient
            </button>
</div>

          </div>
        </div>



        </div>

        <!-- Boutons -->
        <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-gray-100 dark:border-gray-700">
          <button type="button" class="px-4 py-2 text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 transition">
            Annuler
          </button>
          <button type="submit" class="px-5 py-2 text-sm font-medium bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition">
            Enregistrer
          </button>
        </div>

      </form>

    </div>
  </div>

</body>
</html>