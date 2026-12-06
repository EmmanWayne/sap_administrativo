<?php

namespace App\Filament\Resources\AcademicPeriods;

use App\Filament\Clusters\Reservaciones\ReservacionesCluster;
use App\Filament\Resources\AcademicPeriods\Pages\CreateAcademicPeriod;
use App\Filament\Resources\AcademicPeriods\Pages\EditAcademicPeriod;
use App\Filament\Resources\AcademicPeriods\Pages\ListAcademicPeriods;
use App\Filament\Resources\AcademicPeriods\Schemas\AcademicPeriodForm;
use App\Filament\Resources\AcademicPeriods\Tables\AcademicPeriodsTable;
use App\Models\AcademicPeriod;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AcademicPeriodResource extends Resource
{
    protected static ?string $model = AcademicPeriod::class;

    protected static ?string $cluster = ReservacionesCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?string $navigationLabel = 'Periodos académicos';

    protected static ?string $modelLabel = 'periodo académico';

    protected static ?string $pluralModelLabel = 'periodos académicos';

    public static function form(Schema $schema): Schema
    {
        return AcademicPeriodForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicPeriodsTable::configure($table);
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
            'index' => ListAcademicPeriods::route('/'),
            'create' => CreateAcademicPeriod::route('/create'),
            'edit' => EditAcademicPeriod::route('/{record}/edit'),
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
