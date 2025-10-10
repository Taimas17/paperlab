<?php

namespace App\Http\Controllers\Shop;

use Cart;
use App\Models\Produit;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
class CartController extends Controller
{
    //
    
    public function add(Request $request, $id)
{
    // Validation de la quantité
    $request->validate([
        'quantity' => 'required|integer|min:1',
    ]);

    // Récupérer le produit par ID
    $produit = Produit::findOrFail($id); // Utiliser l'ID passé dans l'URL

    // Décoder les images si elles sont stockées sous forme de chaîne
    $images = explode(',', $produit->image);

    // Ajouter au panier
    Cart::add([
        'id' => $produit->id, 
        'name' => $produit->nom,
        'price' => $produit->prix,
        'quantity' => $request->quantity,
        'attributes' => ['images' => $images],
        'associatedModel' => $produit
    ]);

    return redirect(route('cart_index'))->with('success', "Le produit a été ajouté avec succès");
}
    

    
    public function index() {
        // Récupérer le contenu du panier
        $cartItems = Cart::getContent();
    
        foreach ($cartItems as $item) {
            // Vérifier si l'image est définie et assignée directement
            if (isset($item->associatedModel->image)) {
                // Pas besoin de json_decode si l'image est déjà dans le bon format
                $item->associatedModel->image = $item->associatedModel->image; // Utilisez-le directement
            }
        }
    
        // Retourner la vue avec les éléments du panier
        return view('front.pages.panier', compact('cartItems'));
    }
    
     
    public function addquantity($produitId, Request $request) {
        $quantity = $request->input('quantity', 1); // Par défaut à 1 si non spécifié
    
        // Mettre à jour la quantité de l'article dans le panier
        Cart::update($produitId, [
            'quantity' => $quantity
        ]);
        
        // Recalculer le sous-total et le total
        $subtotal = Cart::getSubTotal();
        $total = Cart::getTotal();
        
        return response()->json([
            'subtotal' => $subtotal,
            'total' => $total,
        ]);
    } 
    
    public function removequantity($produitId)
{
    // Logique pour diminuer la quantité
    $item = Cart::get($produitId);
    if ($item && $item->quantity > 1) {
        Cart::update($produitId, [
            'quantity' => $item->quantity - 1
        ]);
    }

    // Recalculer le sous-total et le total
    $subtotal = Cart::getSubTotal();
    $total = Cart::getTotal();
    
    return response()->json([
        'subtotal' => $subtotal,
        'total' => $total,
    ]);
}

    
    public function clear()
    {
        Cart::clear(); 
        return redirect()->route('cart_index')->with('success', 'Votre panier a été vidé avec succès.');
    }


    
    

public function remove($id) {
    // Suppression d'un article du panier
    Cart::remove($id);
    
    return redirect()->route('cart_index')->with('success', 'Article supprimé du panier.');
}
public function recap()
{
    $content = Cart::getContent();
    $shippingInfo = request()->session()->get('shipping_info'); // Ajustez selon la façon dont vous stockez ces informations

    return view('front/pages/recap', compact('content'));
}


}
