<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'description', 'type', 'requires_quantity', 'requires_description', 'is_active', 'observations'])]
class ResourceItem extends Model
{
    use SoftDeletes;

    protected $table = 'resources';

    protected function casts(): array
    {
        return [
            'requires_quantity' => 'boolean',
            'requires_description' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function reservationResources(): HasMany
    {
        return $this->hasMany(ReservationResource::class, 'resource_id');
    }
}
