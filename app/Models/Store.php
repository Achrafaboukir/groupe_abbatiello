<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Store extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'brand_id',
        'core_store_id',
        'name',
        'slug',
        'franchise_number',
        'primary_color',
        'secondary_color',
        'logo',
        'address',
        'city',
        'state',
        'zip_code',
        'phone',
        'email',
        'is_active',
        'project_type',
        'start_date',
        'expected_opening_date',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'start_date' => 'date',
            'expected_opening_date' => 'date',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function coreStore(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'core_store_id');
    }

    public function childStores(): HasMany
    {
        return $this->hasMany(Store::class, 'core_store_id');
    }
}
