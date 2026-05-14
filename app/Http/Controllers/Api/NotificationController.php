<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead($id)
    {
        $notification = Notification::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead()
    {
        $user = Auth::user();
        \App\Services\NotificationService::markAllAsRead($user);

        return response()->json(['success' => true]);
    }

    /**
     * Get unread notifications count.
     */
    public function unreadCount()
    {
        $count = \App\Services\NotificationService::getUnreadCount(Auth::user());
        
        return response()->json(['count' => $count]);
    }

    /**
     * Get recent notifications.
     */
    public function recent()
    {
        $notifications = Auth::user()
            ->notifications()
            ->take(5)
            ->get();

        return response()->json([
            'notifications' => $notifications->map(function($notification) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'url' => $notification->url,
                    'is_read' => $notification->is_read,
                    'created_at' => $notification->getFormattedCreatedAt(),
                    'icon' => $notification->getIcon(),
                    'color' => $notification->getColor(),
                ];
            })
        ]);
    }

    /**
     * Get all notifications for the user.
     */
    public function index()
    {
        $notifications = Auth::user()
            ->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'notifications' => $notifications->map(function($notification) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'url' => $notification->url,
                    'is_read' => $notification->is_read,
                    'created_at' => $notification->created_at->toISOString(),
                    'type' => $notification->type,
                ];
            })
        ]);
    }

    /**
     * Check for new notifications.
     */
    public function checkNew()
    {
        $unreadCount = \App\Services\NotificationService::getUnreadCount(Auth::user());
        $lastChecked = session('last_notification_check', now()->subMinutes(30));
        
        $hasNew = Auth::user()
            ->notifications()
            ->where('created_at', '>', $lastChecked)
            ->exists();
        
        session(['last_notification_check' => now()]);
        
        return response()->json([
            'success' => true,
            'hasNew' => $hasNew,
            'unreadCount' => $unreadCount
        ]);
    }
}
