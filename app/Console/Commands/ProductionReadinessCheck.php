<?php

namespace App\Console\Commands;

use App\Models\RestaurantSetting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductionReadinessCheck extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:production-readiness';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check local configuration before publishing the restaurant app';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $checks = [];
        $add = function (bool $ready, string $label, string $detail = '') use (&$checks): void {
            $checks[] = ['ready' => $ready, 'label' => $label, 'detail' => $detail];
        };

        $add(app()->environment('production'), 'APP_ENV=production', 'Falta definir el entorno de producción.');
        $add(! config('app.debug'), 'APP_DEBUG desactivado', 'El modo debug no puede quedar activo.');
        $add(! empty(config('app.key')), 'APP_KEY configurada', 'Genera una clave antes de publicar.');
        $add(str_starts_with((string) config('app.url'), 'https://'), 'URL HTTPS', 'Configura el dominio público con HTTPS.');

        try {
            DB::connection()->getPdo();
            $add(true, 'Conexión a base de datos', 'La base de datos responde.');
        } catch (\Throwable $error) {
            $add(false, 'Conexión a base de datos', 'No se pudo conectar.');
        }

        $add((string) config('mail.default') !== 'log', 'Correo no usa el canal local', 'Configura un proveedor real antes de habilitar enlaces por correo.');

        $settings = RestaurantSetting::current();
        $add($settings['whatsapp_number'] !== '', 'WhatsApp configurado');
        $add($settings['address'] !== '', 'Dirección configurada');
        $add(is_numeric($settings['latitude']) && is_numeric($settings['longitude']), 'Coordenadas del local configuradas');
        $add($settings['yape_phone'] !== '' && $settings['yape_recipient'] !== '', 'Cuenta Yape configurada');

        $qrPath = (string) ($settings['yape_qr_image'] ?? '');
        $qrExists = $qrPath !== ''
            && (str_starts_with($qrPath, 'images/yape/')
                ? Storage::disk('public')->exists($qrPath)
                : (str_starts_with($qrPath, 'images/') ? file_exists(public_path($qrPath)) : false));
        $add($qrExists, 'QR de Yape disponible', 'Carga el QR definitivo en configuración.');

        $pending = collect($checks)->where('ready', false)->count();
        foreach ($checks as $check) {
            $message = ($check['ready'] ? '<fg=green>OK</>' : '<fg=yellow>PENDIENTE</>')
                . '  ' . $check['label'];
            if (! $check['ready'] && $check['detail']) {
                $message .= ' — ' . $check['detail'];
            }
            $this->line($message);
        }

        $this->newLine();
        $this->line($pending === 0
            ? '<fg=green>El sistema pasó los controles básicos de publicación.</>'
            : "<fg=yellow>{$pending} comprobación(es) siguen pendientes.</>");

        return $pending === 0 ? self::SUCCESS : self::FAILURE;
    }
}
