<?php

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Filament\Panel;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
});

test('the permission seeder creates the institutional roles', function () {
    $this->assertDatabaseHas('roles', ['name' => 'Superadministrador']);
    $this->assertDatabaseHas('roles', ['name' => 'Aprobador de reservas']);
    $this->assertDatabaseHas('permissions', ['name' => 'reservations.approve']);
});

test('a role-assigned user can access the administrative panel', function () {
    $user = User::factory()->create();
    $user->assignRole('Usuario solicitante');

    expect($user->canAccessPanel(app(Panel::class)))->toBeTrue();
});

test('a user without an institutional role cannot access the panel', function () {
    $user = User::factory()->create();

    expect($user->canAccessPanel(app(Panel::class)))->toBeFalse();
});
