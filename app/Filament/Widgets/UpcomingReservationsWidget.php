<?php

namespace App\Filament\Widgets;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Carbon\CarbonImmutable;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class UpcomingReservationsWidget extends BaseWidget
{
    protected static ?string $heading = 'Reservas próximas y solicitudes pendientes';

    protected int|string|array $columnSpan = 'full';

    protected ?string $pollingInterval = '60s';

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user !== null && ($user->can('reservations.view') || $user->can('reservations.view_all') || $user->can('reservations.view_own'));
    }

    public function table(Table $table): Table
    {
        $today = CarbonImmutable::today();

        $query = Reservation::query()
            ->with(['space', 'department', 'creator'])
            ->whereBetween('reservation_date', [$today->toDateString(), $today->addDays(7)->toDateString()])
            ->whereIn('status', [ReservationStatus::Pending, ReservationStatus::Approved])
            ->orderBy('reservation_date')
            ->orderBy('starts_at');

        $user = auth()->user();

        if (! $user?->can('reservations.view_all')) {
            $query->where('created_by', $user?->id);
        }

        return $table
            ->query($query)
            ->columns([
                TextColumn::make('reservation_date')
                    ->label('Fecha')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('starts_at')
                    ->label('Horario')
                    ->formatStateUsing(fn (Reservation $record): string => mb_substr((string) $record->starts_at, 0, 5).' - '.mb_substr((string) $record->ends_at, 0, 5)),
                TextColumn::make('space.name')
                    ->label('Espacio')
                    ->searchable(),
                TextColumn::make('activity_name')
                    ->label('Actividad')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('department.name')
                    ->label('Área')
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (ReservationStatus $state): string => $state->label()),
            ])
            ->defaultPaginationPageOption(10)
            ->emptyStateHeading('No hay reservas próximas')
            ->emptyStateDescription('No existen solicitudes pendientes o aprobadas en los próximos siete días.');
    }
}
