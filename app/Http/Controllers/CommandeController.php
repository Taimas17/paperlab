<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommandeController extends Controller
{
    public function index()
    {
        $commandes = Commande::latest()->get();

        return view('dashbord/pages/commandes/index', compact('commandes'));
    }

    public function show(Commande $commande)
    {
        $commande->load('produits');

        return view('dashbord/pages/commandes/detail', compact('commande'));
    }

    public function update(Request $request, Commande $commande)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Commande::STATUTS))]]);
        $commande->forceFill($data)->save();

        return redirect()->route('commandes.show', $commande)->with('success', 'Statut mis à jour.');
    }

    public function destroy(Commande $commande)
    {
        $commande->produits()->detach();
        $commande->delete();

        return redirect()->route('commande.index')->with('success', 'Commande supprimée.');
    }
}
