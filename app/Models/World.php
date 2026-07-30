<?php

namespace App\Models;

use App\Enums\WorldRole;
use App\Support\TipTapSanitizer;
use App\Support\TipTapText;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[Fillable(['owner_id', 'name', 'slug', 'summary', 'content', 'is_public'])]
class World extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, SoftDeletes;

    protected function casts(): array
    {
        return [
            'content' => 'array',
            'is_public' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (World $world) {
            $world->slug = $world->generateUniqueSlug($world->slug ?: null);
        });

        static::saving(function (World $world) {
            if (is_array($world->content)) {
                $world->content = TipTapSanitizer::sanitize($world->content);
                $world->content_text = TipTapText::extract($world->content);
            }
        });
    }

    public function generateUniqueSlug(?string $base = null): string
    {
        $base = Str::slug($base ?? $this->name) ?: Str::lower(Str::random(8));
        $slug = $base;
        $suffix = 1;

        while (
            static::withTrashed()
                ->where('slug', $slug)
                ->when($this->exists, fn ($query) => $query->where('id', '!=', $this->id))
                ->exists()
        ) {
            $suffix++;
            $slug = "{$base}-{$suffix}";
        }

        return $slug;
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('content-inline');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(WorldUser::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'world_user')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function roleFor(?User $user): ?WorldRole
    {
        if (! $user) {
            return null;
        }

        return $this->memberships()->where('user_id', $user->id)->first()?->role;
    }

    public function races(): HasMany
    {
        return $this->hasMany(Race::class);
    }

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class);
    }

    public function characters(): HasMany
    {
        return $this->hasMany(Character::class);
    }

    public function organizations(): HasMany
    {
        return $this->hasMany(Organization::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function timelines(): HasMany
    {
        return $this->hasMany(Timeline::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function journals(): HasMany
    {
        return $this->hasMany(Journal::class);
    }
}
