<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MissionGroup extends Model
{
    protected $fillable = [
        'grouping_round_id',
        'name',
        'sort_order',
        'leader_user_id',
    ];

    public function groupingRound(): BelongsTo
    {
        return $this->belongsTo(
            MissionGroupingRound::class,
            'grouping_round_id'
        );
    }

    public function leader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'leader_user_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(MissionGroupMember::class);
    }
}
