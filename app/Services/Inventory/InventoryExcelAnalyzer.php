<?php

namespace App\Services\Inventory;

use App\Models\Equipment;
use App\Models\Laboratory;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InventoryExcelAnalyzer
{
    public function analyze(string $path): array
    {
        $spreadsheet = IOFactory::load($path);
        $sheets = [];

        foreach ($spreadsheet->getSheetNames() as $sheetName) {
            $sheet = $spreadsheet->getSheetByName($sheetName);

            if (! $sheet instanceof Worksheet) {
                continue;
            }

            $headerRow = $sheetName === 'LAB_MAC' ? 3 : 2;
            $laboratory = $this->laboratoryForSheet($sheetName);
            $records = [];
            $warnings = [];

            for ($row = $headerRow + 1; $row <= $sheet->getHighestDataRow(); $row++) {
                $raw = [
                    'source_row' => $row,
                    'name' => $this->text($sheet->getCell("B{$row}")->getFormattedValue()),
                    'serial_number' => $this->text($sheet->getCell("C{$row}")->getFormattedValue()),
                    'inventory_number' => $this->text($sheet->getCell("D{$row}")->getFormattedValue()),
                    'service_tag' => $this->text($sheet->getCell("E{$row}")->getFormattedValue()),
                    'brand' => $this->text($sheet->getCell("F{$row}")->getFormattedValue()),
                    'model' => $this->text($sheet->getCell("G{$row}")->getFormattedValue()),
                    'processor' => $this->text($sheet->getCell("H{$row}")->getFormattedValue()),
                    'ram' => $this->text($sheet->getCell("I{$row}")->getFormattedValue()),
                    'storage' => $this->text($sheet->getCell("J{$row}")->getFormattedValue()),
                    'operating_system' => $this->text($sheet->getCell("K{$row}")->getFormattedValue()),
                    'area' => $this->text($sheet->getCell("L{$row}")->getFormattedValue()),
                    'physical_location' => $this->text($sheet->getCell("M{$row}")->getFormattedValue()),
                    'original_status' => $this->text($sheet->getCell("N{$row}")->getFormattedValue()),
                    'observation' => $sheetName === 'LAB_2'
                        ? $this->text($sheet->getCell("O{$row}")->getFormattedValue())
                        : null,
                ];

                if (! collect($raw)->except('source_row')->filter(fn ($value) => $value !== null && $value !== '')->isNotEmpty()) {
                    continue;
                }

                $rowWarnings = [];

                if ($raw['name'] === '') {
                    $rowWarnings[] = 'Nombre del equipo vacío.';
                }

                if ($raw['serial_number'] !== '' && Equipment::withoutTrashed()->where('serial_number', $raw['serial_number'])->exists()) {
                    $rowWarnings[] = 'Posible duplicado por número de serie.';
                }

                if ($raw['inventory_number'] !== '' && mb_strtoupper($raw['inventory_number']) !== 'SN'
                    && Equipment::withoutTrashed()->where('inventory_number', $raw['inventory_number'])->exists()) {
                    $rowWarnings[] = 'Posible duplicado por número de inventario.';
                }

                if ($raw['service_tag'] !== '' && Equipment::withoutTrashed()->where('service_tag', $raw['service_tag'])->exists()) {
                    $rowWarnings[] = 'Posible duplicado por Service Tag.';
                }

                $raw['laboratory_code'] = $laboratory?->code;
                $raw['warnings'] = $rowWarnings;

                if ($rowWarnings !== []) {
                    $warnings[] = [
                        'sheet' => $sheetName,
                        'row' => $row,
                        'warnings' => $rowWarnings,
                    ];
                }

                $records[] = $raw;
            }

            $sheets[] = [
                'sheet' => $sheetName,
                'header_row' => $headerRow,
                'laboratory' => $laboratory?->name,
                'records' => count($records),
                'warnings' => count($warnings),
                'preview' => array_slice($records, 0, 10),
                'records_data' => $records,
            ];
        }

        $spreadsheet->disconnectWorksheets();

        return [
            'sheets' => $sheets,
            'total_records' => array_sum(array_column($sheets, 'records')),
            'total_warnings' => array_sum(array_column($sheets, 'warnings')),
        ];
    }

    private function laboratoryForSheet(string $sheetName): ?Laboratory
    {
        $code = match ($sheetName) {
            'LAB_MAC' => 'LAB-MAC',
            'LAB_1' => 'LAB-1',
            'LAB_2' => 'LAB-2',
            'LAB_3' => 'LAB-3',
            'LAB_4' => 'LAB-4',
            default => null,
        };

        return $code === null ? null : Laboratory::query()->where('code', $code)->first();
    }

    private function text(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        $text = trim((string) $value);

        return $text === 'SN' ? 'SN' : $text;
    }
}
