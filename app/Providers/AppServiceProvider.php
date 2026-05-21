<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use App\Models\Cart;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Передаём количество товаров в корзине во все шаблоны
        View::composer('*', function ($view) {
            $cartCount = 0;
            if (Auth::check()) {
                $cart = Cart::where('user_id', Auth::id())->first();
                if ($cart) {
                    // Суммируем количество всех товаров в корзине
                    $cartCount = $cart->items()->sum('kol_vo');
                }
            }
            $view->with('cartCount', $cartCount);
        });
    }
}
