<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Commande;
use App\Models\Categorie;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function home()
    {
        $commandesCount = Commande::count();
        $categoriesCount = Categorie::count();
        $revenues = Commande::sum('amount');
        $produitsCount = Produit::count();
        return view('dashbord/index', compact('commandesCount', 'produitsCount', 'revenues', 'categoriesCount'));
     }
     public function index()
     {
        $admins=User::All();
        return view('dashbord/pages/admins/index', compact('admins'));
 
     }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $admins=Admin::All();
        return view('dashbord/pages/admins/create', compact('admins'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $ramdomString = Str::random(10);
        $request->validate([
            'email'=> 'required|email|unique:users',
            'username'=> 'required|string',
        ]);
        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>$ramdomString,
        ]);
        session()->flash('success', "Nouveau Administrateur ajouter avec succès");
        Mail::to($request->email)->send(new Contact($ramdomString));
        return redirect()->route('admins');
    }
    
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Récupère l'administrateur par ID
        $admin = Admin::findOrFail($id);

        // Passe l'administrateur à la vue
        return view('admin.show', compact('admin'));
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        return view('admin/pages/admins/edit', compact('admin'));
    
    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Admin $admin)
    {
        $ramdomString = Str::random(10);
        $admin->update([
            "name" => $request-> name,
            "email"=> $request-> email,
            "password"=>$ramdomString ,
        ]);
        session()->flash('warning', "Modification effectuée avec succés");
        return redirect()->route('admins');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
         $admin -> delete();
         session()->flash('danger', "L'administrateur a été bien supprimé");
         return redirect()->route('admins.index');
    }
}
