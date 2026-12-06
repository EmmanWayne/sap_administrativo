<?php

namespace App\Actions\Reservations;

use App\Enums\ReservationStatus;
use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Department;
use App\Models\Reservation;
use App\Models\ResourceItem;
use App\Models\Space;
use App\Models\User;
use App\Services\Reservations\ReservationCodeGenerator;
use App\Services\Reservations\ReservationConflictService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateReservationAction
{
    public function __construct(
        private readonly ReservationConflictService $conflictService,
        private readonly ReservationCodeGenerator $codeGenerator,
    ) {}

    public function handle(User $creator, array $data): Reservation
    {
        return DB::transaction(function () use ($creator, $data): Reservation {
            $academicYear = AcademicYear::query()->findOrFail($data['academic_year_id']);
            $academicPeriod = AcademicPeriod::query()->findOrFail($data['academic_period_id']);
            Department::query()->findOrFail($data['department_id']);

            $space = Space::query()->whereKey($data['space_id'])->lockForUpdate()->firstOrFail();

            if (! $space->isReservable()) {
                throw ValidationException::withMessages([
                    'space_id' => 'El espacio seleccionado no está disponible para nuevas reservas.',
                ]);
            }

            $date = CarbonImmutable::createFromFormat('Y-m-d', $data['reservation_date']);
            if ($date->format('Y') !== (string) $academicYear->year) {
                throw ValidationException::withMessages([
                    'reservation_date' => 'La fecha debe corresponder al año académico seleccionado.',
                ]);
            }

            if ($date->lt(CarbonImmutable::today())) {
                throw ValidationException::withMessages([
                    'reservation_date' => 'No se permiten fechas pasadas para nuevas solicitudes.',
                ]);
            }

            if ($academicPeriod->starts_at !== null && $academicPeriod->ends_at !== null
                && ($date->lt($academicPeriod->starts_at) || $date->gt($academicPeriod->ends_at))) {
                throw ValidationException::withMessages([
                    'reservation_date' => 'La fecha no pertenece al periodo académico seleccionado.',
                ]);
            }

            if ($data['ends_at'] <= $data['starts_at']) {
                throw ValidationException::withMessages([
                    'ends_at' => 'La hora final debe ser posterior a la hora inicial.',
                ]);
            }

            $this->validateSchedule($space, $date, $data['starts_at'], $data['ends_at']);
            $this->validateResources($data['resources'] ?? []);

            if ($this->conflictService->hasConflict(
                $space->id,
                $date->toDateString(),
                $data['starts_at'],
                $data['ends_at'],
            )) {
                throw ValidationException::withMessages([
                    'starts_at' => 'El espacio seleccionado ya tiene una reserva que coincide con el horario solicitado. Seleccione otro horario.',
                ]);
            }

            $status = $space->requires_approval
                ? ReservationStatus::Pending
                : ReservationStatus::Approved;

            $reservation = Reservation::create([
                'code' => $this->codeGenerator->generate($academicYear->year),
                'academic_period_id' => $academicPeriod->id,
                'academic_year_id' => $academicYear->id,
                'department_id' => $data['department_id'],
                'space_id' => $space->id,
                'created_by' => $creator->id,
                'reservation_date' => $date->toDateString(),
                'starts_at' => $data['starts_at'],
                'ends_at' => $data['ends_at'],
                'activity_name' => trim($data['activity_name']),
                'responsible_name' => trim($data['responsible_name']),
                'description' => $data['description'] ?? null,
                'observations' => $data['observations'] ?? null,
                'status' => $status,
                'pending_expires_at' => $status === ReservationStatus::Pending
                    ? now()->addHours((int) config('reservations.pending_hours', 24))
                    : null,
            ]);

            foreach ($data['resources'] ?? [] as $resourceData) {
                $reservation->resources()->create([
                    'resource_id' => $resourceData['resource_id'],
                    'quantity' => $resourceData['quantity'] ?? null,
                    'description' => $resourceData['description'] ?? null,
                ]);
            }

            $reservation->statusHistories()->create([
                'changed_by' => $creator->id,
                'from_status' => null,
                'to_status' => $status->value,
            ]);

            return $reservation;
        });
    }

    private function validateSchedule(Space $space, CarbonImmutable $date, string $startTime, string $endTime): void
    {
        $schedules = $space->schedules()->where('is_active', true)->get();

        if ($schedules->isEmpty()) {
            return;
        }

        $dayOfWeek = (int) $date->dayOfWeek;
        $matches = $schedules->where('day_of_week', $dayOfWeek)->contains(function ($schedule) use ($startTime, $endTime): bool {
            $scheduleStart = mb_substr((string) $schedule->starts_at, 0, 5);
            $scheduleEnd = mb_substr((string) $schedule->ends_at, 0, 5);

            return $scheduleStart <= $startTime && $scheduleEnd >= $endTime;
        });

        if (! $matches) {
            throw ValidationException::withMessages([
                'starts_at' => 'El horario solicitado está fuera del horario de disponibilidad del espacio.',
            ]);
        }
    }

    private function validateResources(array $resources): void
    {
        $resourceIds = [];

        foreach ($resources as $resourceData) {
            $resourceId = (int) $resourceData['resource_id'];

            if (isset($resourceIds[$resourceId])) {
                throw ValidationException::withMessages([
                    'resources' => 'No puede seleccionar el mismo recurso más de una vez.',
                ]);
            }

            $resourceIds[$resourceId] = true;
            $resource = ResourceItem::query()->whereKey($resourceId)->where('is_active', true)->firstOrFail();

            if ($resource->requires_quantity && (int) ($resourceData['quantity'] ?? 0) <= 0) {
                throw ValidationException::withMessages([
                    'resources' => 'La cantidad solicitada debe ser un entero positivo.',
                ]);
            }

            if ($resource->requires_description && mb_strlen(trim((string) ($resourceData['description'] ?? ''))) === 0) {
                throw ValidationException::withMessages([
                    'resources' => 'La descripción adicional es obligatoria para el recurso seleccionado.',
                ]);
            }
        }
    }
}
