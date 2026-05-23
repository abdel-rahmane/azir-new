<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'image',
        'parent_id',
        'meta_title',
        'meta_description',
        'ads_count',
        'sort_order',
        'is_active',
        'show_on_homepage',
        'ai_keywords',
        'popularity_score'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_on_homepage' => 'boolean',
        'ai_keywords' => 'array',
        'popularity_score' => 'decimal:2',
        'ads_count' => 'integer',
        'sort_order' => 'integer'
    ];

    // Relations
    public function ads(): HasMany
    {
        return $this->hasMany(Ad::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOnHomepage($query)
    {
        return $query->where('show_on_homepage', true);
    }

    public function scopeParent($query)
    {
        return $query->whereNull('parent_id');
    }
}