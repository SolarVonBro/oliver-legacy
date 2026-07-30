<?php

namespace App\Models;

use App\Enums\EntityVisibility;
use App\Models\Concerns\BelongsToWorld;
use App\Models\Concerns\HasArticleContent;
use App\Models\Concerns\HasEntityAccess;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[Fillable(['world_id', 'name', 'slug', 'excerpt', 'content', 'visibility', 'attributes', 'created_by', 'updated_by'])]
class Race extends Model implements HasMedia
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

    public function characters(): BelongsToMany
    {
        return $this->belongsToMany(Character::class, 'character_race')->withTimestamps();
    }
}
