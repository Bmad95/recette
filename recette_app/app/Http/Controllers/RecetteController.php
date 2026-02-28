<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class RecetteController extends Controller
{
    public function create()
    {
        // Logique pour afficher le formulaire de création de recette
        return view('create');
    }
    public function index()
    {
        // Logique pour afficher la liste des recettes
        // return view('index');
        $recipes = Recipe::with('ingredients')->get();
        return view('index', compact('recipes'));
    }

    //VARIANTE AVEC LA METHODE STORE POUR ENREGISTRER LES RECETTES
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'temps' => 'required|string|max:255',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'ingredients' => 'required|array',
            'ingredients.*' => 'required|string|max:255',
        ]);

        // Enregistrement de la recette
        $recipe = Recipe::create([
            'title' => $validated['titre'],
            'prep_time' => $validated['temps'],
            // Logique pour stocker la photo et obtenir son chemin
            'photo' => $request->file('photo')->store('photos', 'public'),
        ]);

        // Enregistrement des ingrédients liés à la recette
        foreach ($validated['ingredients'] as $ingredientName) {
            $recipe->ingredients()->create(['name' => $ingredientName]);
        }

        return redirect()->route('recettes.index')->with('success', 'Recette créée avec succès!');
    }
}
