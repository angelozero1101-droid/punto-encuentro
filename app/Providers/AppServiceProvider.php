<?php

namespace App\Providers;

use App\Models\RestaurantSetting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
if ($this->app->environment('production')) {
    \Illuminate\Support\Facades\URL::forceScheme('https');
}

        View::composer(['layout', 'menu'], function ($view) {
            $restaurant = RestaurantSetting::current();
            $todayHours = null;
            if ($restaurant['opening_hours_enabled']) {
                $hours = $restaurant['opening_hours'][strtolower(now()->format('D'))] ?? [];
                $todayHours = ! empty($hours['enabled']) && ! empty($hours['opens']) && ! empty($hours['closes'])
                    ? $hours['opens'] . ' – ' . $hours['closes']
                    : 'Cerrado hoy';
            }

            $view->with(
                [
                    'restaurantWhatsappNumber' => preg_replace('/\D+/', '', (string) ($restaurant['whatsapp_number'] ?? '')),
                    'restaurantAddress' => trim((string) ($restaurant['address'] ?? '')),
                    'restaurantTodayHours' => $todayHours,
                ]
            );
        });
    }
}
