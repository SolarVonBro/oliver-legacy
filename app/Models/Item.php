<?php

namespace App\Models;

use App\Enums\EntityVisibility;
use App\Models\Concerns\BelongsToWorld;
use App\Models\Concerns\HasArticleContent;
use App\Models\Concerns\HasEntityAccess;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[Fillable(['world_id', 'name', 'slug', 'excerpt', 'content', 'visibility', 'type', 'owner_character_id', 'current_location_id', 'attributes', 'created_by', 'updated_by'])]
class Item extends Model implements HasMedia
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

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Character::class, 'owner_character_id');
    }

    public function currentLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'current_location_id');
    }
}
