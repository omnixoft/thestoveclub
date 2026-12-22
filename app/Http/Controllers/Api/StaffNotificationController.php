<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\InteractsWithStaff;
use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StaffNotificationController extends Controller
{
    use InteractsWithStaff;

    public function index(Request $request): JsonResponse
    {
        $user = $this->staffUser($request);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $notifications = AppNotification::where('user_id', $user->id)
            ->latest()
            ->limit(50)
            ->get();

        return $this->ok([
            'unread_count' => AppNotification::where('user_id', $user->id)->whereNull('read_at')->count(),
            'notifications' => $notifications->map(fn (AppNotification $n) => [
                'id' => $n->id,
                'type' => $n->type,
                'title' => $n->title,
                'body' => $n->body,
                'data' => $n->data,
                'read_at' => $n->read_at?->toIso8601String(),
                'created_at' => $n->created_at?->toIso8601String(),
            ])->values(),
        ]);
    }

    public function markRead(Request $request, int $id): JsonResponse
    {
        $user = $this->staffUser($request);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $notification = AppNotification::where('user_id', $user->id)->find($id);
        if (! $notification) {
            return $this->fail('Notification not found', 404);
        }

        if (! $notification->read_at) {
            $notification->read_at = now();
            $notification->save();
        }

        return $this->ok(['id' => $notification->id, 'read_at' => $notification->read_at?->toIso8601String()]);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $user = $this->staffUser($request);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        AppNotification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return $this->ok(['message' => 'All notifications marked as read']);
    }
}
