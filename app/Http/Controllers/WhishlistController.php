<?php
namespace App\Http\Controllers;

use Cart;
use App\Models\Whishlist;
use App\Models\Produit;
use Illuminate\Http\Request;

class WhishlistController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    /**
     * Show the form for creating a new resource.
     */
    public function index()
    {
        return view('front/pages/wishlist');
    }

    public function create()
    {
        //
    }

    // public function add(Request $request)
    // {
    //     $request->validate([
    //         'produit_id' => 'required|exists:produits,id',
    //     ]);

    //     Wishlist::create([
    //         'user_id' => auth()->id(),
    //         'produit_id' => $request->produit_id,
    //     ]);

    //     return response()->json(['message' => 'Produit ajouté à la liste de souhaits!']);
    // }

    
    public function add_to_wishlist(Request $request) {
        // Validation des données de la requête
        $request->validate([
            'id' => 'required|exists:produits,id',
            'quantity' => 'required|integer|min:1',
        ]);
    
        // Récupération du produit par ID
        $produit = Produit::findOrFail($request->id);
    
        // Vérifie si le produit est déjà dans la wishlist
        $wishlistItem = Cart::session('wishlist')->get($produit->id);
        $images = explode(',', $produit->image); 
        if ($wishlistItem) {
            // Si le produit est déjà dans la wishlist, on peut mettre à jour la quantité
            Cart::session('wishlist')->update($produit->id, [
                'quantity' => $wishlistItem->quantity + $request->quantity
            ]);
        } else {
            // Ajout du produit à la wishlist
            Cart::session('wishlist')->add([
                'id' => $produit->id,
                'name' => $produit->nom,
                'price' => $produit->prix,
                'quantity' => $request->quantity,
                'attributes' => array('images' => $images),
                'associatedModel' => $produit
            ]);
        }
    
        // Optionnel : afficher un message de succès
        session()->flash('success', 'Produit ajouté à la wishlist !');
    
        return redirect()->back();
    }

    public function remove(Request $request, $id)
{
    // Supprimez l'article du panier en utilisant l'ID
    Cart::session(auth()->id())->remove($id);

    // Redirigez avec un message de succès
    return redirect()->back()->with('success', 'Produit supprimé de votre liste de souhaits.');
}
    
        
    public function vider_wishlist(Request $request) {
        // Vider la wishlist
        Cart::session('wishlist')->clear();
    
        // Afficher un message de succès
        session()->flash('success', 'La wishlist a été vidée !');
    
        return redirect()->back();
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
    public function show(Whishlist $whishlist)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Whishlist $whishlist)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Whishlist $whishlist)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Whishlist $whishlist)
    {
        //
    }
}
