<?php

use App\Models\Laboratory;
use App\Models\User;
use Database\Seeders\InventoryModuleSeeder;
use Database\Seeders\InventoryPermissionsSeeder;
use Filament\Panel;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed([InventoryModuleSeeder::class, InventoryPermissionsSeeder::class]);
});

test('the initial laboratories are registered', function () {
    expect(Laboratory::count())->toBe(5)
        ->and(Laboratory::where('status', 'active')->count())->toBe(5);

    $this->assertDatabaseHas('laboratories', ['code' => 'LAB-MAC', 'name' => 'Laboratorio Mac']);
    $this->assertDatabaseHas('laboratories', ['code' => 'LAB-4', 'name' => 'Laboratorio 4']);
});

test('laboratory codes must be unique', function () {
    expect(fn () => Laboratory::create([
        'code' => 'LAB-1',
        'name' => 'Laboratorio duplicado',
        'status' => 'active',
    ]))->toThrow(UniqueConstraintViolationException::class);
});

test('a user without create permission cannot create a laboratory', function () {
    $user = User::factory()->create();

    expect($user->can('laboratories.create'))->toBeFalse();
});

test('a consulta user cannot manage users or import inventory', function () {
    $user = User::factory()->create();
    $user->assignRole('Usuario de consulta');

    expect($user->can('users.view'))->toBeFalse()
        ->and($user->can('inventory.import'))->toBeFalse()
        ->and($user->canAccessPanel(app(Panel::class)))->toBeTrue();
});
