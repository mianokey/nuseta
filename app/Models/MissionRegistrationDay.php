<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MissionRegistrationDay extends Model
{
    use HasFactory;

    protected $fillable = [
        'mission_registration_id',
        'mission_date',
        'is_present',
        'available_for_door_to_door',
    ];

    protected function casts(): array
    {
        return [
            'mission_date' => 'date',
            'is_present' => 'boolean',
            'available_for_door_to_door' => 'boolean',
        ];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(MissionRegistration::class, 'mission_registration_id');
    }
}
