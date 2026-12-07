<?php

namespace App\Actions\Inventory;

use App\Models\Equipment;
use App\Models\Laboratory;
use App\Models\User;
use App\Services\Inventory\EquipmentAuditService;
use App\Services\Inventory\EquipmentCodeGenerator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateEquipmentAction
{
    public function __construct(
        private readonly EquipmentCodeGenerator $codeGenerator,
        private readonly EquipmentAuditService $auditService,
    ) {}

    public function handle(User $creator, array $data): Equipment
    {
        return DB::transaction(function () use ($creator, $data): Equipment {
            $laboratory = Laboratory::query()->whereKey($data['laboratory_id'])->lockForUpdate()->firstOrFail();

            if (! $laboratory->isAvailable()) {
                throw ValidationException::withMessages([
                    'laboratory_id' => 'No se pueden registrar equipos en un laboratorio inactivo, fuera de servicio o en mantenimiento.',
                ]);
            }

            $name = trim((string) ($data['name'] ?? ''));

            if (mb_strlen($name) < 2) {
                throw ValidationException::withMessages([
                    'name' => 'El nombre del equipo es obligatorio y debe tener al menos 2 caracteres.',
                ]);
            }

            $institutionalCode = trim((string) ($data['institutional_code'] ?? ''));

            if ($institutionalCode === '') {
                $institutionalCode = $this->codeGenerator->generate($laboratory);
            }

            if (Equipment::withTrashed()->where('institutional_code', $institutionalCode)->exists()) {
                throw ValidationException::withMessages([
                    'institutional_code' => 'El código institucional ya existe.',
                ]);
            }

            $equipment = Equipment::create([
                ...$data,
                'institutional_code' => $institutionalCode,
                'name' => $name,
                'serial_number' => $this->nullableText($data['serial_number'] ?? null),
                'inventory_number' => $this->nullableText($data['inventory_number'] ?? null),
                'service_tag' => $this->nullableText($data['service_tag'] ?? null),
                'created_by' => $creator->id,
                'updated_by' => $creator->id,
            ]);

            $this->auditService->recordCreation($equipment, $creator);

            return $equipment;
        });
    }

    private function nullableText(mixed $value): ?string
    {
        $text = trim((string) ($value ?? ''));

        return $text === '' ? null : $text;
    }
}
