<?php

namespace App\Filament\Resources\Reservations\Schemas;

use App\Models\ResourceItem;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReservationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Información académica')->schema([
                Select::make('academic_period_id')
                    ->label('Periodo')
                    ->relationship('academicPeriod', 'name')
                    ->required(),
                Select::make('academic_year_id')
                    ->label('Año')
                    ->relationship('academicYear', 'year')
                    ->required(),
                Select::make('department_id')
                    ->label('Área que registra')
                    ->relationship('department', 'name')
                    ->required(),
            ])->columns(3),

            Section::make('Espacio y fecha')->schema([
                Select::make('space_id')
                    ->label('Espacio')
                    ->relationship('space', 'name', fn ($query) => $query->where('status', 'active'))
                    ->required(),
                DatePicker::make('reservation_date')
                    ->label('Fecha')
                    ->native(false)
                    ->required(),
                TimePicker::make('starts_at')
                    ->label('Hora de inicio')
                    ->seconds(false)
                    ->required(),
                TimePicker::make('ends_at')
                    ->label('Hora de finalización')
                    ->seconds(false)
                    ->required(),
            ])->columns(2),

            Section::make('Información de la actividad')->schema([
                TextInput::make('activity_name')
                    ->label('Nombre de la actividad')
                    ->minLength(3)
                    ->maxLength(255)
                    ->required(),
                TextInput::make('responsible_name')
                    ->label('Responsable')
                    ->minLength(3)
                    ->maxLength(255)
                    ->required(),
                Textarea::make('description')
                    ->label('Descripción')
                    ->maxLength(2000)
                    ->columnSpanFull(),
                Textarea::make('observations')
                    ->label('Observaciones')
                    ->maxLength(2000)
                    ->columnSpanFull(),
            ]),

            Section::make('Recursos solicitados')->schema([
                Repeater::make('resources')
                    ->label('Recursos')
                    ->schema([
                        Select::make('resource_id')
                            ->label('Recurso')
                            ->options(fn (): array => ResourceItem::query()
                                ->where('is_active', true)
                                ->orderBy('name')
                                ->pluck('name', 'id')
                                ->all())
                            ->searchable()
                            ->required()
                            ->distinct(),
                        TextInput::make('quantity')
                            ->label('Cantidad')
                            ->numeric()
                            ->minValue(1),
                        Textarea::make('description')
                            ->label('Descripción adicional')
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->addActionLabel('Agregar recurso')
                    ->defaultItems(0),
            ]),
        ]);
    }
}
