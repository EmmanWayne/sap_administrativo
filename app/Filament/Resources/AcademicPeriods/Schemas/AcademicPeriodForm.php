<?php

namespace App\Filament\Resources\AcademicPeriods\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AcademicPeriodForm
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
                DatePicker::make('starts_at')
                    ->label('Fecha de inicio'),
                DatePicker::make('ends_at')
                    ->label('Fecha de finalización'),
                Toggle::make('is_active')
                    ->label('Activo')
                    ->required(),
            ]);
    }
}
