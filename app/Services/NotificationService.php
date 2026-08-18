<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Result;
use App\Models\Notification;

class NotificationService
{
    public function __construct(
        protected Result $result,
        protected Notification $notificationModel
    ) {}

    // =========================================
    // CREATE NOTIFICATION
    // =========================================
    public function create(
        string $details,
        string $type,
        int $receiver
    ): Result {

        $created = $this->notificationModel->create($details, $type, $receiver);
        if ($created === false) {
            return $this->result->error('Failed to create notification', 500);
        }

        return $this->result->success('Notification created', 201);
    }

    // =========================================
    // COUNT ALL NOTIFICATIONS
    // =========================================
    public function countAll(): Result
    {
        $count = $this->notificationModel->countAll();

        return $this->result->success('All notifications counted', ['count' => $count]);
    }

    // =========================================
    // COUNT ALL NOTIFICATIONS BY ID
    // =========================================
    public function countAllById(
        int $userId
    ): Result {

        $count = $this->notificationModel->countAllById($userId);

        return $this->result->success('All notifications counted', ['count' => $count]);
    }

    // =========================================
    // COUNT UNREAD NOTIFICATIONS BY ID
    // =========================================
    public function countUnreadById(
        int $userId
    ): Result {

        $count = $this->notificationModel->countUnreadById($userId);

        return $this->result->success('Unread notifications counted', ['count' => $count]);
    }

    // =========================================
    // GET UNREAD NOTIFICATIONS
    // =========================================
    public function getUnread(
        int $userId, 
        int $limit, 
        int $offset
    ): Result {

        $notifications = $this->notificationModel->getUnreadById($userId, $limit, $offset);
        if ($notifications === false) {
           return $this->result->error('Failed to fetch notifications', 400);
        }

        return $this->result->success('Unread notifications fetched', ['notifications' => $notifications]);
    }

    // =========================================
    // GET NOTIFICATIONS BY ID
    // =========================================
    public function fetchById(
        int $userId, 
        int $limit, 
        int $offset
    ): Result {

        $notifications = $this->notificationModel->getAllById($userId, $limit, $offset);
        if ($notifications === false) {
           return $this->result->error('Failed to fetch notifications', 400);
        }

        return $this->result->success('Notifications fetched', ['notifications' => $notifications]);
    }

    // =========================================
    // MARK NOTIFICATION AS READ
    // =========================================
    public function markAsRead(
        int $userId
    ): Result {

        $marked = $this->notificationModel->markAsRead($userId);
        if ($marked === false) {
            return $this->result->error('Failed to mark as read', 500);
        }
        
        return $this->result->success('Notification marked as read');
    }
}
