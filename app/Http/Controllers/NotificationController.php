<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Request;
use App\Http\Response;
use App\Services\NotificationService;

class NotificationController extends Controller
{
    public function __construct(
        protected Response $response,
        protected NotificationService $service
    ) {}

    // =========================================
    // CREATE NOTIFICATION
    // =========================================
    public function create(Request $request): Response
    {
        $result = $this->service->create(
            $request->input('details'),
            $request->input('type'),
            (int) $request->input('receiver')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // COUNT ALL NOTIFICATIONS
    // =========================================
    public function countAll(): Response
    {
        $result = $this->service->countAll();

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // COUNT ALL NOTIFICATIONS BY ID
    // =========================================
    public function countAllById(Request $request): Response
    {
        $userId = $request->user()['id'];
        $result = $this->service->countAllById($userId);

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // COUNT UNREAD NOTIFICATIONS BY ID
    // =========================================
    public function countUnreadById(Request $request): Response
    {
        $userId = $request->user()['id'];
        $result = $this->service->countUnreadById($userId);

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // GET UNREAD NOTIFICATIONS
    // =========================================
    public function getUnread(Request $request): Response
    {
        $limit  = (int) $request->input('limit') ?? 20;
        $offset = (int) $request->input('offset') ?? 0;

        $userId = $request->user()['id'];
        $result = $this->service->getUnreadById($userId, $limit, $offset);

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // GET NOTIFICATIONS BY ID
    // =========================================
    public function fetchById(Request $request): Response
    {
        $limit  = (int) $request->input('limit') ?? 20;
        $offset = (int) $request->input('offset') ?? 0;

        $userId = $request->user()['id'];
        $result = $this->service->fetchById($userId, $limit, $offset);

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // MARK NOTIFICATION AS READ
    // =========================================
    public function markAsRead(Request $request): Response
    {
        $userId = $request->user()['id'];
        $result = $this->service->markAsRead($userId);

        return $this->response->json($result->toArray(), $result->status());
    }
}
