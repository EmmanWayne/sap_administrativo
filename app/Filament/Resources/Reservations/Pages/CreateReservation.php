<?php

namespace App\Filament\Resources\Reservations\Pages;

use App\Actions\Reservations\CreateReservationAction;
use App\Filament\Resources\Reservations\ReservationResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class CreateReservation extends CreateRecord
{
    protected static string $resource = ReservationResource::class;

    protected static ?string $title = 'Nueva reserva de espacio';

    protected function handleRecordCreation(array $data): Model
    {
        try {
            return app(CreateReservationAction::class)->handle(auth()->user(), $data);
        } catch (ValidationException $exception) {
            $messages = collect($exception->errors())->flatten();

            Notification::make()
                ->danger()
                ->title('No se pudo crear la reserva')
                ->body($messages->first() ?? 'Revise los datos antes de continuar.')
                ->send();

            throw $exception;
        }
    }
}
