<?php

use App\Actions\Inventory\CreateEquipmentAction;
use App\Models\Laboratory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

test('it creates an equipment with an institutional code and initial movement', function () {
    $user = User::factory()->create();
    $laboratory = Laboratory::create([
        'code' => 'LAB-1',
        'name' => 'Laboratorio 1',
        'status' => 'active',
    ]);

    $equipment = app(CreateEquipmentAction::class)->handle($user, [
        'laboratory_id' => $laboratory->id,
        'name' => 'SAP-LAB101',
        'serial_number' => '15512881540',
        'inventory_number' => '34060',
        'service_tag' => '74JYK04',
        'institutional_code' => '',
    ]);

    expect($equipment->institutional_code)->toBe('SAP-LAB1-001')
        ->and($equipment->serial_number)->toBe('15512881540')
        ->and($equipment->inventory_number)->toBe('34060')
        ->and($equipment->movements()->count())->toBe(1);
});

test('it rejects duplicate institutional codes', function () {
    $user = User::factory()->create();
    $laboratory = Laboratory::create(['code' => 'LAB-2', 'name' => 'Laboratorio 2', 'status' => 'active']);

    app(CreateEquipmentAction::class)->handle($user, [
        'laboratory_id' => $laboratory->id,
        'institutional_code' => 'SAP-LAB2-001',
        'name' => 'Equipo 1',
    ]);

    expect(fn () => app(CreateEquipmentAction::class)->handle($user, [
        'laboratory_id' => $laboratory->id,
        'institutional_code' => 'SAP-LAB2-001',
        'name' => 'Equipo 2',
    ]))->toThrow(ValidationException::class);
});

test('it rejects new equipment in an inactive laboratory', function () {
    $user = User::factory()->create();
    $laboratory = Laboratory::create(['code' => 'LAB-3', 'name' => 'Laboratorio 3', 'status' => 'inactive']);

    expect(fn () => app(CreateEquipmentAction::class)->handle($user, [
        'laboratory_id' => $laboratory->id,
        'institutional_code' => '',
        'name' => 'Equipo bloqueado',
    ]))->toThrow(ValidationException::class);
});
