<?php

namespace App\Providers;

use App\Models\RestaurantSetting;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer(['layout', 'menu'], function ($view) {
            try {
                $restaurant = RestaurantSetting::current();
                $todayHours = null;

                if (! empty($restaurant['opening_hours_enabled'])) {
                    $hours = $restaurant['opening_hours'][strtolower(now()->format('D'))] ?? [];
                    $todayHours = ! empty($hours['enabled']) && ! empty($hours['opens']) && ! empty($hours['closes'])
                        ? $hours['opens'] . ' – ' . $hours['closes']
                        : 'Cerrado hoy';
                }

                $view->with([
                    'restaurantWhatsappNumber' => preg_replace('/\D+/', '', (string) ($restaurant['whatsapp_number'] ?? '')),
                    'restaurantAddress' => trim((string) ($restaurant['address'] ?? '')),
                    'restaurantTodayHours' => $todayHours,
                ]);
            } catch (Throwable $e) {
                $view->with([
                    'restaurantWhatsappNumber' => '',
                    'restaurantAddress' => '',
                    'restaurantTodayHours' => null,
                ]);
            }
        });
    }
}