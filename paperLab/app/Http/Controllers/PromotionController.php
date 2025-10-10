<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;


class PromotionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $promotions = Promotion::all();
        return view('dashbord/pages/promotions/index', compact('promotions'));
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produits = Produit::all(); // Récupère tous les produits
        return view('dashbord/pages/promotions/create', compact('produits'));
    }
    
    /**
     * Store a newly created resource in storage.
     */
    
    
     public function store(Request $request)
     {
         // Valider les données envoyées par le formulaire
         $validator = Validator::make($request->all(), [
             'description' => 'required|string|max:255',
             'code_promo' => 'required|string|max:50|unique:promotions,code_promo', // Assurez-vous que le code promo est unique
             'purcent' => 'required|numeric|min:0|max:100', // pourcentage entre 0 et 100
             'date_deb' => 'required|date|after_or_equal:today', // Date de début, doit être aujourd'hui ou après
             'date_fin' => 'required|date|after:date_deb', // Date de fin, doit être après la date de début
             'produit_id' => 'required|exists:produits,id', // Assurez-vous que le produit sélectionné existe
         ]);
     
         if ($validator->fails()) {
             return redirect()->back()->withErrors($validator)->withInput();
         }
     
         // Créer une nouvelle instance de la promotion
         $promotion = new Promotion();
         $promotion->description = $request->input('description');
         $promotion->code_promo = $request->input('code_promo');
         $promotion->purcent = $request->input('purcent');
         $promotion->date_deb = Carbon::parse($request->input('date_deb')); // Convertir en Carbon
         $promotion->date_fin = Carbon::parse($request->input('date_fin')); // Convertir en Carbon
         $promotion->produit_id = $request->input('produit_id'); // Enregistrer l'ID du produit sélectionné
         $promotion->save();
     
         // Rediriger l'utilisateur avec un message de succès
         return redirect()->route('promotion.index')->with('success', 'La promotion a été ajoutée avec succès.');
     }
    
    /**
     * Display the specified resource.
     */
    public function show(Promotion $promotion)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    
public function edit($id)
{
    // Trouver la promotion par son ID ou lancer une exception si non trouvée
    $promotion = Promotion::findOrFail($id);

    // Retourner la vue d'édition avec les données de la promotion
    return view('dashbord/pages/promotions/edit', compact('promotion'));
}

    /**
     * Update the specified resource in storage.
     */
   
public function update(Request $request, $id)
{
    // Trouver la promotion par son ID ou lancer une exception si non trouvée
    $promotion = Promotion::findOrFail($id);

    // Valider les données envoyées par le formulaire
    $validator = Validator::make($request->all(), [
        'description' => 'required|string|max:255',
        'code_promo' => 'required|string|max:50|unique:promotions,code_promo,' . $promotion->id, // Vérifie l'unicité sauf pour la promotion en cours
        'purcent' => 'required|numeric|min:0|max:100',
        'date_deb' => 'required|date|after_or_equal:today',
        'date_fin' => 'required|date|after:date_deb',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // Mettre à jour les données de la promotion
    $promotion->description = $request->input('description');
    $promotion->code_promo = $request->input('code_promo');
    $promotion->purcent = $request->input('purcent');
    $promotion->date_deb = Carbon::parse($request->input('date_deb')); // Convertir en Carbon
    $promotion->date_fin = Carbon::parse($request->input('date_fin')); // Convertir en Carbon
    $promotion->save();

    // Rediriger l'utilisateur avec un message de succès
    return redirect()->route('promotion.index')->with('success', 'La promotion a été mise à jour avec succès.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Promotion $promotion)
    {
        $promotion->delete();
        
        // Redirection avec message de succès
        return redirect()->route('promotion.index')->with('success', 'La promotion a été supprimé avec succès !');
    }
}
