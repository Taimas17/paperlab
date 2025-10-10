<?php

namespace App\Http\Controllers;

use Cart;
use App\Models\Front;
use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Commande;
use App\Models\Vedette;
use App\Models\Promotion;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vedettes = Vedette::all();
        $promotions = Promotion::all();
        $produits = Produit::all();
        $categories = Categorie::all();
        return view('front.index', ['promotions' => $promotions], compact('vedettes', 'produits', 'categories'));
        
    }
    public function produit()
    {
        $produits = Produit::all();
        $categories = Categorie::all();
        return view('front.pages.produit', compact('produits','categories'));
        
    }
    public function detail()
    {
        $vedettes = Vedette::all();
        return view('front.pages.produits.detail', compact('vedettes'));
        
    }
    public function about()
    {
        return view('front.pages.about');
        
    }

    

    public function contact()
    {
        return view('front.pages.contacts.index');
        
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }
    public function confrecap()
    {
        $content = Cart::getContent();
        $commande= Commande::all();
        return view('front.pages..confrecap', compact('content', 'commande' ));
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
    public function show(string $id)
    {
        $vedette = Vedette::find($id);
        return view('front.pages.produits.detail', compact('vedette'));
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Front $front)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Front $front)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Front $front)
    {
        //
    }
}
