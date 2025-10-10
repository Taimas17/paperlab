<?php

namespace App\Http\Controllers;

use Cart;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use App\Models\Commande;
use Illuminate\Http\Request;

class TransactionController extends Controller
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
    // Validation des données
    $validatedData = $request->validate([
        'prenom' => 'required|string|max:255',
        'nom' => 'required|string|max:255',
        'adresse' => 'required|string|max:255',
        'pays' => 'required|string|max:255',
        'ville' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        // Ajoutez d'autres validations si nécessaire
    ]);

    // Vous pouvez sauvegarder les informations de livraison dans la session ou la base de données
    session()->put('delivery_info', $validatedData);

    // Rediriger vers la route récapitulative
    return redirect()->route('conflivrecap');
}

public function conflivrecap(Request $request)
{
    // Récupérer les données de livraison depuis la session
    $deliveryInfo = $request->session()->get('delivery_info'); // Assurez-vous que c'est le bon nom de session
    $content = Cart::getContent(); // Récupérer le contenu du panier

    // Passer les données à la vue
    return view('front.pages.conflivrecap', compact('deliveryInfo', 'content'));
}

public function confirm(Request $request)
{
    // Récupérer les informations de livraison de la session
    $deliveryInfo = session('delivery_info');

    // Vérifier si les informations de livraison existent
    if (!$deliveryInfo) {
        return redirect()->route('livre.recap')->with('error', 'Aucune information de livraison trouvée.');
    }

    // Créer une nouvelle commande
    $commande = new Commande();
    $commande->prenom = $deliveryInfo['prenom'];
    $commande->nom = $deliveryInfo['nom'];
    $commande->adresse = $deliveryInfo['adresse'];
    $commande->pays = $deliveryInfo['pays'];
    $commande->ville = $deliveryInfo['ville'];
    $commande->phone = $deliveryInfo['phone'];
    $commande->amount = Cart::getTotal(); // Montant total du panier


   // Pas besoin de transaction_id si vous ne l'avez pas
   if ($request->has('transaction_id')) {
    $commande->transaction_id = $request['transaction_id'];
    }

    // Si l'utilisateur est connecté, enregistrez les informations de l'utilisateur
    if (auth()->check()) {
        $user = auth()->user();
        $commande->user_id = $user->id;
        $commande->user_name = $user->name;
        $commande->user_email = $user->email;
    }

    // Sauvegarder la commande
    $commande->save();

    // Récupérer les articles du panier et les associer à la commande
    foreach (Cart::getContent() as $item) {
        DB::table('commande_produit')->insert([
            'commande_id' => $commande->id,
            'produit_id' => $item->id,
            'qty' => $item->quantity,
            'price' => $item->price,
        ]);
    }

    // Vider le panier
    Cart::clear();

    // Rediriger vers une page de confirmation
    return redirect()->route('merci')->with('success', 'Votre commande a été confirmée avec succès !');
}



    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        //
    }
}
