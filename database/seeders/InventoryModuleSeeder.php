<?php

namespace Database\Seeders;

use App\Models\EquipmentBrand;
use App\Models\EquipmentCondition;
use App\Models\EquipmentStatus;
use App\Models\Laboratory;
use Illuminate\Database\Seeder;

class InventoryModuleSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['LAB-MAC', 'Laboratorio Mac'],
            ['LAB-1', 'Laboratorio 1'],
            ['LAB-2', 'Laboratorio 2'],
            ['LAB-3', 'Laboratorio 3'],
            ['LAB-4', 'Laboratorio 4'],
        ] as [$code, $name]) {
            Laboratory::query()->updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'description' => $name, 'status' => 'active'],
            );
        }

        foreach (['MAC', 'Dell', 'HP', 'Lenovo', 'Acer', 'Asus', 'Samsung', 'Generica'] as $brand) {
            EquipmentBrand::query()->updateOrCreate(['name' => $brand], ['is_active' => true]);
        }

        foreach ([
            ['Funcional', 'funcional', 'funcional'],
            ['No funcional', 'no-funcional-normalizado', 'no_funcional'],
            ['En diagnóstico', 'en-diagnostico', 'diagnostico'],
            ['En reparación', 'en-reparacion', 'reparacion'],
            ['Retirado', 'retirado', 'retirado'],
        ] as [$name, $slug, $technicalStatus]) {
            EquipmentStatus::query()->updateOrCreate(
                ['name' => $name],
                ['slug' => $slug, 'technical_status' => $technicalStatus, 'is_historical' => false, 'is_active' => true],
            );
        }

        foreach ([
            'FUNCIONAL OBSOLETO' => ['slug' => 'funcional-obsoleto-mayusculas', 'technical_status' => 'funcional'],
            'Funcional Óptimo' => ['slug' => 'funcional-optimo', 'technical_status' => 'funcional'],
            'No Funcional / Disco Duro' => ['slug' => 'no-funcional-disco-duro', 'technical_status' => 'no_funcional'],
            'No Funcional Obsoleto' => ['slug' => 'no-funcional-obsoleto', 'technical_status' => 'no_funcional'],
            'Funcional Obsoleto' => ['slug' => 'funcional-obsoleto', 'technical_status' => 'funcional'],
            'No Enciende' => ['slug' => 'no-enciende', 'technical_status' => 'no_funcional'],
            'No Funcional' => ['slug' => 'no-funcional-historico', 'technical_status' => 'no_funcional'],
        ] as $historicalName => $attributes) {
            EquipmentStatus::query()->updateOrCreate(
                ['name' => $historicalName],
                ['slug' => $attributes['slug'], 'technical_status' => $attributes['technical_status'], 'is_historical' => true, 'is_active' => true],
            );
        }

        foreach ([
            ['Óptimo', 'optimo'],
            ['Obsoleto', 'obsoleto'],
            ['Sin clasificar', 'sin-clasificar'],
        ] as [$name, $slug]) {
            EquipmentCondition::query()->updateOrCreate(['slug' => $slug], ['name' => $name, 'is_active' => true]);
        }
    }
}
