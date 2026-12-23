<?php

namespace App\Providers;

use Darryldecode\Cart\Cart;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Les favoris ont leur propre panier : partager celui des achats les mélangeait
        $this->app->singleton('wishlist', fn ($app) => new Cart(
            $app['session'],
            $app['events'],
            'wishlist',
            'wishlist',
            config('shopping_cart'),
        ));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
