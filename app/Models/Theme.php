<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Theme extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'font_family',
        'background_color',
        'primary_color',
        'secondary_color',
        'text_color',
    ];

    public function brands(): HasMany
    {
        return $this->hasMany(Brand::class);
    }
}
