<?php

namespace App\Models;

use App\Events\PostPublished;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    protected $attributes = [
        'is_published' => false,
    ];

    protected $fillable = [
        'category_id',
        'title',
        'body',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function saveWithTags(array $attributes, ?array $tagIds): void
    {
        $this->getConnection()->transaction(function () use ($attributes, $tagIds): void {
            $wasPublished = $this->is_published;

            $this->fill($attributes);

            if ($this->published_at?->isFuture()) {
                $this->is_published = false;
            } elseif ($this->is_published) {
                $this->published_at ??= now();
            } else {
                $this->published_at = null;
            }

            $this->save();

            if ($tagIds !== null) {
                $this->tags()->sync($tagIds);
            }

            if (! $wasPublished && $this->is_published) {
                PostPublished::dispatch($this);
            }
        });
    }

    public function isPublished(): bool
    {
        return $this->is_published && $this->published_at !== null && $this->published_at <= now();
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->where('published_at', '<=', now());
    }

    public function scopeInCategory(Builder $query, int $categoryId): void
    {
        $query->where('category_id', $categoryId);
    }
}
