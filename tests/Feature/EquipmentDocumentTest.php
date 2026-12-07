<?php

use App\Models\Equipment;
use App\Models\Laboratory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;

uses(RefreshDatabase::class);

test('an authorized user can open an equipment PDF', function () {
    $user = User::factory()->create();
    Permission::findOrCreate('inventory.view', 'web');
    $user->givePermissionTo('inventory.view');

    $laboratory = Laboratory::create([
        'code' => 'LAB-1',
        'name' => 'Laboratorio 1',
        'status' => 'active',
    ]);

    $equipment = Equipment::create([
        'institutional_code' => 'SAP-LAB1-001',
        'name' => 'Equipo de prueba',
        'serial_number' => '000123',
        'laboratory_id' => $laboratory->id,
        'created_by' => $user->id,
        'updated_by' => $user->id,
    ]);

    $response = $this->actingAs($user)->get(route('equipment.pdf', $equipment));

    $response->assertOk();
    expect($response->headers->get('content-type'))->toStartWith('application/pdf');
});
