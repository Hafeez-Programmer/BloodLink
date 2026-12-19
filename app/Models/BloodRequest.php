<?php

namespace App\Models;

use Database\Factories\BloodRequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BloodRequest extends Model
{
    /** @use HasFactory<BloodRequestFactory> */
    use HasFactory;

    protected $fillable = [
        'requester_id',
        'patient_name',
        'blood_group',
        'units_needed',
        'hospital',
        'city',
        'lat',
        'lng',
        'urgency',
        'status',
        'needed_by',
    ];

    protected function casts(): array
    {
        return [
            'units_needed' => 'integer',
            'lat' => 'decimal:7',
            'lng' => 'decimal:7',
            'needed_by' => 'datetime',
        ];
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(RequestResponse::class, 'request_id');
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class, 'request_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'request_id');
    }
}
