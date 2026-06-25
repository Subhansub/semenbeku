<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Cart;
use Illuminate\Support\Facades\View;
use App\Models\Notification;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    
public function boot(): void
{

    view()->composer('*', function ($view) {

        $notifCount = 0;

        if (Schema::hasTable('notifications')) {

            $notifCount = Notification::where(
                'is_read',
                false
            )->count();

        }

        // HITUNG CART
        $cartCount = \App\Models\CartItem::whereHas('cart', function ($q) {

            if(auth()->check()){

                // USER LOGIN
                $q->where('user_id', auth()->id());

            } else {

                // GUEST
                $q->where('session_id', session()->getId());

            }

        })->sum('qty');

        $view->with([
            'notifCount' => $notifCount,
            'cartCount'  => $cartCount,
        ]);

    });

}






    
}
