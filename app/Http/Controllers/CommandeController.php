<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Produit;
use App\Models\User;
use Cart;
use App\Models\CommandeItem;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $commandes = Commande::all();
        return view('dashbord/pages/commandes/index', compact('commandes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function stor(Request $request)
{
    // Valider les données
    $request->validate([
        'prenom' => 'required|string',
        'nom' => 'required|string',
        'adresse' => 'required|string',
        'pays' => 'required|string',
        'ville' => 'required|string',
        'phone' => 'required|string',
    ]);

    // Créer la commande
    $commande = Commande::create([
        'transaction' => $request->input('prenom'),
        'prenom' => $request->input('prenom'),
        'nom' => $request->input('nom'),
        'adresse' => $request->input('adresse'),
        'pays' => $request->input('pays'),
        'ville' => $request->input('ville'),
        'phone' => $request->input('phone'),
        'amount' => $request->input('amount'),
    ]);

    // Ajouter les articles de la commande
    foreach ($content as $item) {
        OrderItem::create([
            'commande_id' => $order->id,
            'name' => $item->name,
            'size' => $item->attributes->size ?? null,
            'color' => $item->attributes->color ?? null,
            'quantity' => $item->quantity,
            'price' => $item->price,
        ]);
    }

    // Rediriger ou renvoyer une réponse
    return redirect()->route('order.success')->with('success', 'Commande enregistrée avec succès !');
}

public function store(Request $request)
    {
        //
    }
    

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $commande = Commande::with('produits')->findOrFail($id);
        $users = User::all();
        return view('dashbord/pages/commandes/detail', compact('commande', 'users'));
    }

    
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Commande $commande)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Commande $commande)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Commande $commande)
    {
        //
    }
}
