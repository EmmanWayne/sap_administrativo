<?php

namespace App\Filament\Resources\Equipment\Pages;

use App\Filament\Resources\Equipment\EquipmentResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEquipment extends ViewRecord
{
    protected static string $resource = EquipmentResource::class;

    protected static ?string $title = 'Ficha del equipo';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('pdf')
                ->label('Imprimir ficha PDF')
                ->icon('heroicon-o-printer')
                ->color('primary')
                ->url(fn (): string => route('equipment.pdf', $this->getRecord()))
                ->openUrlInNewTab(),
            EditAction::make()->label('Editar equipo'),
        ];
    }
}
