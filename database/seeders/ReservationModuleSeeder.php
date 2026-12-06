<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Department;
use App\Models\ResourceItem;
use App\Models\Space;
use Illuminate\Database\Seeder;

class ReservationModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AcademicYear::query()->updateOrCreate(['year' => (int) now()->year], ['is_active' => true]);

        foreach ([['I', 'I'], ['II', 'II'], ['III', 'III']] as [$name, $code]) {
            AcademicPeriod::query()->updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'is_active' => true],
            );
        }

        foreach ([
            'Dirección de Campus' => 'DIR-CAMPUS',
            'Coordinación Académica' => 'COORD-ACADEMICA',
            'Pastoral Universitaria' => 'PASTORAL',
            'Administración' => 'ADMINISTRACION',
        ] as $name => $code) {
            Department::query()->updateOrCreate(['code' => $code], ['name' => $name, 'is_active' => true]);
        }

        foreach ([
            ['Sala de maestría 1', 'MAE-1', 'Maestrías'],
            ['Sala de maestría 2', 'MAE-2', 'Maestrías'],
            ['Sala de maestría 3', 'MAE-3', 'Maestrías'],
            ['Sala de maestría 4', 'MAE-4', 'Maestrías'],
            ['Campo', 'CAMPO', 'Campo'],
            ['Auditorio', 'AUDITORIO', 'Auditorio'],
            ['Templo', 'TEMPLO', 'Templo'],
            ['Podbordo', 'PODBORDO', 'Área recreativa'],
        ] as [$name, $code, $type]) {
            Space::query()->updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'type' => $type, 'status' => 'active', 'requires_approval' => true],
            );
        }

        foreach ([
            'Baños' => ['requires_quantity' => true, 'requires_description' => false],
            'Mesas' => ['requires_quantity' => true, 'requires_description' => false],
            'Sillas' => ['requires_quantity' => true, 'requires_description' => false],
            'Sonido' => ['requires_quantity' => false, 'requires_description' => false],
            'Área verde' => ['requires_quantity' => false, 'requires_description' => false],
            'Otro' => ['requires_quantity' => false, 'requires_description' => true],
        ] as $name => $attributes) {
            ResourceItem::query()->updateOrCreate(
                ['name' => $name],
                [...$attributes, 'is_active' => true],
            );
        }
    }
}
