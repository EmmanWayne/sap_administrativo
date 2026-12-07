<?php

namespace App\Filament\Resources\Reservations\Tables;

use App\Actions\Reservations\ApproveReservationAction;
use App\Actions\Reservations\CancelReservationAction;
use App\Actions\Reservations\RejectReservationAction;
use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ReservationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Código')
                    ->searchable(),
                TextColumn::make('academicPeriod.name')
                    ->label('Periodo')
                    ->searchable(),
                TextColumn::make('academicYear.year')
                    ->label('Año')
                    ->searchable(),
                TextColumn::make('department.name')
                    ->label('Área')
                    ->searchable(),
                TextColumn::make('space.name')
                    ->label('Espacio')
                    ->searchable(),
                TextColumn::make('creator.name')
                    ->label('Creado por')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('reservation_date')
                    ->label('Fecha')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('starts_at')
                    ->label('Inicio')
                    ->time('H:i')
                    ->sortable(),
                TextColumn::make('ends_at')
                    ->label('Fin')
                    ->time('H:i')
                    ->sortable(),
                TextColumn::make('activity_name')
                    ->label('Actividad')
                    ->searchable(),
                TextColumn::make('responsible_name')
                    ->label('Responsable')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state instanceof ReservationStatus ? $state->label() : (string) $state)
                    ->searchable(),
                TextColumn::make('approved_at')
                    ->label('Aprobada el')
                    ->dateTime('d/m/Y h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('rejected_at')
                    ->label('Rechazada el')
                    ->dateTime('d/m/Y h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('cancelled_at')
                    ->label('Cancelada el')
                    ->dateTime('d/m/Y h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('pending_expires_at')
                    ->label('Vence pendiente')
                    ->dateTime('d/m/Y h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Fecha de registro')
                    ->dateTime('d/m/Y h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Actualizada el')
                    ->dateTime('d/m/Y h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->label('Eliminada el')
                    ->dateTime('d/m/Y h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('document')
                    ->label('Imprimir / guardar PDF')
                    ->icon('heroicon-o-printer')
                    ->color('primary')
                    ->url(fn (Reservation $record): string => route('reservations.pdf', $record))
                    ->openUrlInNewTab(),
                Action::make('approve')
                    ->label('Aprobar')
                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->requiresConfirmation()
                    ->visible(fn (Reservation $record): bool => $record->status === ReservationStatus::Pending && auth()->user()?->can('reservations.approve'))
                    ->action(fn (Reservation $record) => app(ApproveReservationAction::class)->handle($record, auth()->user())),
                Action::make('reject')
                    ->label('Rechazar')
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->visible(fn (Reservation $record): bool => $record->status === ReservationStatus::Pending && auth()->user()?->can('reservations.reject'))
                    ->form([
                        Textarea::make('reason')
                            ->label('Motivo del rechazo')
                            ->required()
                            ->minLength(3),
                    ])
                    ->action(fn (Reservation $record, array $data) => app(RejectReservationAction::class)->handle($record, auth()->user(), $data['reason'])),
                Action::make('cancel')
                    ->label('Cancelar')
                    ->color('gray')
                    ->icon('heroicon-o-no-symbol')
                    ->visible(fn (Reservation $record): bool => in_array($record->status, [ReservationStatus::Pending, ReservationStatus::Approved], true) && auth()->user()?->can('reservations.cancel'))
                    ->form([
                        Textarea::make('reason')
                            ->label('Motivo de la cancelación')
                            ->required()
                            ->minLength(3),
                    ])
                    ->action(fn (Reservation $record, array $data) => app(CancelReservationAction::class)->handle($record, auth()->user(), $data['reason'])),
                EditAction::make()->label('Editar'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
