<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\HasName;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements HasName
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'brand_id',
        'store_id',
        'first_name',
        'last_name',
        'email',
        'password',
        'role',
        'user_code',
        'is_active',
        'hired_at',
        'terminated_at',
        'termination_reason',
        'is_work_stoppage',
        'work_stoppage_start_date',
        'work_stoppage_end_date',
        'birth_date',
        'locale',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_work_stoppage' => 'boolean',
            'hired_at' => 'date',
            'terminated_at' => 'date',
            'work_stoppage_start_date' => 'date',
            'work_stoppage_end_date' => 'date',
            'birth_date' => 'date',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function getFullNameAttribute(): string
    {
        // Use a computed accessor so UI tables can reuse one readable name field.
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getFilamentName(): string
    {
        return $this->full_name !== '' ? $this->full_name : $this->email;
    }

    public function getNameAttribute(): string
    {
        // Keep compatibility with packages still reading the legacy `name` field.
        return $this->getFilamentName();
    }
}
