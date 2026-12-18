<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MissionGroupingRound extends Model
{
    protected $fillable = [
        'mission_id',
        'mission_date',
        'group_size',
        'mode',
        'status',
        'created_by',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'mission_date' => 'date',
            'published_at' => 'datetime',
        ];
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function groups(): HasMany
    {
        return $this->hasMany(MissionGroup::class, 'grouping_round_id')
            ->orderBy('sort_order');
    }

    public function members(): HasMany
    {
        return $this->hasMany(MissionGroupMember::class, 'grouping_round_id');
    }
}
