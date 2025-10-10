<?php

namespace App\Http\Controllers;

use App\Models\Vedette;
use Illuminate\Http\Request;

class VedetteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vedettes = Vedette::All();
        return view('dashbord/pages/vedettes/index', compact('vedettes')); 
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vedettes = Vedette::all();
        return view('dashbord/pages/vedettes/create', compact('vedettes')); 
        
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
            'prix' => 'required|numeric',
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
    
        // Créer un nouveau vedette avec les données fournies
        $vedette = vedette::create([
            'image' => $imageString, // Stocker les chemins comme une chaîne
            'nom' => $request->input('nom'),
            'description' => $request->input('description'),
            'prix' => $request->input('prix'),
        ]);
    
        // Rediriger avec un message de succès
        return redirect()->route('vedette.index')->with('success', 'vedette créé avec succès !');
    }
    /**
     * Display the specified resource.
     */
    public function show(Vedette $vedette)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $vedette = Vedette::findOrFail($id);

    // Récupérer la liste des catégories

    // Retourner la vue d'édition avec le vede$vedette et les catégories
    return view('dashbord/pages/vedettes/edit', [
        'vedette' => $vedette,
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
            'prix' => 'required|numeric', // Validation du prix
        ]);
        
        // Trouver le produit existant
        $vedette = vedette::findOrFail($id);
        
        // Traitement de l'image si elle est présente
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($vedette->image) {
                Storage::disk('public')->delete($vedette->image);
            }
            
            // Stocker la nouvelle image
            $imagePath = $request->file('image')->store('assets/images', 'public');
        } else {
            // Conserver l'ancienne image si aucune nouvelle image n'est téléchargée
            $imagePath = $vedette->image;
        }
        
        // Mettre à jour le vedette avec les nouvelles données
        $vedette->update([
            'image' => $imagePath,
            'nom' => $request->input('nom'),
            'description' => $request->input('description'),
            'feature' => $request->input('feature'),
            'prix' => $request->input('prix'),
            'categorie_id' => $request->input('categorie_id'),
        ]);
        
        // Redirection avec message de succès
        return redirect()->route('vedette.index')->with('success', 'vedette mis à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $vedette = Vedette::findOrFail($id);
    
        // Supprimer l'enregistrement
        $vedette->delete();
    
        // Rediriger avec un message de succès
        return redirect()->route('vedette.index')->with('success', 'Vedette supprimée avec succès.');
    
    }
}
