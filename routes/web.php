<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\VedetteController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LivraisonController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\WhishlistController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Shop\CartController;



Route::get('/', function () { return redirect()-> route('accueil');});

Route::get('/dashboard', function () {return view('dashboard');})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profileZ', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profileA', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profileV', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__.'/auth.php';



Route::get('/front/index',[FrontController::class,'index'])->name('accueil');
Route::get('dashbord/index',[AdminController::class,'home'])->middleware(['auth'])->name('home');

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('register/store', [RegisteredUserController::class, 'store'])->name('register.store');
Route::get('login-recap', [AuthenticatedSessionController::class, 'creat'])->name('login-recap');
Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('login/stor', [AuthenticatedSessionController::class, 'stor'])->name('login.stor');
Route::post('login/stor', [AuthenticatedSessionController::class, 'stor'])->name('login.sto');
Route::post('login/store', [AuthenticatedSessionController::class, 'store'])->name('login.store');
Route::get('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Route::get('/panier/add','Shop\CartController@add')->name('cart_add');
// Route::get('/panier','Shop\CartController@index')->name('cart_index');

Route::post('/panier/add{id}', [CartController::class, 'add'])->name('cart_add');
Route::get('/panier', [CartController::class, 'index'])->name('cart_index');
Route::post('/panier/update', [CartController::class, 'update'])->name('cart_update');
Route::get('/panier/remove/{id}', [CartController::class, 'remove'])->name('cart_remove');
Route::get('addquantity/{produitId}', [CartController::class, 'addquantity'])->name('addquantity');
Route::get('removequantity/{produitId}', [CartController::class, 'removequantity'])->name('removequantity');
Route::post('/panier/vider', [CartController::class, 'clear'])->name('cart_clear');

Route::post('wishlist/add', [WhishlistController::class, 'add_to_wishlist'])->name('wishlist.add');
Route::get('front/pages/wishlist', [WhishlistController::class, 'index'])->name('wishlist.index');
Route::post('front/pages/vider-wishlist', [WhishlistController::class, 'vider_wishlist'])->name('viderWishlist');
Route::get('front/pages/remove/{id}', [WhishlistController::class, 'remove'])->name('wishlist.remove');



Route::get('/recap', function () {
    
    if (!auth()->check()) {
        $content= Cart::getContent();
        return view('auth.login-recap', compact('content')); // Affiche la vue si l'utilisateur n'est pas authentifié
    }
    
    $content= Cart::getContent();
    
    // Logique pour les utilisateurs authentifiés
    return view('front.pages.recap', compact('content')); // Affiche la vue pour les utilisateurs authentifiés
})->name('recap');

Route::get('/livrecap', function () {
    
    if (!auth()->check()) {
        $content = Cart::getContent();
        return view('auth.login-livrecap', compact('content')); // Affiche la vue si l'utilisateur n'est pas authentifié
    }
    
    $content = Cart::getContent();
    
    // Logique pour les utilisateurs authentifiés
    return view('front.pages.livrecap', compact('content')); // Affiche la vue pour les utilisateurs authentifiés
})->name('livrecap');

Route::post('livrecap/store', [TransactionController::class, 'store'])->name('transaction.store');
Route::get('front/pages/conflivrecap', [TransactionController::class, 'conflivrecap'])->name('conflivrecap');
Route::post('front/pages/confirm', [TransactionController::class, 'confirm'])->name('confirm');
Route::get('/merci', function () {
    return view('front.pages.merci')->with('success', 'Votre commande a été bien enregistrée !');
})->name('merci');


Route::post('recap/store', [LivraisonController::class, 'store'])->name('livraison.store');
Route::get('front/pages/confrecap', [LivraisonController::class, 'confrecap'])->name('confrecap');
Route::get('front/pages/donnee', [LivraisonController::class, 'donnee'])->name('donnee');

Route::get('front/pages/produit', [FrontController::class, 'produit'])->name('produit');
Route::get('front/pages/produits/detail/{produit}', [ProduitController::class, 'show'])->name('details');
Route::get('front/pages/about', [FrontController::class, 'about'])->name('about');
Route::get('front/pages/contacts/index', [FrontController::class, 'contact'])->name('contact');
Route::post('front/pages/contacts/store', [ContactController::class, 'store'])->name('contact.store');
Route::get('front/pages/produits/detail/{vedette}', [FrontController::class, 'show'])->name('detail');
Route::get('front/pages/produits/detaille/{category}', [CategorieController::class, 'show'])->name('detaille');

Route::get('dashbord/pages/admins/index', [AdminController::class, 'index'])->name( 'admins' ); 
Route::get('dashbord/pages/admins/create', [AdminController::class, 'create'])->name( 'admins.create' ); 
Route::post('dashbord/pages/admins/store', [AdminController::class, 'store'])->name( 'admins.store' ); 
Route::get('dashbord/pages/admins/edit/{admin}', [AdminController::class, 'edit'])->name( 'admin.edit' ); 
Route::put('dashbord/pages/admins/update/{admin}', [AdminController::class, 'update'])->name( 'admins.update' ); 
Route::get('dashbord/pages/admins/destroy/{admin}', [AdminController::class, 'destroy'])->name( 'admins.destroy' );
Route::get('dashbord/pages/admins/show/{admin}', [AdminController::class, 'show'])->name( 'admin.show' );

Route::get('dashbord/pages/categories/index', [CategorieController::class, 'index'])->name( 'categorie.index' ); 
Route::get('dashbord/pages/categories/create', [CategorieController::class, 'create'])->name( 'categorie.create' );
Route::post('dashbord/pages/categories/store', [CategorieController::class, 'store'])->name( 'categorie.store' );
Route::get('dashbord/pages/categories/edit/{id}', [CategorieController::class,'edit'])->name( 'categorie.edit' );
Route::put('dashbord/pages/categories/update/{id}', [CategorieController::class,'update'])->name( 'categorie.update' );
Route::delete('dashbord/pages/categories/destroy/{categorie}', [CategorieController::class,'destroy'])->name( 'categorie.destroy' );
Route::get('dashbord/pages/categories/show/{categorie}', [CategorieController::class,'show'])->name( 'categorie.show' );

Route::get('dashbord/pages/promotions/index', [PromotionController::class, 'index'])->name( 'promotion.index' ); 
Route::get('dashbord/pages/promotions/create', [PromotionController::class, 'create'])->name( 'promotion.create' );
Route::post('dashbord/pages/promotions/store', [PromotionController::class, 'store'])->name( 'promotion.store' );
Route::get('dashbord/pages/promotions/edit/{id}', [PromotionController::class, 'edit'])->name( 'promotion.edit' );
Route::put('dashbord/pages/promotions/update/{id}', [PromotionController::class, 'update'])->name( 'promotion.update' );
Route::delete('dashbord/pages/promotions/destroy/{promotion}', [PromotionController::class,'destroy'])->name( 'promotion.destroy' );

Route::get('dashbord/pages/produits/index', [ProduitController::class, 'index'])->name('produit.index');
Route::get('dashbord/pages/produits/create', [ProduitController::class,'create'])->name('produit.create');
Route::post('dashbord/pages/produits', [ProduitController::class,'store'])->name('produit.store');
Route::get('dashbord/pages/produits/edit/{id}', [ProduitController::class,'edit'])->name('produit.edit');
Route::put('dashbord/pages/produits/update/{id}', [ProduitController::class,'update'])->name('produit.update');
Route::delete('dashbord/pages/produits/destroy/{produit}', [ProduitController::class,'destroy'])->name('produit.destroy');


Route::get('dashbord/pages/vedettes/index', [VedetteController::class, 'index'])->name('vedette.index');
Route::get('dashbord/pages/vedettes/create', [VedetteController::class,'create'])->name('vedette.create');
Route::post('dashbord/pages/vedettes', [VedetteController::class,'store'])->name('vedette.store');
Route::get('dashbord/pages/vedettes/edit/{id}', [VedetteController::class,'edit'])->name('vedette.edit');
Route::put('dashbord/pages/vedettes/update/{id}', [VedetteController::class,'update'])->name('vedette.update');
Route::delete('dashbord/pages/vedettes/destroy/{vedette}', [VedetteController::class,'destroy'])->name('vedette.destroy');

Route::get('dashbord/pages/commandes/index', [CommandeController::class, 'index'])->name('commande.index');
Route::get('dashbord/pages/commandes/create', [CommandeController::class,'create'])->name('commande.create');
Route::post('dashbord/pages/commandes', [CommandeController::class,'store'])->name('commande.store');
Route::get('dashbord/pages/commandes/edit/{id}', [CommandeController::class,'edit'])->name('commandes.edit');
Route::put('dashbord/pages/commandes/update/{id}', [CommandeController::class,'update'])->name('commande.update');
Route::delete('dashbord/pages/commandes/destroy/{commande}', [CommandeController::class,'destroy'])->name('commandes.destroy');
Route::get('dashbord/pages/commandes/show/{commande}', [CommandeController::class,'show'])->name('commandes.show');

Route::get('dashbord/pages/clients/index', [ClientController::class, 'index'])->name('client.index');
Route::get('dashbord/pages/clients/profil/{id}', [ClientController::class, 'profil'])->name('client.profil');
Route::get('dashbord/pages/clients/{id}', [ClientController::class, 'destroy'])->name('client.destroy');





