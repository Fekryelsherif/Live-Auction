<?php

namespace App\Contracts\Services;

interface NotificationServiceInterface
{
 public function all($userId);
 public function unreadCount($userId);
 public function markAsRead($id,$userId);
 public function markAll($userId);
 public function delete($id,$userId);
}