<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function poll(Request $request): JsonResponse
    {
        $user = $request->user();
        $items = $user->appNotifications()
            ->take(10)
            ->get()
            ->map(fn (UserNotification $n) => [
                'id' => $n->id,
                'title' => $n->displayTitle(),
                'body' => $n->displayBody(),
                'link' => route('notifications.open', $n),
                'target' => $n->resolvedTargetUrl($user),
                'unread' => $n->read_at === null,
                'created_at' => $n->created_at->diffForHumans(),
            ]);

        $unreadCount = $user->appNotifications()->whereNull('read_at')->count();

        return response()->json([
            'unread_count' => $unreadCount,
            'items' => $items,
        ]);
    }

    public function open(Request $request, UserNotification $notification): RedirectResponse
    {
        $user = $request->user();
        abort_unless((int) $notification->user_id === (int) $user->id, 403);

        if ($notification->read_at === null) {
            $notification->update(['read_at' => now()]);
        }

        return redirect()->to($notification->resolvedTargetUrl($user));
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $request->user()->appNotifications()->whereNull('read_at')->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }
}
