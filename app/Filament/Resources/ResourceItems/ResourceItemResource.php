<?php

namespace App\Filament\Resources\ResourceItems;

use App\Filament\Clusters\Reservaciones\ReservacionesCluster;
use App\Filament\Resources\ResourceItems\Pages\CreateResourceItem;
use App\Filament\Resources\ResourceItems\Pages\EditResourceItem;
use App\Filament\Resources\ResourceItems\Pages\ListResourceItems;
use App\Filament\Resources\ResourceItems\Schemas\ResourceItemForm;
use App\Filament\Resources\ResourceItems\Tables\ResourceItemsTable;
use App\Models\ResourceItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ResourceItemResource extends Resource
{
    protected static ?string $model = ResourceItem::class;

    protected static ?string $cluster = ReservacionesCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static ?string $navigationLabel = 'Recursos';

    protected static ?string $modelLabel = 'recurso';

    protected static ?string $pluralModelLabel = 'recursos';

    public static function form(Schema $schema): Schema
    {
        return ResourceItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ResourceItemsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListResourceItems::route('/'),
            'create' => CreateResourceItem::route('/create'),
            'edit' => EditResourceItem::route('/{record}/edit'),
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
