<?php

use App\Enums\ReservationStatus;
use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Department;
use App\Models\Reservation;
use App\Models\Space;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;

uses(RefreshDatabase::class);

test('an authorized user can open a reservation PDF', function () {
    $user = User::factory()->create();
    Permission::findOrCreate('reservations.view_all', 'web');
    $user->givePermissionTo('reservations.view_all');

    $year = AcademicYear::create(['year' => (int) now()->year, 'is_active' => true]);
    $period = AcademicPeriod::create(['name' => 'I', 'code' => 'I', 'is_active' => true]);
    $department = Department::create(['name' => 'Administración', 'code' => 'ADMINISTRACION', 'is_active' => true]);
    $space = Space::create(['name' => 'Auditorio', 'code' => 'AUDITORIO', 'status' => 'active']);

    $reservation = Reservation::create([
        'code' => 'RES-'.now()->year.'-000001',
        'academic_period_id' => $period->id,
        'academic_year_id' => $year->id,
        'department_id' => $department->id,
        'space_id' => $space->id,
        'created_by' => $user->id,
        'reservation_date' => now()->toDateString(),
        'starts_at' => '08:00',
        'ends_at' => '10:00',
        'activity_name' => 'Reunión de prueba',
        'responsible_name' => 'Responsable de prueba',
        'status' => ReservationStatus::Pending,
    ]);

    $response = $this->actingAs($user)->get(route('reservations.pdf', $reservation));

    $response->assertOk();
    expect($response->headers->get('content-type'))->toStartWith('application/pdf');
});
