<?php

namespace App\Policies;

use App\Enums\WorldRole;
use App\Models\User;
use App\Models\World;

class EntityPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, $entity): bool
    {
        return $entity->viewableBy($user);
    }

    public function create(User $user, ?World $world = null): bool
    {
        if (! $world) {
            return true;
        }

        return in_array($world->roleFor($user), [WorldRole::Master, WorldRole::Player], true);
    }

    public function update(User $user, $entity): bool
    {
        return $entity->editableBy($user);
    }

    public function delete(User $user, $entity): bool
    {
        $role = $entity->world?->roleFor($user);

        if ($role === WorldRole::Master) {
            return true;
        }

        return $role === WorldRole::Player && $entity->created_by === $user->id;
    }
}
