<?php

namespace App\Models;

use App\Enums\WorldRole;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use InvalidArgumentException;

#[Fillable(['world_id', 'user_id', 'role', 'can_view', 'can_edit'])]
class EntityPermission extends Model
{
    protected function casts(): array
    {
        return [
            'can_view' => 'boolean',
            'can_edit' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (EntityPermission $permission) {
            if (($permission->user_id === null) === ($permission->role === null)) {
                throw new InvalidArgumentException('EntityPermission must have exactly one of user_id or role set.');
            }

            $grantableRoles = array_map(fn (WorldRole $role) => $role->value, WorldRole::entityGrantable());

            if ($permission->role !== null && ! in_array($permission->role, $grantableRoles, true)) {
                throw new InvalidArgumentException('EntityPermission role must be player or viewer.');
            }

            $permission->subject_key = $permission->user_id !== null
                ? (string) $permission->user_id
                : "role:{$permission->role}";
        });
    }

    public function entityable(): MorphTo
    {
        return $this->morphTo();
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
