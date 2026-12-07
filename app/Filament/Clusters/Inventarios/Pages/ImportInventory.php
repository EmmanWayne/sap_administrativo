<?php

namespace App\Filament\Clusters\Inventarios\Pages;

use App\Filament\Clusters\Inventarios\InventariosCluster;
use App\Services\Inventory\InventoryExcelAnalyzer;
use App\Services\Inventory\InventoryExcelImporter;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;

class ImportInventory extends Page
{
    protected string $view = 'filament.clusters.inventarios.pages.import-inventory';

    protected static ?string $cluster = InventariosCluster::class;

    protected static ?string $navigationLabel = 'Importar inventario';

    protected static ?string $title = 'Importar inventario desde Excel';

    public static function canAccess(): bool
    {
        return auth()->user()?->can('inventory.import') ?? false;
    }

    protected static bool $shouldRegisterNavigation = false;

    public ?array $data = [];

    public ?array $preview = null;

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('file')
                    ->label('Archivo XLSX')
                    ->disk('local')
                    ->directory('imports')
                    ->acceptedFileTypes([
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'application/vnd.ms-excel.sheet.macroenabled.12',
                    ])
                    ->maxSize(20480)
                    ->required(),
            ])
            ->statePath('data');
    }

    public function analyze(): void
    {
        $data = $this->form->getState();
        $storedFile = $data['file'] ?? null;

        if (! is_string($storedFile)) {
            Notification::make()->title('Seleccione un archivo XLSX válido.')->danger()->send();

            return;
        }

        $path = storage_path('app/private/'.$storedFile);

        if (! file_exists($path)) {
            $path = storage_path('app/'.$storedFile);
        }

        if (! file_exists($path)) {
            Notification::make()->title('No se pudo leer el archivo cargado.')->danger()->send();

            return;
        }

        $this->preview = app(InventoryExcelAnalyzer::class)->analyze($path);
    }

    public function import(): void
    {
        if ($this->preview === null) {
            Notification::make()->title('Primero genere la vista previa.')->warning()->send();

            return;
        }

        $storedFile = $this->data['file'] ?? null;

        if (! is_string($storedFile)) {
            Notification::make()->title('No hay un archivo seleccionado.')->danger()->send();

            return;
        }

        $path = storage_path('app/private/'.$storedFile);

        if (! file_exists($path)) {
            $path = storage_path('app/'.$storedFile);
        }

        $result = app(InventoryExcelImporter::class)->import($path, auth()->user());

        Notification::make()
            ->title('Importación completada')
            ->body("Importados: {$result['imported']}. Omitidos: {$result['skipped']}. Advertencias: {$result['warnings']}.")
            ->success()
            ->send();

        $this->preview = null;
    }
}
