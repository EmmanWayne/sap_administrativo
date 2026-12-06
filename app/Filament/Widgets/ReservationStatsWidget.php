<?php

namespace App\Filament\Widgets;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Carbon\CarbonImmutable;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ReservationStatsWidget extends BaseWidget
{
    protected ?string $pollingInterval = '60s';

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user !== null && ($user->can('reservations.view') || $user->can('reservations.view_all') || $user->can('reservations.view_own'));
    }

    protected function getStats(): array
    {
        $today = CarbonImmutable::today();
        $nextWeek = $today->addDays(7);

        $todayQuery = $this->baseQuery()->whereDate('reservation_date', $today);
        $weekQuery = $this->baseQuery()
            ->whereBetween('reservation_date', [$today->toDateString(), $nextWeek->toDateString()]);

        $todayCount = (clone $todayQuery)->count();
        $weekCount = (clone $weekQuery)->count();
        $pendingCount = (clone $weekQuery)->where('status', ReservationStatus::Pending)->count();
        $approvedCount = (clone $weekQuery)->where('status', ReservationStatus::Approved)->count();

        $hoursThisWeek = (clone $weekQuery)
            ->whereIn('status', [ReservationStatus::Pending, ReservationStatus::Approved])
            ->get(['starts_at', 'ends_at'])
            ->sum(fn (Reservation $reservation): float => $reservation->reservationDateTimeDurationHours());

        return [
            Stat::make('Reservas hoy', (string) $todayCount)
                ->description('Solicitudes programadas para hoy')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary'),
            Stat::make('Próximos 7 días', (string) $weekCount)
                ->description('Incluye hoy y la semana siguiente')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
            Stat::make('Pendientes', (string) $pendingCount)
                ->description('Esperando aprobación')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
            Stat::make('Aprobadas', (string) $approvedCount)
                ->description('Confirmadas en los próximos 7 días')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('Horas reservadas', number_format($hoursThisWeek, 1, '.', ',').' h')
                ->description('Horas pendientes y aprobadas')
                ->descriptionIcon('heroicon-m-clock')
                ->color('gray'),
        ];
    }

    private function baseQuery()
    {
        $query = Reservation::query();
        $user = auth()->user();

        if (! $user?->can('reservations.view_all')) {
            $query->where('created_by', $user?->id);
        }

        return $query;
    }
}
