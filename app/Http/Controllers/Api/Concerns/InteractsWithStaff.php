<?php

namespace App\Http\Controllers\Api\Concerns;

use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

trait InteractsWithStaff
{
    public const STAFF_ROLES = [
        'super-admin', 'Restaurant', 'branch',
        'branch-cashier', 'branch-kitchen', 'waiter', 'rider',
    ];

    public const MANAGER_ROLES = ['super-admin', 'Restaurant', 'branch'];

    protected function staffUser(Request $request, ?array $roles = null): User|JsonResponse
    {
        $user = $request->user();
        if (! $user || ! $user->hasAnyRole(self::STAFF_ROLES, 'web')) {
            return $this->fail('Staff access only', 403);
        }
        if ($user->status && $user->status !== 'active') {
            return $this->fail('Your account is not active. Contact admin.', 403);
        }
        if ($roles !== null && ! $user->hasAnyRole($roles, 'web')) {
            return $this->fail('Your role cannot perform this action', 403);
        }

        return $user;
    }

    protected function scopeBranchQuery($query, User $user)
    {
        if ($user->hasRole('super-admin', 'web')) {
            return $query;
        }
        if ($user->hasRole('Restaurant', 'web') && $user->restaurant_id) {
            return $query->where('restaurant_id', $user->restaurant_id);
        }
        if ($user->branch_id) {
            return $query->where('branch_id', $user->branch_id);
        }
        if ($user->restaurant_id) {
            return $query->where('restaurant_id', $user->restaurant_id);
        }

        return $query->whereRaw('1 = 0');
    }

    protected function notifyBranchRoles(
        ?string $restaurantId,
        ?int $branchId,
        array $roles,
        string $type,
        string $title,
        string $body,
        array $data = []
    ): void {
        if (! Schema::hasTable('notifications')) {
            return;
        }

        $users = User::role($roles, 'web')
            ->when($restaurantId, fn ($q) => $q->where('restaurant_id', $restaurantId))
            ->when($branchId, fn ($q) => $q->where(fn ($sub) => $sub->where('branch_id', $branchId)->orWhereNull('branch_id')))
            ->where(fn ($q) => $q->whereNull('status')->orWhere('status', 'active'))
            ->get(['id']);

        foreach ($users as $recipient) {
            AppNotification::create([
                'user_id' => $recipient->id,
                'type' => $type,
                'title' => $title,
                'body' => $body,
                'data' => $data,
            ]);
        }
    }

    protected function notifyUser(int $userId, string $type, string $title, string $body, array $data = []): void
    {
        if (! Schema::hasTable('notifications')) {
            return;
        }

        AppNotification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'data' => $data,
        ]);
    }

    protected function ok(mixed $data, int $status = 200): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $data], $status);
    }

    protected function fail(string $message, int $status = 400): JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message], $status);
    }
}
