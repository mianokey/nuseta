<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MissionGroupMember extends Model
{
    protected $fillable = [
        'grouping_round_id',
        'mission_group_id',
        'user_id',
    ];

    public function groupingRound(): BelongsTo
    {
        return $this->belongsTo(
            MissionGroupingRound::class,
            'grouping_round_id'
        );
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(MissionGroup::class, 'mission_group_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
