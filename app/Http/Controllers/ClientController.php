<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Commande;
use App\Models\User;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $client = Client::all();
        $users = User::all();
        $commande = Commande::all();
        return view('dashbord/pages/clients/index', compact('users', 'commande', 'client'));
    }
    public function profil($id)
    {
        $client = Client::all();
        $user = User::find($id);
        $commandes = $user->commandes()->with('produits')->get();
        $totales = Commande::sum('amount');
        $commande = Commande::all();
        return view('dashbord/pages/clients/profil', compact('user', 'commande', 'client', 'commandes', 'totales'));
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Client $client)
    {
        //
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = User::where('is_admin', false)->findOrFail($id);
        $user->delete();
        return redirect(route('client.index'))->with('success', 'Client supprimé avec succès !');
    
    }
}
