<?php

namespace App\Services\Inventory;

use App\Models\Department;
use App\Models\Equipment;
use App\Models\EquipmentBrand;
use App\Models\EquipmentCondition;
use App\Models\EquipmentStatus;
use App\Models\Laboratory;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class InventoryExcelImporter
{
    public function __construct(
        private readonly InventoryExcelAnalyzer $analyzer,
        private readonly EquipmentCodeGenerator $codeGenerator,
    ) {}

    public function import(string $path, User $user): array
    {
        return DB::transaction(function () use ($path, $user): array {
            $preview = $this->analyzer->analyze($path);
            $imported = 0;
            $skipped = 0;
            $warnings = 0;

            foreach ($preview['sheets'] as $sheet) {
                $laboratory = $sheet['laboratory']
                    ? Laboratory::query()->where('name', $sheet['laboratory'])->first()
                    : null;

                if (! $laboratory) {
                    continue;
                }

                foreach ($sheet['records_data'] as $row) {
                    if (($row['name'] ?? '') === '') {
                        $skipped++;

                        continue;
                    }

                    $brand = $this->brandFor($row['brand']);
                    $status = $this->statusFor($row['original_status']);

                    $existing = $this->findExisting($laboratory, $row);

                    if ($existing) {
                        $skipped++;

                        continue;
                    }

                    $institutionalCode = $this->codeGenerator->generate($laboratory);

                    while (Equipment::withTrashed()->where('institutional_code', $institutionalCode)->exists()) {
                        $institutionalCode = $this->incrementCode($institutionalCode);
                    }

                    Equipment::create([
                        'institutional_code' => $institutionalCode,
                        'name' => $row['name'],
                        'serial_number' => $row['serial_number'] !== '' ? $row['serial_number'] : null,
                        'inventory_number' => $row['inventory_number'] !== '' ? $row['inventory_number'] : null,
                        'service_tag' => $row['service_tag'] !== '' ? $row['service_tag'] : null,
                        'laboratory_id' => $laboratory->id,
                        'brand_id' => $brand?->id,
                        'model' => $row['model'] !== '' ? $row['model'] : null,
                        'processor' => $row['processor'] !== '' ? $row['processor'] : null,
                        'ram' => $row['ram'] !== '' ? $row['ram'] : null,
                        'storage' => $row['storage'] !== '' ? $row['storage'] : null,
                        'operating_system' => $row['operating_system'] !== '' ? $row['operating_system'] : null,
                        'department_id' => $this->departmentId($row['area']),
                        'building' => $this->buildingFromLocation($row['physical_location']),
                        'physical_location' => $row['physical_location'] !== '' ? $row['physical_location'] : null,
                        'status_id' => $status?->id,
                        'condition_id' => $this->conditionId($row['original_status']),
                        'original_status' => $row['original_status'] !== '' ? $row['original_status'] : null,
                        'observations' => $row['observation'] !== '' ? $row['observation'] : null,
                        'created_by' => $user->id,
                        'updated_by' => $user->id,
                    ]);

                    $imported++;

                    if ($row['warnings'] !== []) {
                        $warnings++;
                    }
                }
            }

            return [
                'imported' => $imported,
                'skipped' => $skipped,
                'warnings' => $warnings,
            ];
        });
    }

    private function brandFor(string $name): ?EquipmentBrand
    {
        $name = trim($name);

        if ($name === '') {
            return null;
        }

        $normalized = mb_strtoupper($name) === 'MAC' ? 'MAC' : mb_convert_case($name, MB_CASE_TITLE, 'UTF-8');

        return EquipmentBrand::query()->firstOrCreate(['name' => $normalized], ['is_active' => true]);
    }

    private function statusFor(string $originalStatus): ?EquipmentStatus
    {
        if ($originalStatus === '') {
            return null;
        }

        return EquipmentStatus::query()->where('name', $originalStatus)->first();
    }

    private function findExisting(Laboratory $laboratory, array $row): ?Equipment
    {
        $query = Equipment::query()
            ->where('laboratory_id', $laboratory->id)
            ->where('name', $row['name']);

        if (($row['serial_number'] ?? '') !== '') {
            $query->where('serial_number', $row['serial_number']);
        }

        if (($row['inventory_number'] ?? '') !== '') {
            $query->where('inventory_number', $row['inventory_number']);
        }

        if (($row['service_tag'] ?? '') !== '') {
            $query->where('service_tag', $row['service_tag']);
        }

        return $query->first();
    }

    private function departmentId(string $area): ?int
    {
        if ($area === '') {
            return null;
        }

        return Department::query()->firstOrCreate(
            ['code' => mb_strtoupper(str($area)->slug()->replace('-', '_')->toString())],
            ['name' => $area, 'is_active' => true],
        )->id;
    }

    private function buildingFromLocation(string $location): ?string
    {
        if (! str_contains($location, 'Edificio')) {
            return null;
        }

        preg_match('/Edificio\s*([^\s]+)/iu', $location, $matches);

        return isset($matches[1]) ? 'Edificio '.$matches[1] : null;
    }

    private function conditionId(string $originalStatus): ?int
    {
        $name = str_contains(mb_strtolower($originalStatus), 'obsoleto')
            ? 'Obsoleto'
            : (mb_strtolower($originalStatus) === 'funcional optimo' ? 'Óptimo' : 'Sin clasificar');

        return EquipmentCondition::query()->where('name', $name)->value('id');
    }

    private function incrementCode(string $code): string
    {
        $parts = explode('-', $code);
        $number = (int) end($parts);
        array_pop($parts);

        return implode('-', $parts).'-'.mb_str_pad((string) ($number + 1), 3, '0', STR_PAD_LEFT);
    }
}
