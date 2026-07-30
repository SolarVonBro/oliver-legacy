<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class EventCharacter extends Pivot
{
    protected $table = 'event_character';
}
