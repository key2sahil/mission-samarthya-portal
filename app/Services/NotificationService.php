<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    /**
     * Send an internal notification to a user.
     */
    public static function send(
        int $userId,
        string $title,
        string $message,
        string $type = 'info',
        ?string $module = null,
        ?int $recordId = null
    ): Notification {
        return Notification::create([
            'user_id'    => $userId,
            'title'      => $title,
            'message'    => $message,
            'type'       => $type,
            'module'     => $module,
            'record_id'  => $recordId,
            'is_read'    => false,
            'created_by' => auth()->id(),
        ]);
    }

    /**
     * Send notification to multiple users.
     */
    public static function sendToMany(
        array $userIds,
        string $title,
        string $message,
        string $type = 'info',
        ?string $module = null,
        ?int $recordId = null
    ): void {
        foreach ($userIds as $userId) {
            static::send($userId, $title, $message, $type, $module, $recordId);
        }
    }

    /**
     * Get unread count for a user.
     */
    public static function unreadCount(int $userId): int
    {
        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->where('is_deleted', 0)
            ->count();
    }
}
