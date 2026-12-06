<?php

namespace App\Actions\Reservations;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CancelReservationAction
{
    public function handle(Reservation $reservation, User $canceller, string $reason): Reservation
    {
        return DB::transaction(function () use ($reservation, $canceller, $reason): Reservation {
            $locked = Reservation::query()->whereKey($reservation->id)->lockForUpdate()->firstOrFail();

            if (! $canceller->can('reservations.cancel')) {
                throw ValidationException::withMessages(['status' => 'No tiene permiso para cancelar reservas.']);
            }

            if (! in_array($locked->status, [ReservationStatus::Pending, ReservationStatus::Approved], true)) {
                throw ValidationException::withMessages(['status' => 'Solo pueden cancelarse reservas pendientes o aprobadas.']);
            }

            if (mb_strlen(trim($reason)) < 3) {
                throw ValidationException::withMessages(['reason' => 'Debe registrar un motivo válido.']);
            }

            $fromStatus = $locked->status;

            $locked->update([
                'status' => ReservationStatus::Cancelled,
                'cancelled_by' => $canceller->id,
                'cancelled_at' => now(),
                'cancellation_reason' => trim($reason),
                'pending_expires_at' => null,
            ]);

            $locked->statusHistories()->create([
                'changed_by' => $canceller->id,
                'from_status' => $fromStatus->value,
                'to_status' => ReservationStatus::Cancelled->value,
                'reason' => trim($reason),
            ]);

            return $locked->refresh();
        });
    }
}
