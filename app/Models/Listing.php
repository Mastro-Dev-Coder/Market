<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'price',
        'condition',
        'region',
        'city',
        'postal_code',
        'phone',
        'show_phone',
        'negotiable',
        'shipping',
        'status',
        'is_featured',
        'featured_until',
        'views_count',
        'published_at',
        'sold_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'show_phone' => 'boolean',
            'negotiable' => 'boolean',
            'shipping' => 'boolean',
            'is_featured' => 'boolean',
            'featured_until' => 'datetime',
            'published_at' => 'datetime',
            'sold_at' => 'datetime',
            'views_count' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ListingImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('status', '!=', 'suspended');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true)
            ->where(function (Builder $query) {
                $query->whereNull('featured_until')->orWhere('featured_until', '>', now());
            });
    }

    public function getImageUrlAttribute(): string
    {
        return $this->images->first()?->url ?? asset('images/placeholder.svg');
    }

    public function getIsFreeAttribute(): bool
    {
        return (float) $this->price <= 0;
    }

    public function getPriceLabelAttribute(): string
    {
        if ($this->is_free) {
            return 'Regalo';
        }

        $price = (float) $this->price;
        $decimals = abs($price - round($price)) > 0.001 ? 2 : 0;

        return '€ '.number_format($price, $decimals, ',', '.');
    }

    public function getConditionLabelAttribute(): string
    {
        return config('vicino.conditions.'.$this->condition, ucfirst($this->condition));
    }

    public function getStatusLabelAttribute(): string
    {
        return config('vicino.statuses.'.$this->status, $this->status);
    }

    public function getIsFeaturedNowAttribute(): bool
    {
        return $this->is_featured && ($this->featured_until === null || $this->featured_until->isFuture());
    }
}
