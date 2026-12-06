<?php

namespace App\Filament\Resources\ResourceItems\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ResourceItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre')
                    ->required(),
                Textarea::make('description')
                    ->label('Descripción')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('type')
                    ->label('Tipo')
                    ->default(null),
                Toggle::make('requires_quantity')
                    ->label('Requiere cantidad')
                    ->required(),
                Toggle::make('requires_description')
                    ->label('Requiere descripción')
                    ->required(),
                Toggle::make('is_active')
                    ->label('Activo')
                    ->required(),
                Textarea::make('observations')
                    ->label('Observaciones')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
