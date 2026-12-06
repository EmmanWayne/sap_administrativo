<?php

namespace App\Services\Reservations;

use App\Models\Reservation;

class ReservationCodeGenerator
{
    public function generate(int $year): string
    {
        $prefix = 'RES-'.$year.'-';

        $lastCode = Reservation::withTrashed()
            ->where('code', 'like', $prefix.'%')
            ->orderByDesc('code')
            ->value('code');

        $nextNumber = $lastCode === null
            ? 1
            : ((int) mb_substr($lastCode, mb_strlen($prefix)) + 1);

        return $prefix.mb_str_pad((string) $nextNumber, 6, '0', STR_PAD_LEFT);
    }
}
