<?php

namespace App\Actions\Reservations;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\User;
use App\Services\Reservations\ReservationConflictService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ApproveReservationAction
{
    public function __construct(private readonly ReservationConflictService $conflictService) {}

    public function handle(Reservation $reservation, User $approver): Reservation
    {
        return DB::transaction(function () use ($reservation, $approver): Reservation {
            $locked = Reservation::query()->whereKey($reservation->id)->lockForUpdate()->firstOrFail();

            if (! $approver->can('reservations.approve')) {
                throw ValidationException::withMessages(['status' => 'No tiene permiso para aprobar reservas.']);
            }

            if ($locked->status !== ReservationStatus::Pending) {
                throw ValidationException::withMessages(['status' => 'Solo pueden aprobarse reservas pendientes.']);
            }

            if ($this->conflictService->hasConflict(
                $locked->space_id,
                $locked->reservation_date->toDateString(),
                mb_substr((string) $locked->starts_at, 0, 5),
                mb_substr((string) $locked->ends_at, 0, 5),
                $locked->id,
            )) {
                throw ValidationException::withMessages([
                    'status' => 'El espacio seleccionado ya tiene una reserva que coincide con el horario solicitado.',
                ]);
            }

            $locked->update([
                'status' => ReservationStatus::Approved,
                'approved_by' => $approver->id,
                'approved_at' => now(),
                'pending_expires_at' => null,
            ]);

            $locked->statusHistories()->create([
                'changed_by' => $approver->id,
                'from_status' => ReservationStatus::Pending->value,
                'to_status' => ReservationStatus::Approved->value,
            ]);

            $locked->approvals()->create([
                'user_id' => $approver->id,
                'decision' => ReservationStatus::Approved->value,
                'decided_at' => now(),
            ]);

            return $locked->refresh();
        });
    }
}
