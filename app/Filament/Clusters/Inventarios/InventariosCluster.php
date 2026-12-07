<?php

namespace App\Filament\Clusters\Inventarios;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;

class InventariosCluster extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedComputerDesktop;

    protected static ?string $navigationLabel = 'Inventarios';

    protected static ?string $slug = 'inventarios';

    public static function shouldRegisterNavigation(): bool
    {
        $user = auth()->user();

        return $user !== null && ($user->can('laboratories.view') || $user->can('inventory.view'));
    }
}
