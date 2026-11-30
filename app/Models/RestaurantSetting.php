<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class RestaurantSetting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    public static function current(): array
    {
        $settings = config('services.restaurant', []);

        if (! Schema::hasTable('restaurant_settings')) {
            return $settings;
        }

        $stored = static::query()->pluck('value', 'key');

        foreach ([
            'whatsapp_number',
            'address',
            'latitude',
            'longitude',
            'delivery_rate_per_km',
            'yape_qr_image',
            'yape_phone',
            'yape_recipient',
            'accepting_orders',
            'allow_scheduled_orders',
            'estimated_prep_minutes',
            'max_delivery_km',
            'opening_hours_enabled',
            'opening_hours',
            'loyalty_enabled',
            'loyalty_points_per_amount',
            'loyalty_amount_step',
            'loyalty_redeem_points',
            'loyalty_redeem_amount',
        ] as $key) {
            if ($stored->has($key)) {
                $settings[$key] = $stored->get($key);
            }
        }

        foreach (['latitude', 'longitude'] as $coordinate) {
            $settings[$coordinate] = is_numeric($settings[$coordinate] ?? null)
                ? (float) $settings[$coordinate]
                : null;
        }

        $settings['delivery_rate_per_km'] = (float) ($settings['delivery_rate_per_km'] ?? 0);
        $settings['accepting_orders'] = filter_var($settings['accepting_orders'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $settings['allow_scheduled_orders'] = filter_var($settings['allow_scheduled_orders'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $settings['estimated_prep_minutes'] = max(5, (int) ($settings['estimated_prep_minutes'] ?? 30));
        $settings['max_delivery_km'] = is_numeric($settings['max_delivery_km'] ?? null)
            ? (float) $settings['max_delivery_km']
            : null;
        $settings['opening_hours_enabled'] = filter_var($settings['opening_hours_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $settings['opening_hours'] = json_decode((string) ($settings['opening_hours'] ?? ''), true) ?: [];
        $settings['loyalty_enabled'] = filter_var($settings['loyalty_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $settings['loyalty_points_per_amount'] = max(1, (int) ($settings['loyalty_points_per_amount'] ?? 1));
        $settings['loyalty_amount_step'] = max(1, (int) ($settings['loyalty_amount_step'] ?? 10));
        $settings['loyalty_redeem_points'] = max(1, (int) ($settings['loyalty_redeem_points'] ?? 100));
        $settings['loyalty_redeem_amount'] = max(0.01, (float) ($settings['loyalty_redeem_amount'] ?? 10));

        return $settings;
    }

    public static function openAt(\DateTimeInterface $date): bool
    {
        $settings = static::current();
        if (! $settings['opening_hours_enabled']) {
            return true;
        }

        $day = strtolower($date->format('D'));
        $hours = $settings['opening_hours'][$day] ?? null;
        if (! is_array($hours) || empty($hours['enabled']) || empty($hours['opens']) || empty($hours['closes'])) {
            return false;
        }

        $localTime = $date->format('H:i');

        return $localTime >= $hours['opens'] && $localTime < $hours['closes'];
    }
}
