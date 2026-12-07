<x-filament-panels::page>
    <x-filament::section heading="Asignación configurable de permisos">
        {{ $this->form }}

        <div class="mt-4">
            <x-filament::button wire:click="save" icon="heroicon-o-check" color="success">
                Guardar permisos
            </x-filament::button>
        </div>
    </x-filament::section>
</x-filament-panels::page>
