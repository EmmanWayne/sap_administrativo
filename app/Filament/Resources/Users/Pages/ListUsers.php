<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('roles')
                ->label('Roles y permisos')
                ->icon('heroicon-o-key')
                ->color('gray')
                ->visible(fn (): bool => auth()->user()?->can('roles.manage') ?? false)
                ->url('/admin/administracion/roles-and-permissions'),
            CreateAction::make()->label('Nuevo usuario'),
        ];
    }
}
