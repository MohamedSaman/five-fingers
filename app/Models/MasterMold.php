<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterMold extends Model
{
    use HasFactory;

    protected $fillable = [
        'mold_code',
        'name',
        'category',
        'mold_type',
        'cavity_count',
        'shelf_location',
        'rubber_hardness',
        'shrinkage_rate',
        'status',
        'notes',
        'image_url',
        'created_by',
    ];

    protected $casts = [
        'cavity_count' => 'integer',
        'shrinkage_rate' => 'decimal:2',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function products(): HasMany
    {
        return $this->hasMany(ProductionProduct::class, 'master_mold_id');
    }

    public function getIsMultiDesignAttribute(): bool
    {
        return $this->cavity_count > 1 || $this->products->count() > 1;
    }
}
