<?php

namespace App\Http\Controllers;

use App\Models\DeliveryZone;
use App\Models\RestaurantSetting;

class UbicacionController extends Controller
{
    public function index()
    {
        $restaurante = RestaurantSetting::current();
        $tieneCoordenadas = is_numeric($restaurante['latitude'])
            && is_numeric($restaurante['longitude'])
            && $restaurante['latitude'] >= -90 && $restaurante['latitude'] <= 90
            && $restaurante['longitude'] >= -180 && $restaurante['longitude'] <= 180;
        $mapaUrl = $tieneCoordenadas
            ? 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($restaurante['latitude'] . ',' . $restaurante['longitude'])
            : null;
        $horarios = [];
        $hayZonasDelivery = DeliveryZone::query()->where('active', true)->exists();
        if ($restaurante['opening_hours_enabled']) {
            foreach ([
                'mon' => 'Lunes',
                'tue' => 'Martes',
                'wed' => 'Miércoles',
                'thu' => 'Jueves',
                'fri' => 'Viernes',
                'sat' => 'Sábado',
                'sun' => 'Domingo',
            ] as $dia => $etiqueta) {
                $horario = $restaurante['opening_hours'][$dia] ?? [];
                $abierto = ! empty($horario['enabled']) && ! empty($horario['opens']) && ! empty($horario['closes']);
                $horarios[] = [
                    'dia' => $etiqueta,
                    'horario' => $abierto ? $horario['opens'] . ' – ' . $horario['closes'] : 'Cerrado',
                ];
            }
        }
        $whatsappNumber = preg_replace('/\D+/', '', (string) ($restaurante['whatsapp_number'] ?? ''));
        $whatsappUrl = $whatsappNumber !== ''
            ? 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode('Hola, quisiera consultar la ubicación y atención de Punto de Encuentro.')
            : null;

        return view('ubicacion', compact('restaurante', 'tieneCoordenadas', 'mapaUrl', 'horarios', 'whatsappUrl', 'hayZonasDelivery'));
    }
}
