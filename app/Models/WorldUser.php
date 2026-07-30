<?php

namespace App\Models;

use App\Enums\WorldRole;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['world_id', 'user_id', 'role'])]
class WorldUser extends Model
{
    protected $table = 'world_user';

    protected function casts(): array
    {
        return [
            'role' => WorldRole::class,
        ];
    }

    public function world(): BelongsTo
    {
        return $this->belongsTo(World::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
