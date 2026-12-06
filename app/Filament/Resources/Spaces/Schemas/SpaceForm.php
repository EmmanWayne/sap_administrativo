<?php

namespace App\Filament\Resources\Spaces\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SpaceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre')
                    ->required(),
                TextInput::make('code')
                    ->label('Código')
                    ->required(),
                Textarea::make('description')
                    ->label('Descripción')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('location')
                    ->label('Ubicación')
                    ->default(null),
                TextInput::make('capacity')
                    ->label('Capacidad máxima')
                    ->numeric()
                    ->default(null),
                TextInput::make('type')
                    ->label('Tipo')
                    ->default(null),
                TextInput::make('status')
                    ->label('Estado')
                    ->required()
                    ->default('active'),
                FileUpload::make('image_path')
                    ->image(),
                Textarea::make('observations')
                    ->label('Observaciones')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('responsible_user_id')
                    ->label('Responsable')
                    ->numeric()
                    ->default(null),
                Toggle::make('requires_approval')
                    ->label('Requiere aprobación')
                    ->required(),
            ]);
    }
}
