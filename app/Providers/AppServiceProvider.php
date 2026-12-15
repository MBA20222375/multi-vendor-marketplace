<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer('layouts.app', function ($view) {
            $count = 0;

            if (auth()->check()) {
                $count = (int) \App\Models\CartItem::query()
                    ->whereHas('cart', fn ($query) => $query->where('user_id', auth()->id()))
                    ->sum('quantity');
            }

            $view->with('cartCount', $count);
        });
    }
}
