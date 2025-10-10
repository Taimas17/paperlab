<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Categorie;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produits = Produit::with('categorie')->get();
        return view('dashbord/pages/produits/index', compact('produits')); 
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Categorie::all();
        return view('dashbord/pages/produits/create', compact('categories')); 
        
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'feature' => 'nullable|string',
            'prix' => 'required|numeric',
            'categorie_id' => 'required|exists:categories,id',
        ]);
    
        // Initialiser un tableau pour stocker les chemins d'images
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                // Conserver le nom d'origine du fichier
                $originalName = $image->getClientOriginalName();
                // Stocker l'image avec le nom d'origine dans le dossier
                $image->storeAs('assets/images', $originalName, 'public');
                $imagePaths[] = 'assets/images/' . $originalName; // Ajouter le chemin au tableau
            }
        }
    
        // Convertir le tableau en chaîne séparée par des virgules
        $imageString = implode(',', $imagePaths);
    
        // Créer un nouveau produit avec les données fournies
        $produit = Produit::create([
            'image' => $imageString, // Stocker les chemins comme une chaîne
            'nom' => $request->input('nom'),
            'description' => $request->input('description'),
            'feature' => $request->input('feature'),
            'prix' => $request->input('prix'),
            'categorie_id' => $request->input('categorie_id'),
        ]);
    
        // Rediriger avec un message de succès
        return redirect()->route('produit.index')->with('success', 'Produit créé avec succès !');
    }
    

    
        
    
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $produit = Produit::find($id);
        return view('front.pages.produits.details', compact('produit'));
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    // Trouver le produit à éditer
    $produit = Produit::findOrFail($id);

    // Récupérer la liste des catégories
    $categories = Categorie::all();

    // Retourner la vue d'édition avec le produit et les catégories
    return view('dashbord/pages/produits/edit', [
        'produit' => $produit,
        'categories' => $categories,
    ]);
}
    
    
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    // Validation des données
    $request->validate([
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validation de l'image
        'nom' => 'required|string|max:255', // Validation du nom
        'description' => 'required|string', // Validation de la description
        'feature' => 'nullable|string', // Validation des caractéristiques (optionnel)
        'prix' => 'required|numeric', // Validation du prix
        'categorie_id' => 'required|exists:categories,id', // Validation de la catégorie
    ]);
    
    // Trouver le produit existant
    $produit = Produit::findOrFail($id);
    
    // Traitement de l'image si elle est présente
    if ($request->hasFile('image')) {
        // Supprimer l'ancienne image si elle existe
        if ($produit->image) {
            Storage::disk('public')->delete($produit->image);
        }
        
        // Stocker la nouvelle image
        $imagePath = $request->file('image')->store('assets/images', 'public');
    } else {
        // Conserver l'ancienne image si aucune nouvelle image n'est téléchargée
        $imagePath = $produit->image;
    }
    
    // Mettre à jour le produit avec les nouvelles données
    $produit->update([
        'image' => $imagePath,
        'nom' => $request->input('nom'),
        'description' => $request->input('description'),
        'feature' => $request->input('feature'),
        'prix' => $request->input('prix'),
        'categorie_id' => $request->input('categorie_id'),
    ]);
    
    // Redirection avec message de succès
    return redirect()->route('produit.index')->with('success', 'Produit mis à jour avec succès !');
}
    
    /**
     * Remove the specified resource from storage.
     */
   
public function destroy(Produit $produit)
{

    // Supprimer le produit de la base de données
    $produit->delete();

    // Redirection avec message de succès
    return redirect()->route('produit.index')->with('success', 'Produit supprimé avec succès !');
}
    

}
