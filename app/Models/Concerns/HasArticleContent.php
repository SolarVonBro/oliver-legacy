<?php

namespace App\Models\Concerns;

use App\Support\TipTapSanitizer;
use App\Support\TipTapText;
use Illuminate\Support\Str;

trait HasArticleContent
{
    protected static function bootHasArticleContent(): void
    {
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = $model->generateUniqueSlug();
            }

            if (empty($model->created_by) && auth()->check()) {
                $model->created_by = auth()->id();
            }
        });

        static::saving(function ($model) {
            if (auth()->check()) {
                $model->updated_by = auth()->id();
            }

            if (is_array($model->content)) {
                $model->content = TipTapSanitizer::sanitize($model->content);
                $model->content_text = TipTapText::extract($model->content);
            }
        });
    }

    public function generateUniqueSlug(): string
    {
        $base = Str::slug($this->name) ?: Str::lower(Str::random(8));
        $slug = $base;
        $suffix = 1;

        while (
            static::query()
                ->where('world_id', $this->world_id)
                ->where('slug', $slug)
                ->when($this->exists, fn ($query) => $query->where($this->getKeyName(), '!=', $this->getKey()))
                ->exists()
        ) {
            $suffix++;
            $slug = "{$base}-{$suffix}";
        }

        return $slug;
    }
}
