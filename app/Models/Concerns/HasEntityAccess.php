<?php

namespace App\Models\Concerns;

use App\Enums\EntityVisibility;
use App\Enums\WorldRole;
use App\Models\EntityPermission;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasEntityAccess
{
    protected static function bootHasEntityAccess(): void
    {
        static::deleting(function ($model) {
            EntityPermission::where('entityable_type', $model->getMorphClass())
                ->where('entityable_id', $model->getKey())
                ->delete();
        });
    }

    public function permissions(): MorphMany
    {
        return $this->morphMany(EntityPermission::class, 'entityable');
    }

    public function viewableBy(User $user): bool
    {
        return $this->resolveAccess($user, 'can_view');
    }

    public function editableBy(User $user): bool
    {
        return $this->resolveAccess($user, 'can_edit');
    }

    protected function resolveAccess(User $user, string $ability): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        $role = $this->world?->roleFor($user);

        if ($role === WorldRole::Master) {
            return true;
        }

        if ($role === null) {
            return false;
        }

        $userGrant = $this->permissions()->where('user_id', $user->id)->first();

        if ($userGrant) {
            return (bool) $userGrant->{$ability};
        }

        $roleGrant = $this->permissions()->whereNull('user_id')->where('role', $role->value)->first();

        if ($roleGrant) {
            return (bool) $roleGrant->{$ability};
        }

        return $this->fallbackAccess($user, $role, $ability);
    }

    protected function fallbackAccess(User $user, WorldRole $role, string $ability): bool
    {
        if ($this->created_by === $user->id) {
            return true;
        }

        if ($ability === 'can_edit') {
            return false;
        }

        $visibility = $this->visibility instanceof EntityVisibility
            ? $this->visibility->value
            : $this->visibility;

        return match ($visibility) {
            'public' => true,
            'players' => in_array($role, [WorldRole::Master, WorldRole::Player], true),
            default => false,
        };
    }
}
