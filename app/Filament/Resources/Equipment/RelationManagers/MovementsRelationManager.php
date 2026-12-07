<?php

namespace App\Filament\Resources\Equipment\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MovementsRelationManager extends RelationManager
{
    protected static string $relationship = 'movements';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('action')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Fecha y hora')
                    ->dateTime('d/m/Y h:i A')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->placeholder('Sistema'),
                TextColumn::make('action')
                    ->label('Acción')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'created' => 'Creación',
                        'updated' => 'Modificación',
                        default => $state,
                    })
                    ->badge(),
                TextColumn::make('field')
                    ->label('Campo')
                    ->placeholder('Código institucional'),
                TextColumn::make('old_value')
                    ->label('Valor anterior')
                    ->placeholder('Sin dato'),
                TextColumn::make('new_value')
                    ->label('Valor nuevo')
                    ->placeholder('Sin dato'),
                TextColumn::make('observation')
                    ->label('Observación')
                    ->wrap(),
            ])
            ->filters([
                //
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50]);
    }
}
