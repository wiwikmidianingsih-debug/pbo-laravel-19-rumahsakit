<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Patient extends Model
{
    protected $fillable = [
        'nik',
        'name',
        'gender',
        'birth_date',
        'phone',
        'address',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_date?->age;
    }
}
