<?php

namespace App\Models;

use Database\Factories\DonorFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donor extends Model
{
    /** @use HasFactory<DonorFactory> */
    use HasFactory;

    public const BLOOD_GROUPS = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];

    protected $fillable = [
        'user_id',
        'blood_group',
        'last_donation_date',
        'is_available',
        'contact_visibility',
    ];

    protected function casts(): array
    {
        return [
            'last_donation_date' => 'date',
            'is_available' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function requestResponses(): HasMany
    {
        return $this->hasMany(RequestResponse::class);
    }

    public function badges(): HasMany
    {
        return $this->hasMany(Badge::class);
    }

    public function isEligible(?int $cooldownDays = null): bool
    {
        $days = $cooldownDays ?? (int) config('bloodlink.eligibility_cooldown_days', 90);

        if ($this->last_donation_date === null) {
            return true;
        }

        return $this->last_donation_date->copy()->addDays($days)->isPast();
    }
}
