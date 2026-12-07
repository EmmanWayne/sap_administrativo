<?php

namespace App\Filament\Resources\Equipment\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EquipmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificación')->schema([
                    TextInput::make('institutional_code')
                        ->label('Código institucional')
                        ->unique(ignoreRecord: true)
                        ->disabledOn('edit')
                        ->helperText('Se genera automáticamente si se deja vacío.')
                        ->placeholder('Se genera al guardar'),
                    TextInput::make('name')
                        ->label('Nombre del equipo')
                        ->required()
                        ->minLength(2)
                        ->maxLength(255),
                    TextInput::make('serial_number')
                        ->label('Número de serie')
                        ->nullable(),
                    TextInput::make('inventory_number')
                        ->label('Número de inventario')
                        ->nullable(),
                    TextInput::make('service_tag')
                        ->label('Service Tag')
                        ->nullable(),
                    Select::make('laboratory_id')
                        ->label('Laboratorio')
                        ->relationship('laboratory', 'name', fn ($query) => $query->where('status', 'active'))
                        ->required(),
                ])->columns(2),
                Section::make('Características técnicas')->schema([
                    Select::make('brand_id')
                        ->label('Marca')
                        ->relationship('brand', 'name', fn ($query) => $query->where('is_active', true))
                        ->searchable()
                        ->default(null),
                    TextInput::make('model')
                        ->label('Modelo')
                        ->maxLength(255),
                    TextInput::make('processor')
                        ->label('Procesador')
                        ->maxLength(255),
                    TextInput::make('ram')
                        ->label('Memoria RAM')
                        ->placeholder('Ej. 16 GB DDR5')
                        ->maxLength(255),
                    TextInput::make('storage')
                        ->label('Almacenamiento')
                        ->placeholder('Ej. 512 GB')
                        ->maxLength(255),
                    TextInput::make('storage_type')
                        ->label('Tipo de almacenamiento')
                        ->placeholder('Ej. SSD, HDD, NVMe')
                        ->maxLength(255),
                    TextInput::make('operating_system')
                        ->label('Sistema operativo')
                        ->maxLength(255),
                ])->columns(2),
                Section::make('Ubicación y responsabilidad')->schema([
                    Select::make('department_id')
                        ->label('Área responsable')
                        ->relationship('department', 'name')
                        ->default(null),
                    TextInput::make('building')
                        ->label('Edificio')
                        ->maxLength(255),
                    TextInput::make('floor')
                        ->label('Piso')
                        ->maxLength(255),
                    TextInput::make('physical_location')
                        ->label('Ubicación específica')
                        ->maxLength(255),
                    Select::make('responsible_user_id')
                        ->label('Responsable')
                        ->relationship('responsible', 'name')
                        ->searchable()
                        ->default(null),
                ])->columns(2),
                Section::make('Estado y observaciones')->schema([
                    Select::make('status_id')
                        ->label('Estado técnico')
                        ->relationship('status', 'name')
                        ->default(null),
                    Select::make('condition_id')
                        ->label('Condición tecnológica')
                        ->relationship('condition', 'name')
                        ->default(null),
                    TextInput::make('original_status')
                        ->label('Estado original del Excel')
                        ->maxLength(255),
                    Textarea::make('observations')
                        ->label('Observaciones')
                        ->default(null)
                        ->columnSpanFull(),
                ])->columns(2),
            ]);
    }
}
