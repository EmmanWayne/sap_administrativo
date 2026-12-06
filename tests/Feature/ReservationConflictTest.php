<?php

use App\Actions\Reservations\ApproveReservationAction;
use App\Actions\Reservations\CreateReservationAction;
use App\Enums\ReservationStatus;
use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Department;
use App\Models\Reservation;
use App\Models\Space;
use App\Models\User;
use App\Services\Reservations\ReservationConflictService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Permission;

uses(RefreshDatabase::class);

function createConflictFixture(): array
{
    $user = User::factory()->create();
    $year = AcademicYear::create(['year' => (int) now()->year, 'is_active' => true]);
    $period = AcademicPeriod::create(['name' => 'I', 'code' => 'I', 'is_active' => true]);
    $department = Department::create(['name' => 'Administración', 'code' => 'ADMINISTRACION', 'is_active' => true]);
    $space = Space::create(['name' => 'Auditorio', 'code' => 'AUDITORIO', 'status' => 'active', 'requires_approval' => true]);

    return compact('user', 'year', 'period', 'department', 'space');
}

function createApprovedReservation(array $fixture, string $start, string $end, ?int $spaceId = null): Reservation
{
    return Reservation::create([
        'code' => 'RES-'.now()->year.'-'.str_pad((string) Reservation::withTrashed()->count(), 6, '0', STR_PAD_LEFT),
        'academic_period_id' => $fixture['period']->id,
        'academic_year_id' => $fixture['year']->id,
        'department_id' => $fixture['department']->id,
        'space_id' => $spaceId ?? $fixture['space']->id,
        'created_by' => $fixture['user']->id,
        'reservation_date' => now()->addDay()->toDateString(),
        'starts_at' => $start,
        'ends_at' => $end,
        'activity_name' => 'Actividad de prueba',
        'responsible_name' => 'Responsable de prueba',
        'status' => ReservationStatus::Approved,
    ]);
}

test('consecutive reservations do not conflict', function () {
    $fixture = createConflictFixture();
    createApprovedReservation($fixture, '08:00', '10:00');

    $service = app(ReservationConflictService::class);

    expect($service->hasConflict(
        $fixture['space']->id,
        now()->addDay()->toDateString(),
        '10:00',
        '12:00',
    ))->toBeFalse();
});

test('overlapping reservations in the same space conflict', function () {
    $fixture = createConflictFixture();
    createApprovedReservation($fixture, '08:00', '10:00');

    $service = app(ReservationConflictService::class);

    expect($service->hasConflict(
        $fixture['space']->id,
        now()->addDay()->toDateString(),
        '09:00',
        '11:00',
    ))->toBeTrue();
});

test('a valid reservation is persisted as pending', function () {
    $fixture = createConflictFixture();

    $reservation = app(CreateReservationAction::class)->handle($fixture['user'], [
        'academic_period_id' => $fixture['period']->id,
        'academic_year_id' => $fixture['year']->id,
        'department_id' => $fixture['department']->id,
        'space_id' => $fixture['space']->id,
        'reservation_date' => now()->addDay()->toDateString(),
        'starts_at' => '08:00',
        'ends_at' => '10:00',
        'activity_name' => 'Reunión institucional',
        'responsible_name' => 'Responsable institucional',
        'description' => null,
        'observations' => null,
        'resources' => [],
    ]);

    expect($reservation->status)->toBe(ReservationStatus::Pending)
        ->and($reservation->code)->toStartWith('RES-')
        ->and(Reservation::whereKey($reservation->id)->exists())->toBeTrue();
});

test('approval is rejected when another reservation blocks the same interval', function () {
    $fixture = createConflictFixture();
    createApprovedReservation($fixture, '08:00', '10:00');

    $pending = Reservation::create([
        'code' => 'RES-'.now()->year.'-000099',
        'academic_period_id' => $fixture['period']->id,
        'academic_year_id' => $fixture['year']->id,
        'department_id' => $fixture['department']->id,
        'space_id' => $fixture['space']->id,
        'created_by' => $fixture['user']->id,
        'reservation_date' => now()->addDay()->toDateString(),
        'starts_at' => '09:00',
        'ends_at' => '11:00',
        'activity_name' => 'Solicitud pendiente',
        'responsible_name' => 'Responsable pendiente',
        'status' => ReservationStatus::Pending,
    ]);

    Permission::findOrCreate('reservations.approve', 'web');
    $fixture['user']->givePermissionTo('reservations.approve');

    expect(fn () => app(ApproveReservationAction::class)->handle($pending, $fixture['user']))
        ->toThrow(ValidationException::class);
});

test('reservation duration is calculated in hours', function () {
    $fixture = createConflictFixture();
    $reservation = createApprovedReservation($fixture, '08:00', '10:00');

    expect($reservation->reservationDateTimeDurationHours())->toBe(2.0);
});

test('the same schedule in a different space is allowed', function () {
    $fixture = createConflictFixture();
    createApprovedReservation($fixture, '08:00', '10:00');

    $otherSpace = Space::create([
        'name' => 'Templo',
        'code' => 'TEMPLO',
        'status' => 'active',
        'requires_approval' => true,
    ]);

    $service = app(ReservationConflictService::class);

    expect($service->hasConflict(
        $otherSpace->id,
        now()->addDay()->toDateString(),
        '09:00',
        '11:00',
    ))->toBeFalse();
});
