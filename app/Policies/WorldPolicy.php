<?php

namespace App\Policies;

use App\Enums\WorldRole;
use App\Models\User;
use App\Models\World;

class WorldPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, World $world): bool
    {
        return $world->is_public || $world->roleFor($user) !== null;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, World $world): bool
    {
        return $world->roleFor($user) === WorldRole::Master;
    }

    public function manageMembers(User $user, World $world): bool
    {
        return $world->roleFor($user) === WorldRole::Master;
    }

    public function delete(User $user, World $world): bool
    {
        return $world->roleFor($user) === WorldRole::Master;
    }

    /**
     * Permanent, cascading delete. Deliberately narrower than a soft `delete`.
     */
    public function forceDelete(User $user, World $world): bool
    {
        return $world->owner_id === $user->id;
    }
}
