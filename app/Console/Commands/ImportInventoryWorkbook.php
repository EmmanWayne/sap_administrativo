<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\Inventory\InventoryExcelImporter;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('inventory:import-workbook')]
#[Description('Importa el workbook histórico de laboratorios')]
class ImportInventoryWorkbook extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(InventoryExcelImporter $importer): int
    {
        $path = storage_path('app/imports/INVENTARIOS_DE_COMPUTADORAS_LABORATORIOS_CAMPUS_SAP_2026.xlsx');

        if (! file_exists($path)) {
            $this->error('No existe el archivo: '.$path);

            return self::FAILURE;
        }

        $user = User::query()->first();

        if (! $user) {
            $this->error('No existe un usuario administrador para registrar la importación.');

            return self::FAILURE;
        }

        $result = $importer->import($path, $user);

        $this->info('Importación completada.');
        $this->line('Importados: '.$result['imported']);
        $this->line('Omitidos: '.$result['skipped']);
        $this->line('Advertencias: '.$result['warnings']);

        return self::SUCCESS;
    }
}
