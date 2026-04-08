<?php

namespace App\Repositories;

use App\Contracts\Repositories\NotificationRepositoryInterface;
use App\Models\Notification;

class NotificationRepository implements NotificationRepositoryInterface
{
     public function all($userId)
    {
        return Notification::where('user_id', $userId)
            ->latest()
            ->get();
    }

    public function unread($userId)
    {
        return Notification::where('user_id', $userId)
            ->whereNull('read_at')
            ->latest()
            ->get();
    }

    public function unreadCount($userId)
    {
        return Notification::where('user_id', $userId)
            ->whereNull('read_at')
            ->count();
    }

    public function markAsRead($id, $userId)
    {
        $notification = Notification::where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        $notification->update([
            'read_at' => now()
        ]);

        return $notification;
    }

    public function markAll($userId)
    {
        return Notification::where('user_id', $userId)
            ->whereNull('read_at')
            ->update([
                'read_at' => now()
            ]);
    }

    public function delete($id, $userId)
    {
        $notification = Notification::where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        return $notification->delete();
    }

}
