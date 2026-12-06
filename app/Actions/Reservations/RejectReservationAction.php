<?php

namespace App\Actions\Reservations;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RejectReservationAction
{
    public function handle(Reservation $reservation, User $rejector, string $reason): Reservation
    {
        return DB::transaction(function () use ($reservation, $rejector, $reason): Reservation {
            $locked = Reservation::query()->whereKey($reservation->id)->lockForUpdate()->firstOrFail();

            if (! $rejector->can('reservations.reject')) {
                throw ValidationException::withMessages(['status' => 'No tiene permiso para rechazar reservas.']);
            }

            if ($locked->status !== ReservationStatus::Pending) {
                throw ValidationException::withMessages(['status' => 'Solo pueden rechazarse reservas pendientes.']);
            }

            if (mb_strlen(trim($reason)) < 3) {
                throw ValidationException::withMessages(['reason' => 'Debe registrar un motivo válido.']);
            }

            $locked->update([
                'status' => ReservationStatus::Rejected,
                'rejected_by' => $rejector->id,
                'rejected_at' => now(),
                'rejection_reason' => trim($reason),
            ]);

            $locked->statusHistories()->create([
                'changed_by' => $rejector->id,
                'from_status' => ReservationStatus::Pending->value,
                'to_status' => ReservationStatus::Rejected->value,
                'reason' => trim($reason),
            ]);

            $locked->approvals()->create([
                'user_id' => $rejector->id,
                'decision' => ReservationStatus::Rejected->value,
                'reason' => trim($reason),
                'decided_at' => now(),
            ]);

            return $locked->refresh();
        });
    }
}
