<?php

namespace App\Models\Concerns;

use App\Models\World;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToWorld
{
    public function world(): BelongsTo
    {
        return $this->belongsTo(World::class);
    }

    public function scopeForWorld(Builder $query, World|int $world): Builder
    {
        return $query->where('world_id', $world instanceof World ? $world->id : $world);
    }
}
