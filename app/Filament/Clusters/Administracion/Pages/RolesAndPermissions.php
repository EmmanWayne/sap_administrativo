<?php

namespace App\Filament\Clusters\Administracion\Pages;

use App\Filament\Clusters\Administracion\AdministracionCluster;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissions extends Page
{
    protected string $view = 'filament.clusters.administracion.pages.roles-and-permissions';

    protected static ?string $cluster = AdministracionCluster::class;

    protected static ?string $navigationLabel = 'Roles y permisos';

    protected static ?string $title = 'Roles y permisos';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->can('roles.manage') ?? false;
    }

    protected static bool $shouldRegisterNavigation = false;

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('role_id')
                    ->label('Rol')
                    ->options(fn (): array => Role::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->reactive()
                    ->required()
                    ->afterStateUpdated(function (Select $component, ?int $state): void {
                        if ($state === null) {
                            $this->data['permissions'] = [];

                            return;
                        }

                        $role = Role::query()->find($state);
                        $this->data['permissions'] = $role?->permissions()->pluck('name')->all() ?? [];
                    }),
                CheckboxList::make('permissions')
                    ->label('Permisos')
                    ->options(fn (): array => Permission::query()
                        ->orderBy('name')
                        ->pluck('name', 'name')
                        ->all())
                    ->columns(3)
                    ->bulkToggleable(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $role = Role::query()->find($data['role_id'] ?? null);

        if (! $role) {
            Notification::make()->title('Seleccione un rol válido.')->danger()->send();

            return;
        }

        $role->syncPermissions($data['permissions'] ?? []);

        Notification::make()
            ->title('Permisos actualizados')
            ->body('El rol '.$role->name.' fue actualizado.')
            ->success()
            ->send();
    }
}
