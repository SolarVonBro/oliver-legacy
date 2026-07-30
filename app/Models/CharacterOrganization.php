<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CharacterOrganization extends Pivot
{
    protected $table = 'character_organization';

    protected function casts(): array
    {
        return [
            'is_leader' => 'boolean',
        ];
    }
}
