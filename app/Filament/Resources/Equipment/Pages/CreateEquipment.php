<?php

namespace App\Filament\Resources\Equipment\Pages;

use App\Actions\Inventory\CreateEquipmentAction;
use App\Filament\Resources\Equipment\EquipmentResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateEquipment extends CreateRecord
{
    protected static string $resource = EquipmentResource::class;

    protected static ?string $title = 'Nuevo equipo';

    protected function handleRecordCreation(array $data): Model
    {
        return app(CreateEquipmentAction::class)->handle(auth()->user(), $data);
    }
}
