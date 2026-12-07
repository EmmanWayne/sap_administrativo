<?php

namespace App\Filament\Resources\Equipment;

use App\Filament\Clusters\Inventarios\InventariosCluster;
use App\Filament\Resources\Equipment\Pages\CreateEquipment;
use App\Filament\Resources\Equipment\Pages\EditEquipment;
use App\Filament\Resources\Equipment\Pages\ListEquipment;
use App\Filament\Resources\Equipment\Pages\ViewEquipment;
use App\Filament\Resources\Equipment\Schemas\EquipmentForm;
use App\Filament\Resources\Equipment\Tables\EquipmentTable;
use App\Models\Equipment;
use BackedEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EquipmentResource extends Resource
{
    protected static ?string $model = Equipment::class;

    protected static ?string $cluster = InventariosCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCpuChip;

    protected static ?string $navigationLabel = 'Inventario';

    protected static ?string $modelLabel = 'equipo';

    protected static ?string $pluralModelLabel = 'inventario de equipos';

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('inventory.view') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return EquipmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EquipmentTable::configure($table);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identificación')->schema([
                TextEntry::make('institutional_code')->label('Código institucional'),
                TextEntry::make('name')->label('Nombre del equipo'),
                TextEntry::make('serial_number')->label('Número de serie')->placeholder('Sin registro'),
                TextEntry::make('inventory_number')->label('Número de inventario')->placeholder('Sin registro'),
                TextEntry::make('service_tag')->label('Service Tag')->placeholder('Sin registro'),
                TextEntry::make('laboratory.name')->label('Laboratorio'),
            ])->columns(2),
            Section::make('Características técnicas')->schema([
                TextEntry::make('brand.name')->label('Marca'),
                TextEntry::make('model')->label('Modelo'),
                TextEntry::make('processor')->label('Procesador'),
                TextEntry::make('ram')->label('Memoria RAM'),
                TextEntry::make('storage')->label('Almacenamiento'),
                TextEntry::make('storage_type')->label('Tipo de almacenamiento'),
                TextEntry::make('operating_system')->label('Sistema operativo'),
            ])->columns(2),
            Section::make('Ubicación y estado')->schema([
                TextEntry::make('department.name')->label('Área'),
                TextEntry::make('building')->label('Edificio'),
                TextEntry::make('floor')->label('Piso'),
                TextEntry::make('physical_location')->label('Ubicación específica'),
                TextEntry::make('responsible.name')->label('Responsable'),
                TextEntry::make('status.name')->label('Estado técnico'),
                TextEntry::make('condition.name')->label('Condición tecnológica'),
                TextEntry::make('original_status')->label('Estado original'),
                TextEntry::make('observations')->label('Observaciones')->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\MovementsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEquipment::route('/'),
            'create' => CreateEquipment::route('/create'),
            'edit' => EditEquipment::route('/{record}/edit'),
            'view' => ViewEquipment::route('/{record}'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
