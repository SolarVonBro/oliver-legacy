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

#[Fillable(['world_id', 'name', 'slug', 'excerpt', 'content', 'visibility', 'type', 'parent_organization_id', 'attributes', 'created_by', 'updated_by'])]
class Organization extends Model implements HasMedia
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

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_organization_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_organization_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Character::class, 'character_organization')
            ->using(CharacterOrganization::class)
            ->withPivot('role', 'is_leader')
            ->withTimestamps();
    }

    public function leaders(): BelongsToMany
    {
        return $this->members()->wherePivot('is_leader', true);
    }
}
