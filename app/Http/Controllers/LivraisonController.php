<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Mail\CommandeNotification;
use App\Models\Livraison;
use App\Models\Commande;
use App\Models\CommandeItem;
use Illuminate\Http\Request;
use Cart;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class LivraisonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        // Validation
        $validateData = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'pays' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'amount' => 'required|string|max:15',
            // 'coupon_code' => 'nullable|string|max:255',
        ]);
    
        // Stockage des données dans la session
        $request->session()->put('commandeData', $validateData);
    
        // Redirection vers la vue de récapitulatif
        return redirect()->route('confrecap');
    }
    
    public function confrecap(Request $request)
    {
        $data = $request->session()->get('commandeData');
        $content = Cart::getContent();
        
        return view('front/pages/confrecap', compact('data', 'content'));

    }

    public function donnee(Request $request)
    {
        
        // Créer une nouvelle commande
        $data = Session::get('commandeData');
        $commande = new Commande();
        $commande->prenom = $data['prenom'];
        $commande->nom = $data['nom'];
        $commande->adresse = $data['adresse'];
        $commande->pays = $data['pays'];
        $commande->ville = $data['ville'];
        $commande->phone = $data['phone'];
        $commande->amount = $data['amount'];
        $commande->transaction_id= $request['transaction_id'];        
        
        if (auth()->check()) {
            $user = auth()->user();
            $commande->user_id = $user->id;
            $commande->user_name = $user->name; // Assurez-vous que cette colonne existe dans votre table 'commandes'
            $commande->user_email = $user->email; // Assurez-vous que cette colonne existe aussi
        }
        $commande->save();

        
        // Récupérer les articles du panier et les associer à la commande
        foreach (Cart::getContent() as $item) {
            DB::table('commande_produit')->insert([
                'commande_id' => $commande->id,
                'produit_id' => $item->id,
                'qty' => $item->quantity,
                'price' => $item->price,
                // Inclure d'autres attributs si nécessaire
                // 'size' => $item->attributes->size ?? null,
                // 'color' => $item->attributes->color ?? null,
            ]);
        }
        
        Cart::clear();

        $items = DB::table('commande_produit')
        ->where('commande_id', $commande->id)
        ->join('produits', 'produits.id', '=', 'commande_produit.produit_id')
        ->select('produits.*', 'commande_produit.qty', 'commande_produit.price')
        ->get();

        Mail::to('user@gmail.com')->send(new CommandeNotification($commande,  $items));

        return redirect()->route('merci')->with('success', 'Commande créée avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Livraison $livraison)
    {
       
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Livraison $livraison)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Livraison $livraison)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Livraison $livraison)
    {
        //
    }
}
