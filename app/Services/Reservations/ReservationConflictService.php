<?php

namespace App\Services\Reservations;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;

class ReservationConflictService
{
    public function hasConflict(int $spaceId, string $date, string $startTime, string $endTime, ?int $exceptReservationId = null): bool
    {
        return $this->blockingQuery($spaceId, $date, $exceptReservationId)
            ->where('starts_at', '<', $endTime)
            ->where('ends_at', '>', $startTime)
            ->exists();
    }

    public function blockingQuery(int $spaceId, string $date, ?int $exceptReservationId = null): Builder
    {
        $query = Reservation::query()
            ->where('space_id', $spaceId)
            ->whereDate('reservation_date', $date)
            ->where(function (Builder $query): void {
                $query->where('status', ReservationStatus::Approved->value)
                    ->orWhere(function (Builder $pendingQuery): void {
                        $pendingQuery->where('status', ReservationStatus::Pending->value)
                            ->where(function (Builder $expirationQuery): void {
                                $expirationQuery->whereNull('pending_expires_at')
                                    ->orWhere('pending_expires_at', '>', now());
                            });
                    });
            })
            ->lockForUpdate();

        if ($exceptReservationId !== null) {
            $query->whereKeyNot($exceptReservationId);
        }

        return $query;
    }

    public function reservationsForDay(int $spaceId, CarbonImmutable $date): Builder
    {
        return $this->blockingQuery($spaceId, $date->toDateString());
    }
}
