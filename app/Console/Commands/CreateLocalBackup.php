<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CreateLocalBackup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a private local database backup';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $timestamp = now()->format('Y-m-d_His');
        $folder = 'backups/' . $timestamp;
        Storage::disk('local')->makeDirectory($folder);

        $databaseJson = [];
        try {
            foreach (DB::select('SHOW TABLES') as $row) {
                $table = array_values((array) $row)[0] ?? null;
                if (! $table) continue;
                $databaseJson[$table] = DB::table($table)->limit(10000)->get()->map(fn ($item) => (array) $item)->all();
            }
        } catch (\Throwable $error) {
            $this->error('No se pudo exportar la base de datos: ' . $error->getMessage());
            return self::FAILURE;
        }

        Storage::disk('local')->put(
            $folder . '/database.json',
            json_encode($databaseJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
        );

        $proofFiles = Storage::disk('local')->files('yape-comprobantes');
        foreach ($proofFiles as $proofFile) {
            $contents = Storage::disk('local')->get($proofFile);
            Storage::disk('local')->put($folder . '/comprobantes/' . basename($proofFile), $contents);
        }
        $proofCount = count($proofFiles);
        Storage::disk('local')->put(
            $folder . '/manifest.json',
            json_encode([
                'created_at' => now()->toIso8601String(),
                'database_tables' => array_keys($databaseJson),
                'private_proof_count' => $proofCount,
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
        );

        $this->info('Copia local creada en storage/app/private/' . $folder);
        $this->line('Comprobantes privados incluidos en el conteo: ' . $proofCount);
        $this->warn('Copia este respaldo fuera del servidor y prueba su restauración periódicamente.');

        return self::SUCCESS;
    }
}
