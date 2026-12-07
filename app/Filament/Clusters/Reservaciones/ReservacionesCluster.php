<?php

namespace App\Filament\Clusters\Reservaciones;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;

class ReservacionesCluster extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $navigationLabel = 'Reservaciones';

    protected static ?string $slug = 'reservaciones';

    public static function shouldRegisterNavigation(): bool
    {
        $user = auth()->user();

        return $user !== null && ($user->can('reservations.view') || $user->can('reservations.view_all') || $user->can('reservations.view_own'));
    }
}
