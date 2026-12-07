<x-filament-panels::page>
    <x-filament::section heading="Archivo histórico XLSX">
        {{ $this->form }}

        <div class="mt-4 flex gap-3">
            <x-filament::button wire:click="analyze" icon="heroicon-o-magnifying-glass">
                Analizar vista previa
            </x-filament::button>

            @if ($preview)
                <x-filament::button wire:click="import" color="success" icon="heroicon-o-arrow-up-tray">
                    Confirmar importación
                </x-filament::button>
            @endif
        </div>
    </x-filament::section>

    @if ($preview)
        <x-filament::section heading="Vista previa" class="mt-6">
            <div class="mb-4 grid gap-3 sm:grid-cols-3">
                <div class="rounded border border-gray-200 p-3">
                    <div class="text-sm text-gray-500">Registros detectados</div>
                    <div class="text-2xl font-semibold">{{ $preview['total_records'] }}</div>
                </div>
                <div class="rounded border border-gray-200 p-3">
                    <div class="text-sm text-gray-500">Hojas procesadas</div>
                    <div class="text-2xl font-semibold">{{ count($preview['sheets']) }}</div>
                </div>
                <div class="rounded border border-gray-200 p-3">
                    <div class="text-sm text-gray-500">Advertencias</div>
                    <div class="text-2xl font-semibold">{{ $preview['total_warnings'] }}</div>
                </div>
            </div>

            <div class="mb-6 overflow-x-auto rounded-lg border border-gray-200">
                <table class="min-w-full border-collapse text-sm">
                    <thead class="bg-gray-50">
                        <tr class="border-b border-gray-200 text-left">
                            <th class="whitespace-nowrap px-3 py-2">Hoja</th>
                            <th class="whitespace-nowrap px-3 py-2">Fila de encabezado</th>
                            <th class="whitespace-nowrap px-3 py-2">Laboratorio</th>
                            <th class="whitespace-nowrap px-3 py-2 text-right">Registros</th>
                            <th class="whitespace-nowrap px-3 py-2 text-right">Advertencias</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($preview['sheets'] as $sheet)
                            <tr class="border-b border-gray-100 last:border-0">
                                <td class="px-3 py-2 font-medium">{{ $sheet['sheet'] }}</td>
                                <td class="px-3 py-2">{{ $sheet['header_row'] }}</td>
                                <td class="px-3 py-2">{{ $sheet['laboratory'] ?? 'No reconocido' }}</td>
                                <td class="px-3 py-2 text-right">{{ $sheet['records'] }}</td>
                                <td class="px-3 py-2 text-right">
                                    <span class="rounded px-2 py-1 {{ $sheet['warnings'] > 0 ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $sheet['warnings'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @php
                $previewRows = collect($preview['sheets'])->flatMap(
                    fn (array $sheet): array => collect($sheet['preview'])->map(
                        fn (array $record): array => array_merge($record, ['sheet' => $sheet['sheet']]),
                    )->all(),
                )->take(50);
            @endphp

            <div>
                <h3 class="mb-2 font-semibold text-gray-800">Vista detallada de muestra</h3>
                <div class="max-h-[420px] overflow-auto rounded-lg border border-gray-200">
                    <table class="min-w-[1200px] border-collapse text-xs">
                        <thead class="sticky top-0 z-10 bg-gray-100">
                            <tr class="border-b border-gray-200 text-left">
                                <th class="whitespace-nowrap px-2 py-2">Hoja</th>
                                <th class="whitespace-nowrap px-2 py-2">Fila</th>
                                <th class="min-w-48 px-2 py-2">Nombre</th>
                                <th class="whitespace-nowrap px-2 py-2">Serie</th>
                                <th class="whitespace-nowrap px-2 py-2">Inventario</th>
                                <th class="whitespace-nowrap px-2 py-2">Service Tag</th>
                                <th class="whitespace-nowrap px-2 py-2">Marca</th>
                                <th class="min-w-44 px-2 py-2">Modelo</th>
                                <th class="whitespace-nowrap px-2 py-2">Estado original</th>
                                <th class="min-w-48 px-2 py-2">Advertencias</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($previewRows as $record)
                                <tr class="border-b border-gray-100 align-top last:border-0 odd:bg-white even:bg-gray-50/50">
                                    <td class="whitespace-nowrap px-2 py-2 font-medium">{{ $record['sheet'] }}</td>
                                    <td class="whitespace-nowrap px-2 py-2">{{ $record['source_row'] }}</td>
                                    <td class="px-2 py-2">{{ $record['name'] ?: '—' }}</td>
                                    <td class="whitespace-nowrap px-2 py-2">{{ $record['serial_number'] ?: '—' }}</td>
                                    <td class="whitespace-nowrap px-2 py-2">{{ $record['inventory_number'] ?: '—' }}</td>
                                    <td class="whitespace-nowrap px-2 py-2">{{ $record['service_tag'] ?: '—' }}</td>
                                    <td class="px-2 py-2">{{ $record['brand'] ?: '—' }}</td>
                                    <td class="px-2 py-2">{{ $record['model'] ?: '—' }}</td>
                                    <td class="px-2 py-2">{{ $record['original_status'] ?: '—' }}</td>
                                    <td class="px-2 py-2">
                                        @if (count($record['warnings']) > 0)
                                            <div class="space-y-1">
                                                @foreach ($record['warnings'] as $warning)
                                                    <div class="rounded bg-amber-100 px-2 py-1 text-amber-800">{{ $warning }}</div>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-green-700">Sin advertencias</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </x-filament::section>
    @endif
</x-filament-panels::page>
