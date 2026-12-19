<?php

namespace App\Models;

use Database\Factories\BloodBankFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BloodBank extends Model
{
    /** @use HasFactory<BloodBankFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'city',
        'lat',
        'lng',
        'is_verified',
        'contact',
    ];

    protected function casts(): array
    {
        return [
            'lat' => 'decimal:7',
            'lng' => 'decimal:7',
            'is_verified' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function inventory(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }
}
