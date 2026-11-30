<?php

namespace App\Http\Controllers;

use App\Models\RestaurantSetting;
use App\Models\AdminActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class AdminRestaurantSettingsController extends Controller
{
    public function edit()
    {
        $settings = RestaurantSetting::current();

        return view('admin.configuracion', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'whatsapp_number' => ['nullable', 'string', 'regex:/^\+?[0-9 ()-]{8,25}$/'],
            'address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'delivery_rate_per_km' => ['required', 'numeric', 'min:0', 'max:9999.99'],
            'yape_phone' => ['nullable', 'string', 'max:25'],
            'yape_recipient' => ['nullable', 'string', 'max:100'],
            'accepting_orders' => ['nullable', 'boolean'],
            'allow_scheduled_orders' => ['nullable', 'boolean'],
            'estimated_prep_minutes' => ['sometimes', 'required', 'integer', 'min:5', 'max:240'],
            'max_delivery_km' => ['nullable', 'numeric', 'gt:0', 'max:500'],
            'opening_hours_enabled' => ['nullable', 'boolean'],
            'opening_hours' => ['nullable', 'array'],
            'opening_hours.*.enabled' => ['nullable', 'boolean'],
            'opening_hours.*.opens' => ['nullable', 'date_format:H:i'],
            'opening_hours.*.closes' => ['nullable', 'date_format:H:i', 'after:opening_hours.*.opens'],
            'loyalty_enabled' => ['nullable', 'boolean'],
            'loyalty_points_per_amount' => ['sometimes', 'required', 'integer', 'min:1', 'max:1000'],
            'loyalty_amount_step' => ['sometimes', 'required', 'numeric', 'gt:0', 'max:10000'],
            'loyalty_redeem_points' => ['sometimes', 'required', 'integer', 'min:1', 'max:100000'],
            'loyalty_redeem_amount' => ['sometimes', 'required', 'numeric', 'gt:0', 'max:10000'],
            'yape_qr' => [
                'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
                'dimensions:max_width=5000,max_height=5000',
            ],
        ]);

        if ((($data['latitude'] ?? null) === null) !== (($data['longitude'] ?? null) === null)) {
            throw ValidationException::withMessages([
                'latitude' => 'Ingresa juntas la latitud y la longitud, o deja ambas vacías.',
            ]);
        }

        $anterior = RestaurantSetting::current()['yape_qr_image'] ?? null;
        $settingsActuales = RestaurantSetting::current();
        $nuevoQr = null;

        if ($request->hasFile('yape_qr')) {
            $nuevoQr = $request->file('yape_qr')->store('images/yape', 'public');

            if ($nuevoQr === false) {
                throw new RuntimeException('No se pudo guardar el código QR del restaurante.');
            }
        }

        $valores = [
            'whatsapp_number' => preg_replace('/\D+/', '', (string) ($data['whatsapp_number'] ?? '')),
            'address' => trim((string) ($data['address'] ?? '')),
            'latitude' => ($data['latitude'] ?? null) === null ? null : (string) $data['latitude'],
            'longitude' => ($data['longitude'] ?? null) === null ? null : (string) $data['longitude'],
            'delivery_rate_per_km' => (string) $data['delivery_rate_per_km'],
            'yape_phone' => trim((string) ($data['yape_phone'] ?? '')),
            'yape_recipient' => trim((string) ($data['yape_recipient'] ?? '')),
            'accepting_orders' => array_key_exists('accepting_orders', $data)
                ? ($request->boolean('accepting_orders') ? '1' : '0')
                : ($settingsActuales['accepting_orders'] ? '1' : '0'),
            'allow_scheduled_orders' => array_key_exists('allow_scheduled_orders', $data)
                ? ($request->boolean('allow_scheduled_orders') ? '1' : '0')
                : ($settingsActuales['allow_scheduled_orders'] ? '1' : '0'),
            'estimated_prep_minutes' => (string) ($data['estimated_prep_minutes'] ?? $settingsActuales['estimated_prep_minutes']),
            'max_delivery_km' => isset($data['max_delivery_km']) ? (string) $data['max_delivery_km'] : '',
            'opening_hours_enabled' => array_key_exists('opening_hours_enabled', $data)
                ? ($request->boolean('opening_hours_enabled') ? '1' : '0')
                : ($settingsActuales['opening_hours_enabled'] ? '1' : '0'),
            'opening_hours' => isset($data['opening_hours'])
                ? json_encode($data['opening_hours'], JSON_THROW_ON_ERROR)
                : json_encode($settingsActuales['opening_hours'], JSON_THROW_ON_ERROR),
            'loyalty_enabled' => array_key_exists('loyalty_enabled', $data)
                ? ($request->boolean('loyalty_enabled') ? '1' : '0')
                : ($settingsActuales['loyalty_enabled'] ? '1' : '0'),
            'loyalty_points_per_amount' => (string) ($data['loyalty_points_per_amount'] ?? $settingsActuales['loyalty_points_per_amount']),
            'loyalty_amount_step' => (string) ($data['loyalty_amount_step'] ?? $settingsActuales['loyalty_amount_step']),
            'loyalty_redeem_points' => (string) ($data['loyalty_redeem_points'] ?? $settingsActuales['loyalty_redeem_points']),
            'loyalty_redeem_amount' => (string) ($data['loyalty_redeem_amount'] ?? $settingsActuales['loyalty_redeem_amount']),
        ];

        if ($nuevoQr !== null) {
            $valores['yape_qr_image'] = $nuevoQr;
        } elseif ($request->boolean('remove_yape_qr')) {
            $valores['yape_qr_image'] = '';
        }

        $guardado = false;

        try {
            DB::transaction(function () use ($valores) {
                foreach ($valores as $key => $value) {
                    RestaurantSetting::updateOrCreate(['key' => $key], ['value' => $value]);
                }
            });
            $guardado = true;
        } finally {
            if (! $guardado && $nuevoQr !== null) {
                Storage::disk('public')->delete($nuevoQr);
            }
        }

        $qrRemovido = $request->boolean('remove_yape_qr') && $nuevoQr === null;
        if (($nuevoQr !== null || $qrRemovido)
            && $anterior
            && str_starts_with($anterior, 'images/yape/')
            && $anterior !== $nuevoQr) {
            Storage::disk('public')->delete($anterior);
        }

        AdminActivityLog::record('restaurante.configuracion_actualizada', null, [
            'accepting_orders' => $valores['accepting_orders'],
            'allow_scheduled_orders' => $valores['allow_scheduled_orders'],
        ]);

        return back()->with('success', 'La configuración del restaurante se actualizó correctamente.');
    }
}
