<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const COVER_COLORS = [
        'blu' => ['label' => 'Blu notte', 'hex' => '#1B2540'],
        'arancio' => ['label' => 'Arancio', 'hex' => '#F05A24'],
        'verde' => ['label' => 'Verde bosco', 'hex' => '#136846'],
        'mare' => ['label' => 'Blu mare', 'hex' => '#0E7490'],
        'rosa' => ['label' => 'Rosa antico', 'hex' => '#BE5A7A'],
        'viola' => ['label' => 'Viola', 'hex' => '#6D4AA8'],
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'is_blocked',
        'phone',
        'city',
        'region',
        'bio',
        'avatar',
        'cover_color',
        'show_phone',
        'notify_messages',
        'notify_reviews',
        'last_seen_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /** @var array<int, int>|null */
    protected ?array $cachedFavoriteListingIds = null;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_blocked' => 'boolean',
            'show_phone' => 'boolean',
            'notify_messages' => 'boolean',
            'notify_reviews' => 'boolean',
            'last_seen_at' => 'datetime',
        ];
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function conversationsAsBuyer(): HasMany
    {
        return $this->hasMany(Conversation::class, 'buyer_id');
    }

    public function conversationsAsSeller(): HasMany
    {
        return $this->hasMany(Conversation::class, 'seller_id');
    }

    public function reviewsReceived(): HasMany
    {
        return $this->hasMany(Review::class, 'seller_id');
    }

    public function reviewsWritten(): HasMany
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    public function getAvatarUrlAttribute(): ?string
    {
        if (! $this->avatar) {
            return null;
        }

        return Str::startsWith($this->avatar, ['http', 'images/'])
            ? asset($this->avatar)
            : asset('storage/'.$this->avatar);
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $initials = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $initials !== '' ? $initials : 'V';
    }

    public function getCoverHexAttribute(): string
    {
        return self::COVER_COLORS[$this->cover_color]['hex'] ?? self::COVER_COLORS['blu']['hex'];
    }

    public function hasFavorited(int $listingId): bool
    {
        if ($this->cachedFavoriteListingIds === null) {
            $this->cachedFavoriteListingIds = $this->favorites()->pluck('listing_id')->all();
        }

        return in_array($listingId, $this->cachedFavoriteListingIds, true);
    }

    public function unreadMessagesCount(): int
    {
        return Message::query()
            ->whereNull('read_at')
            ->where('sender_id', '!=', $this->id)
            ->whereHas('conversation', function ($query) {
                $query->where('buyer_id', $this->id)->orWhere('seller_id', $this->id);
            })
            ->count();
    }
}
