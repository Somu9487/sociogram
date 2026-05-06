<?php

namespace App\Notifications;

use App\Models\UserNotification;
use App\Models\User;

class SocialNotifications
{
    public static function send($userId, $type, $data)
    {
        UserNotification::create([
            'user_id' => $userId,
            'type' => $type,
            'data' => json_encode($data),
        ]);
    }

    public static function like($postOwnerId, $likerUsername, $postId)
    {
        self::send($postOwnerId, 'like', [
            'message' => "$likerUsername liked your post",
            'post_id' => $postId,
            'username' => $likerUsername
        ]);
    }

    public static function comment($postOwnerId, $commenterUsername, $postId)
    {
        self::send($postOwnerId, 'comment', [
            'message' => "$commenterUsername commented on your post",
            'post_id' => $postId,
            'username' => $commenterUsername
        ]);
    }

    public static function follow($userId, $followerUsername)
    {
        self::send($userId, 'follow', [
            'message' => "$followerUsername started following you",
            'username' => $followerUsername
        ]);
    }
}
