<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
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
                'link' => $n->link,
                'unread' => $n->read_at === null,
                'created_at' => $n->created_at->diffForHumans(),
            ]);

        $unreadCount = $user->appNotifications()->whereNull('read_at')->count();

        return response()->json([
            'unread_count' => $unreadCount,
            'items' => $items,
        ]);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $request->user()->appNotifications()->whereNull('read_at')->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }
}
