<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['code', 'academic_period_id', 'academic_year_id', 'department_id', 'space_id', 'created_by', 'reservation_date', 'starts_at', 'ends_at', 'activity_name', 'responsible_name', 'description', 'observations', 'status', 'pending_expires_at'])]
class Reservation extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'status' => ReservationStatus::class,
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'pending_expires_at' => 'datetime',
        ];
    }

    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function space(): BelongsTo
    {
        return $this->belongsTo(Space::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function resources(): HasMany
    {
        return $this->hasMany(ReservationResource::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ReservationStatusHistory::class);
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(ReservationApproval::class);
    }

    public function blocksAvailability(): bool
    {
        return in_array($this->status, [ReservationStatus::Pending, ReservationStatus::Approved], true);
    }

    public function reservationDateTimeDurationHours(): float
    {
        $toMinutes = static function (string $time): int {
            $parts = array_map('intval', explode(':', mb_substr($time, 0, 8)));

            return (($parts[0] ?? 0) * 60) + ($parts[1] ?? 0);
        };

        $durationMinutes = $toMinutes((string) $this->ends_at) - $toMinutes((string) $this->starts_at);

        return max(0, $durationMinutes / 60);
    }
}
