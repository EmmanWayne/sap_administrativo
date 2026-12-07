<?php

namespace App\Filament\Resources\Equipment\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class EquipmentTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('institutional_code')
                    ->label('Código')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('name')
                    ->label('Nombre del equipo')
                    ->searchable(),
                TextColumn::make('serial_number')
                    ->label('N.° de serie')
                    ->searchable()
                    ->placeholder('Sin serie'),
                TextColumn::make('inventory_number')
                    ->label('N.° de inventario')
                    ->searchable()
                    ->placeholder('Sin inventario'),
                TextColumn::make('service_tag')
                    ->label('Service Tag')
                    ->searchable()
                    ->placeholder('Sin etiqueta'),
                TextColumn::make('laboratory.name')
                    ->label('Laboratorio')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('brand.name')
                    ->label('Marca')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('model')
                    ->label('Modelo')
                    ->searchable(),
                TextColumn::make('processor')
                    ->label('Procesador')
                    ->searchable(),
                TextColumn::make('ram')
                    ->label('RAM')
                    ->searchable(),
                TextColumn::make('storage')
                    ->label('Almacenamiento')
                    ->searchable(),
                TextColumn::make('storage_type')
                    ->label('Tipo de almacenamiento')
                    ->searchable(),
                TextColumn::make('operating_system')
                    ->label('Sistema operativo')
                    ->searchable(),
                TextColumn::make('department.name')
                    ->label('Área')
                    ->searchable(),
                TextColumn::make('building')
                    ->label('Edificio')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('floor')
                    ->label('Piso')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('physical_location')
                    ->label('Ubicación')
                    ->searchable(),
                TextColumn::make('responsible.name')
                    ->label('Responsable')
                    ->placeholder('Sin responsable'),
                TextColumn::make('status.name')
                    ->label('Estado')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('condition.name')
                    ->label('Condición')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('original_status')
                    ->label('Estado original')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('creator.name')
                    ->label('Registró')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('modifier.name')
                    ->label('Modificó')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('laboratory_id')
                    ->label('Laboratorio')
                    ->relationship('laboratory', 'name'),
                SelectFilter::make('brand_id')
                    ->label('Marca')
                    ->relationship('brand', 'name'),
                SelectFilter::make('status_id')
                    ->label('Estado')
                    ->relationship('status', 'name'),
                SelectFilter::make('condition_id')
                    ->label('Condición')
                    ->relationship('condition', 'name'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('pdf')
                    ->label('Ficha PDF')
                    ->icon('heroicon-o-printer')
                    ->url(fn ($record): string => route('equipment.pdf', $record))
                    ->openUrlInNewTab(),
                ViewAction::make()->label('Ver ficha'),
                EditAction::make()->label('Editar'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
