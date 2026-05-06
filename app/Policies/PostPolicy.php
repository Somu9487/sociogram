<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Kya user post create kar sakta hai? (Hamesha true agar logged in hai)
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Kya user post ko update/edit kar sakta hai?
     */
    public function update(User $user, Post $post): bool
    {
        // Sirf wahi user edit kar sake jisne post daali hai
        return $user->id === $post->user_id;
    }

    /**
     * Kya user post ko delete kar sakta hai?
     */
    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }

    /**
     * Kya user post ko archive kar sakta hai?
     */
    public function archive(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }
}
