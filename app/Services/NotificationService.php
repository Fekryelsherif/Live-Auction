<?php
namespace App\Services;

use App\Contracts\Repositories\NotificationRepositoryInterface;
use App\Contracts\Services\NotificationServiceInterface;

class NotificationService implements NotificationServiceInterface
{
    public $repo;
    public function __construct(NotificationRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function all($userId)
    {
        return $this->repo->all($userId);
    }

    public function unreadCount($userId)
    {
        return $this->repo->unreadCount($userId);
    }

    public function markAsRead($id, $userId)
    {
        return $this->repo->markAsRead($id, $userId);
    }

    public function markAll($userId)
    {
        return $this->repo->markAll($userId);
    }

    public function delete($id, $userId)
    {
        return $this->repo->delete($id, $userId);
    }
}