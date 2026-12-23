<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Categorie;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Support\Facades\Password;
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
        $revenues = Commande::whereIn('status', ['confirmee', 'expediee', 'livree'])->sum('amount');
        $produitsCount = Produit::count();
        return view('dashbord/index', compact('commandesCount', 'produitsCount', 'revenues', 'categoriesCount'));
     }
    public function index()
    {
        $admins = User::where('is_admin', true)->get();

        return view('dashbord/pages/admins/index', compact('admins'));
    }

    public function create()
    {
        return view('dashbord/pages/admins/create');
    }

    /**
     * Crée le compte puis envoie un lien pour que la personne choisisse son mot de passe.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
        ]);

        $admin = (new User)->forceFill($data + [
            'password' => Str::random(40),
            'is_admin' => true,
        ]);
        $admin->save();

        Password::sendResetLink(['email' => $admin->email]);

        return redirect()->route('admins')->with('success', 'Administrateur ajouté. Un lien lui a été envoyé pour choisir son mot de passe.');
    }

    public function destroy(Request $request, User $admin)
    {
        abort_unless($admin->is_admin, 404);

        if ($admin->is($request->user())) {
            return redirect()->route('admins')->with('danger', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $admin->delete();

        return redirect()->route('admins')->with('success', "L'administrateur a été supprimé.");
    }
}
