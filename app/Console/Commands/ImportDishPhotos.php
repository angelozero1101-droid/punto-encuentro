<?php

namespace App\Console\Commands;

use App\Models\Plato;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImportDishPhotos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-dish-photos
        {folder : Carpeta absoluta que contiene las fotos reales}
        {--copy : Copiar las fotos a storage/app/public/images/platos}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import real dish photos by matching normalized dish names';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $folder = rtrim((string) $this->argument('folder'), DIRECTORY_SEPARATOR);
        if (! is_dir($folder)) {
            $this->error('La carpeta indicada no existe: ' . $folder);
            return self::FAILURE;
        }

        $extensions = ['jpg', 'jpeg', 'png', 'webp', 'avif'];
        $files = collect(glob($folder . DIRECTORY_SEPARATOR . '*'))
            ->filter(fn (string $path) => is_file($path) && in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), $extensions, true))
            ->values();

        if ($files->isEmpty()) {
            $this->warn('No se encontraron fotos JPG, PNG o WebP en la carpeta.');
            return self::FAILURE;
        }

        $normalize = fn (string $value): string => Str::of($value)
            ->ascii()
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', '-')
            ->trim('-')
            ->value();

        $aliases = [
            'arrozconleche' => 'arroz-con-leche',
            'ajidegallina' => 'aji-de-gallina',
            'arrozconpollo' => 'arroz-con-pollo',
            'causalimeña' => 'causa-limena',
            'causalimena' => 'causa-limena',
            'chichamorada' => 'chicha-morada',
            'chicharrondepescado' => 'chicharron-de-pescado',
            'cheescakedemaracuya' => 'cheesecake-de-maracuya',
            'cheesecake-de-maracuya' => 'cheesecake-de-maracuya',
            'cevicheclasico' => 'ceviche-clasico',
            'chocloconqueso' => 'choclo-con-queso',
            'incakola' => 'inca-kola',
            'limonadadehierbabuena' => 'limonada-con-hierbabuena',
            'limonadafrozen' => 'limonada-frozen',
            'lomosaltado' => 'lomo-saltado',
            'mazamorramorada' => 'mazamorra-morada',
            'milanesadepollo' => 'milanesa-de-pollo',
            'papaalahuancaina' => 'papa-a-la-huancaina',
            'pescadoalomacho' => 'pescado-a-lo-macho',
            'jugodemaracuya' => 'jugo-de-maracuya',
            'secodecarneconfrejoles' => 'seco-de-res-con-frejoles',
            'secoderesconfrejoles' => 'seco-de-res-con-frejoles',
            'suspiroalalimena' => 'suspiro-a-la-limena',
            'suspiroalalimeña' => 'suspiro-a-la-limena',
            'tallarinesverdesconbisteck' => 'tallarines-verdes-con-bistec',
            'tequenosconqueso' => 'tequenos-de-queso',
        ];

        $matched = 0;
        foreach ($files as $path) {
            $filename = pathinfo($path, PATHINFO_FILENAME);
            $asciiFilename = Str::of($filename)->ascii()->lower()->replaceMatches('/[^a-z0-9]+/', '-')->trim('-')->value();
            $compactFilename = str_replace('-', '', $asciiFilename);
            $normalizedFilename = $aliases[$compactFilename] ?? $asciiFilename;
            $plato = Plato::all()->first(fn (Plato $item) => $normalize($item->nombre) === $normalizedFilename);

            if (! $plato) {
                $this->line('<fg=yellow>Sin coincidencia:</> ' . basename($path));
                continue;
            }

            $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            $target = 'images/platos/' . $normalize($plato->nombre) . '.' . $extension;
            if (! $this->option('copy')) {
                $this->line('Coincidencia (vista previa): ' . $plato->nombre . ' → ' . basename($path));
                continue;
            }

            $contents = file_get_contents($path);
            if ($contents === false) {
                $this->error('No se pudo leer: ' . basename($path));
                continue;
            }
            Storage::disk('public')->put($target, $contents);
            $plato->update(['imagen' => $target]);

            $matched++;
            $this->info('Emparejado: ' . $plato->nombre . ' → ' . $target);
        }

        $this->newLine();
        $this->info($matched . ' foto(s) emparejada(s).');
        return self::SUCCESS;
    }
}
