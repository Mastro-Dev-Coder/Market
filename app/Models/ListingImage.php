<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ListingImage extends Model
{
    protected $fillable = [
        'listing_id',
        'path',
        'sort_order',
    ];

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function getUrlAttribute(): string
    {
        if (Str::startsWith($this->path, ['http://', 'https://', 'images/'])) {
            return asset($this->path);
        }

        return asset('storage/'.$this->path);
    }

    public function deleteFile(): void
    {
        if (! Str::startsWith($this->path, ['http://', 'https://', 'images/'])) {
            Storage::disk('public')->delete($this->path);
        }
    }
}
