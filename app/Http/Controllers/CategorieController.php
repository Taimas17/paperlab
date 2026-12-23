<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategorieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Categorie::with('produit')->get();
        return view('dashbord/pages/categories/index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashbord/pages/categories/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      // Valider les données envoyées par le formulaire
      $validator = Validator::make($request->all(), [
        'label' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);
    
    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // Créer une nouvelle instance de la catégorie
    $categorie = new Categorie();
    $categorie->label = $request->input('label');
    $categorie->image = '';

    if ($request->hasFile('image')) 
    {
        $imagePath = $request->file('image')->store('images/categories', 'public'); // Stocke l'image dans le dossier 'public/images/categories'
        $categorie->image = $imagePath; // Enregistrer le chemin de l'image dans la base de données
    }
    $categorie->save();

    // Rediriger l'utilisateur avec un message de succès
    return redirect()->route('categorie.index')->with('success', 'La catégorie a été ajoutée avec succès.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('front.pages.produit', [
            'produits' => Categorie::findOrFail($id)->produits,
            'categories' => Categorie::all(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Trouver la catégorie par son ID
        $categorie = Categorie::findOrFail($id);

        // Retourner la vue d'édition avec la catégorie
        return view('dashbord/pages/categories/edit', compact('categorie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Valider les données envoyées par le formulaire
        $validatedData = $request->validate([
            'label' => 'required|string|max:255',
        ]);

        // Trouver la catégorie par son ID
        $categorie = Categorie::findOrFail($id);

        // Mettre à jour la catégorie avec les nouvelles données
        $categorie->label = $validatedData['label'];
        $categorie->save();

        // Rediriger l'utilisateur avec un message de succès
        return redirect()->route('categorie.index')
                         ->with('success', 'La catégorie a été mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categorie $categorie)
    {
        // Supprimer le categorie de la base de données
    $categorie->delete();

    // Redirection avec message de succès
    return redirect()->route('categorie.index')->with('success', 'categorie supprimé avec succès !');
    }
}
