<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Cart;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }
    public function creat(): View
    {
        $content = Cart::getContent();     
        
        return view('auth.login-recap',compact('content'));
    }
    
    /**
     * Handle an incoming authentication request.
     */
    
    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
    
        // Vérifiez si le compte existe
        $compte = User::where('email', $credentials['email'])->first();
        if (!$compte) {
            return back()->with('danger', "Ce compte n'existe pas");
        }
    
        // Tentative d'authentification
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
    
            // Redirection selon l'email
            if ($credentials['email'] === 'admin@gmail.com') {
                return redirect()->route('home'); // Remplacez 'dashboard' par le nom de votre route pour le tableau de bord
            }
    
            return redirect()->route('accueil'); 
        }
    
        return back()->with('danger', 'Mot de passe incorrect!');
    }
    public function stor(LoginRequest $request): RedirectResponse
    {        
        $content = Cart::getContent();     
        $credentials = $request->only('email', 'password');
    
        // Vérifiez si le compte existe
        $compte = User::where('email', $credentials['email'])->first();
        if (!$compte) {
            return back()->with('danger', "Ce compte n'existe pas");
        }
    
        // Tentative d'authentification
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
    
            // Redirection selon l'email
           
            session([
                'content' => $content
            ]);
    
            return redirect()->route('recap'); 
        }
    
        return back()->with('danger', 'Mot de passe incorrect!');
    }
    public function sto(LoginRequest $request): RedirectResponse
    {        
        $content = Cart::getContent();     
        $credentials = $request->only('email', 'password');
    
        // Vérifiez si le compte existe
        $compte = User::where('email', $credentials['email'])->first();
        if (!$compte) {
            return back()->with('danger', "Ce compte n'existe pas");
        }
    
        // Tentative d'authentification
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
    
            // Redirection selon l'email
           
            session([
                'content' => $content
            ]);
    
            return redirect()->route('livrecap'); 
        }
    
        return back()->with('danger', 'Mot de passe incorrect!');
    }
    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth()->logout();

        
        return redirect(Route('login', absolute: false));    }
}
