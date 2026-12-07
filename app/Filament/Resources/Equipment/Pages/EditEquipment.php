<?php

namespace App\Filament\Resources\Equipment\Pages;

use App\Filament\Resources\Equipment\EquipmentResource;
use App\Services\Inventory\EquipmentAuditService;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditEquipment extends EditRecord
{
    protected static string $resource = EquipmentResource::class;

    protected array $originalData = [];

    protected static ?string $title = 'Editar equipo';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->originalData = $this->getRecord()->getAttributes();
        $data['updated_by'] = auth()->id();

        return $data;
    }

    protected function afterSave(): void
    {
        app(EquipmentAuditService::class)->recordChanges(
            $this->getRecord(),
            auth()->user(),
            $this->originalData,
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
