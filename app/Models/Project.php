<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'tech',
        'link',
        'status',
        'project_date',
        'thumbnail',
        'category_id',
        'tech_id',
    ];

    protected static function booted()
    {
        static::saving(function ($project) {
            if (empty($project->slug) && ! empty($project->title)) {
                $baseSlug = Str::slug($project->title);
                $slug = $baseSlug;
                $counter = 1;
                while (static::where('slug', $slug)->where('id', '!=', $project->id ?? 0)->exists()) {
                    $slug = "{$baseSlug}-{$counter}";
                    $counter++;
                }
                $project->slug = $slug;
            }
        });

        static::saved(fn () => Cache::forget('portfolio.featured'));
        static::deleted(fn () => Cache::forget('portfolio.featured'));
        static::restored(fn () => Cache::forget('portfolio.featured'));
        static::forceDeleted(fn () => Cache::forget('portfolio.featured'));
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function technology()
    {
        return $this->belongsTo(Technology::class, 'tech_id');
    }

    public function images()
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order');
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', 'draft');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeTrash(Builder $query): Builder
    {
        return $query->onlyTrashed();
    }
}
