<?php

namespace App\Models;

use App\Enums\EntityVisibility;
use App\Models\Concerns\BelongsToWorld;
use App\Models\Concerns\HasArticleContent;
use App\Models\Concerns\HasEntityAccess;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[Fillable([
    'world_id', 'name', 'slug', 'excerpt', 'content', 'visibility',
    'status', 'birth_date', 'death_date', 'age', 'gender', 'current_location_id', 'attributes',
    'created_by', 'updated_by',
])]
class Character extends Model implements HasMedia
{
    use BelongsToWorld, HasArticleContent, HasEntityAccess, InteractsWithMedia;

    protected function casts(): array
    {
        return [
            'content' => 'array',
            'attributes' => 'array',
            'visibility' => EntityVisibility::class,
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('gallery');
    }

    public function currentLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'current_location_id');
    }

    public function races(): BelongsToMany
    {
        return $this->belongsToMany(Race::class, 'character_race')->withTimestamps();
    }

    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class, 'character_organization')
            ->using(CharacterOrganization::class)
            ->withPivot('role', 'is_leader')
            ->withTimestamps();
    }

    public function ownedItems(): HasMany
    {
        return $this->hasMany(Item::class, 'owner_character_id');
    }

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_character')
            ->using(EventCharacter::class)
            ->withPivot('role')
            ->withTimestamps();
    }

    public function journals(): HasMany
    {
        return $this->hasMany(Journal::class, 'author_character_id');
    }
}
