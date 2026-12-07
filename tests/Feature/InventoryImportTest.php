<?php

use App\Models\Laboratory;
use App\Models\User;
use App\Services\Inventory\InventoryExcelImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function seedLaboratoriesForImport(): void
{
    foreach ([
        'LAB-MAC' => 'Laboratorio Mac',
        'LAB-1' => 'Laboratorio 1',
        'LAB-2' => 'Laboratorio 2',
        'LAB-3' => 'Laboratorio 3',
        'LAB-4' => 'Laboratorio 4',
    ] as $code => $name) {
        Laboratory::create(['code' => $code, 'name' => $name, 'status' => 'active']);
    }
}

test('it imports the workbook and avoids duplicate records on repetition', function () {
    seedLaboratoriesForImport();
    $user = User::factory()->create();
    $path = storage_path('app/imports/INVENTARIOS_DE_COMPUTADORAS_LABORATORIOS_CAMPUS_SAP_2026.xlsx');

    expect(file_exists($path))->toBeTrue();

    $first = app(InventoryExcelImporter::class)->import($path, $user);
    $second = app(InventoryExcelImporter::class)->import($path, $user);

    expect($first['imported'])->toBeGreaterThan(0)
        ->and($second['imported'])->toBe(0)
        ->and($second['skipped'])->toBeGreaterThan(0);
});
