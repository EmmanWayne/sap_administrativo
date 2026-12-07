<?php

namespace App\Filament\Resources\Laboratories\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LaboratoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->label('Código')
                    ->unique(ignoreRecord: true)
                    ->required()
                    ->maxLength(50),
                TextInput::make('name')
                    ->label('Nombre')
                    ->required()
                    ->maxLength(255),
                Textarea::make('description')
                    ->label('Descripción')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('building')
                    ->label('Edificio')
                    ->default(null),
                TextInput::make('floor')
                    ->label('Piso')
                    ->default(null),
                TextInput::make('location')
                    ->label('Ubicación')
                    ->default(null),
                Select::make('responsible_user_id')
                    ->label('Responsable')
                    ->relationship('responsible', 'name')
                    ->searchable()
                    ->default(null),
                TextInput::make('capacity')
                    ->label('Capacidad de equipos')
                    ->numeric()
                    ->minValue(0)
                    ->default(null),
                Select::make('status')
                    ->label('Estado')
                    ->options([
                        'active' => 'Activo',
                        'inactive' => 'Inactivo',
                        'maintenance' => 'En mantenimiento',
                        'out_of_service' => 'Fuera de servicio',
                    ])
                    ->required()
                    ->default('active'),
                Textarea::make('observations')
                    ->label('Observaciones')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
