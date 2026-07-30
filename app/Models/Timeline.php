<?php

namespace App\Models;

use App\Enums\EntityVisibility;
use App\Models\Concerns\BelongsToWorld;
use App\Models\Concerns\HasArticleContent;
use App\Models\Concerns\HasEntityAccess;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[Fillable(['world_id', 'name', 'slug', 'excerpt', 'content', 'visibility', 'attributes', 'created_by', 'updated_by'])]
class Timeline extends Model implements HasMedia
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

    public function events(): HasMany
    {
        return $this->hasMany(Event::class)->orderBy('sort_order');
    }
}
