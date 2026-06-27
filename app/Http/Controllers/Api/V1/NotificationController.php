<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly NotificationService $notificationService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $notifications = $this->notificationService->list($request->all());
        return $this->paginatedSuccess($notifications);
    }

    public function unreadCount(): JsonResponse
    {
        $count = $this->notificationService->unreadCount();
        return $this->success(['count' => $count]);
    }

    public function recent(): JsonResponse
    {
        $notifications = $this->notificationService->recent(5);
        return $this->success($notifications);
    }

    public function markAsRead(int $id): JsonResponse
    {
        $notification = $this->notificationService->markAsRead($id);
        return $this->success($notification, 'Notification marked as read');
    }

    public function markAllAsRead(): JsonResponse
    {
        $count = $this->notificationService->markAllAsRead();
        return $this->success(['marked' => $count], 'All notifications marked as read');
    }

    public function destroy(int $id): JsonResponse
    {
        $this->notificationService->delete($id);
        return $this->success(null, 'Notification deleted');
    }
}
