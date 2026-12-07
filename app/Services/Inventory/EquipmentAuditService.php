<?php

namespace App\Services\Inventory;

use App\Models\Equipment;
use App\Models\User;

class EquipmentAuditService
{
    public function recordCreation(Equipment $equipment, User $user): void
    {
        $equipment->movements()->create([
            'user_id' => $user->id,
            'action' => 'created',
            'new_value' => $equipment->institutional_code,
            'observation' => 'Equipo registrado en el inventario.',
        ]);
    }

    public function recordChanges(Equipment $equipment, User $user, array $original): void
    {
        $fields = [
            'laboratory_id' => 'Laboratorio',
            'physical_location' => 'Ubicación física',
            'brand_id' => 'Marca',
            'model' => 'Modelo',
            'ram' => 'Memoria RAM',
            'storage' => 'Almacenamiento',
            'storage_type' => 'Tipo de almacenamiento',
            'operating_system' => 'Sistema operativo',
            'status_id' => 'Estado',
            'condition_id' => 'Condición tecnológica',
            'responsible_user_id' => 'Responsable',
            'observations' => 'Observaciones',
        ];

        foreach ($fields as $field => $label) {
            $oldValue = $original[$field] ?? null;
            $newValue = $equipment->{$field};

            if ((string) $oldValue === (string) $newValue) {
                continue;
            }

            $equipment->movements()->create([
                'user_id' => $user->id,
                'action' => 'updated',
                'field' => $label,
                'old_value' => $oldValue === null ? null : (string) $oldValue,
                'new_value' => $newValue === null ? null : (string) $newValue,
                'observation' => 'Modificación registrada desde el inventario.',
            ]);
        }

        $equipment->update(['updated_by' => $user->id]);
    }
}
