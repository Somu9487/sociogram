<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;  // ← CORRECT
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Post extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'caption',
        'location',
        'comments_disabled',
        'like_count_hidden',
        'archived_at'
    ];

    protected $casts = [
        'archived_at' => 'datetime',
        'comments_disabled' => 'boolean',
        'like_count_hidden' => 'boolean',
    ];

    // ========== RELATIONSHIPS ==========

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(PostMedia::class)->orderBy('order');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->whereNull('parent_id')->latest();
    }

    public function bookmarkedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'bookmarks')->withTimestamps();
    }

    public function hashtags(): BelongsToMany
    {
        return $this->belongsToMany(Hashtag::class, 'hashtag_post');
    }

    // ========== HELPER METHODS ==========

    public function isLikedBy(User $user): bool
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }

    public function archive(): void
    {
        $this->archived_at = now();
        $this->save();
    }

    public function unarchive(): void
    {
        $this->archived_at = null;
        $this->save();
    }

    public function isArchived(): bool
    {
        return !is_null($this->archived_at);
    }

    // ========== SCOPES ==========

    public function scopeNotArchived($query)
    {
        return $query->whereNull('archived_at');
    }

    public function scopeArchived($query)
    {
        return $query->whereNotNull('archived_at');
    }
    


    public function scopeVisibleTo($query, ?User $viewer)
    {
        return $query->where(function ($q) use ($viewer) {
            // Public posts logic
            $q->whereHas('user', fn($u) => $u->where('is_private', false))
            ->when($viewer, function ($q) use ($viewer) {
                $q->orWhere('user_id', $viewer->id)
                    ->orWhereHas('user.followers', fn($f) => $f->where('follower_id', $viewer->id)->where('status', 'accepted'));
            });
        })
        // Ensure this line matches the relationship name in User.php
        ->whereDoesntHave('user.blockedBy', fn($b) => $b->where('user_id', $viewer?->id))
        ->when($viewer, function ($q) use ($viewer) {
            $q->whereDoesntHave('user.blockedUsers', fn($b) => $b->where('blocked_user_id', $viewer->id));
        });
    }

}
