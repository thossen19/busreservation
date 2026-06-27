<?php

namespace App\Services;

use App\Models\Notification;
use Illuminate\Pagination\LengthAwarePaginator;

class NotificationService
{
    public function list(array $filters = []): LengthAwarePaginator
    {
        $perPage = $filters['per_page'] ?? 20;
        $userId = auth()->id();

        $query = Notification::forUser($userId);

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['is_read'])) {
            $query->where('is_read', filter_var($filters['is_read'], FILTER_VALIDATE_BOOLEAN));
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function unreadCount(): int
    {
        return Notification::forUser(auth()->id())->unread()->count();
    }

    public function recent(int $limit = 5): array
    {
        return Notification::forUser(auth()->id())
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    public function markAsRead(int $id): ?Notification
    {
        $notification = Notification::forUser(auth()->id())->findOrFail($id);
        $notification->update(['is_read' => true, 'read_at' => now()]);
        return $notification;
    }

    public function markAllAsRead(): int
    {
        return Notification::forUser(auth()->id())->unread()->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    public function create(array $data): Notification
    {
        return Notification::create($data);
    }

    public function delete(int $id): bool
    {
        return Notification::forUser(auth()->id())->findOrFail($id)->delete();
    }
}
