<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'slug', 'technical_status', 'is_historical', 'is_active'])]
class EquipmentStatus extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'is_historical' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function equipment(): HasMany
    {
        return $this->hasMany(Equipment::class, 'status_id');
    }
}
