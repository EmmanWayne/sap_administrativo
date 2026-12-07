<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['institutional_code', 'name', 'serial_number', 'inventory_number', 'service_tag', 'laboratory_id', 'brand_id', 'model', 'processor', 'ram', 'storage', 'storage_type', 'operating_system', 'department_id', 'building', 'floor', 'physical_location', 'responsible_user_id', 'status_id', 'condition_id', 'original_status', 'observations', 'created_by', 'updated_by'])]
class Equipment extends Model
{
    use SoftDeletes;

    public function laboratory(): BelongsTo
    {
        return $this->belongsTo(Laboratory::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(EquipmentBrand::class, 'brand_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(EquipmentStatus::class, 'status_id');
    }

    public function condition(): BelongsTo
    {
        return $this->belongsTo(EquipmentCondition::class, 'condition_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function modifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(EquipmentMovement::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(EquipmentPhoto::class);
    }
}
