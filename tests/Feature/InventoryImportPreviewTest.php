<?php

use App\Models\Laboratory;
use App\Services\Inventory\InventoryExcelAnalyzer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the inventory workbook preview contains the five laboratories and 95 records', function () {
    $laboratories = [
        'LAB-MAC', 'LAB-1', 'LAB-2', 'LAB-3', 'LAB-4',
    ];

    foreach ($laboratories as $code) {
        Laboratory::create([
            'code' => $code,
            'name' => $code === 'LAB-MAC' ? 'Laboratorio Mac' : str_replace('LAB-', 'Laboratorio ', $code),
            'status' => 'active',
        ]);
    }

    $path = storage_path('app/imports/INVENTARIOS_DE_COMPUTADORAS_LABORATORIOS_CAMPUS_SAP_2026.xlsx');

    expect(file_exists($path))->toBeTrue();

    $preview = app(InventoryExcelAnalyzer::class)->analyze($path);

    expect($preview['total_records'])->toBe(95)
        ->and($preview['sheets'])->toHaveCount(5)
        ->and(collect($preview['sheets'])->firstWhere('sheet', 'LAB_MAC')['header_row'])->toBe(3);
});
