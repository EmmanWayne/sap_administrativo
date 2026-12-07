<?php

namespace App\Services\Inventory;

use App\Models\Equipment;
use App\Models\Laboratory;

class EquipmentCodeGenerator
{
    public function generate(Laboratory $laboratory): string
    {
        $suffix = match ($laboratory->code) {
            'LAB-MAC' => 'MAC',
            'LAB-1' => 'LAB1',
            'LAB-2' => 'LAB2',
            'LAB-3' => 'LAB3',
            'LAB-4' => 'LAB4',
            default => mb_strtoupper(str($laboratory->code)->replace(['LAB-', 'LAB'], '')->toString()),
        };

        $prefix = 'SAP-'.$suffix.'-';

        $lastCode = Equipment::withTrashed()
            ->where('institutional_code', 'like', $prefix.'%')
            ->orderByDesc('institutional_code')
            ->value('institutional_code');

        $nextNumber = $lastCode === null
            ? 1
            : ((int) mb_substr($lastCode, mb_strlen($prefix)) + 1);

        return $prefix.mb_str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
