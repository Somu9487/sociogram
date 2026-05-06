<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = [];

    /**
     * Users participating in this conversation.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'conversation_user')
                    ->withPivot('last_read_at')
                    ->withTimestamps();
    }

    /**
     * All messages in this conversation.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->latest();
    }

    /**
     * Get the other participant in a 1-on-1 conversation.
     */
    public function otherParticipant(User $currentUser): ?User
    {
        return $this->users()->where('users.id', '!=', $currentUser->id)->first();
    }

    /**
     * Check if a user is part of this conversation.
     */
    public function hasUser(User $user): bool
    {
        return $this->users()->where('user_id', $user->id)->exists();
    }

    /**
     * Mark messages as read for a specific user.
     */
    public function markAsReadForUser(User $user): void
    {
        $this->users()->updateExistingPivot($user->id, ['last_read_at' => now()]);
        $this->messages()->where('user_id', '!=', $user->id)->update(['is_read' => true]);
    }

    /**
     * Get unread count for a user.
     */
    public function unreadCountForUser(User $user): int
    {
        $lastRead = $this->users()->where('user_id', $user->id)->first()?->pivot->last_read_at;
        return $this->messages()
                    ->where('user_id', '!=', $user->id)
                    ->when($lastRead, fn($q) => $q->where('created_at', '>', $lastRead))
                    ->count();
    }
}
