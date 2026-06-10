<?php

namespace App\Providers;

use Filament\Facades\Filament;
use App\Models\Order;
use App\Observers\OrderObserver;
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
        Filament::serving(function () {
        // Mengubah atau menghapus brand
        Filament::registerRenderHook(
            'panels::footer',
            fn (): string => '', // Ini akan mengosongkan area footer
        );
    });

    Order::observe(OrderObserver::class);

    }
}
