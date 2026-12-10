<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        // Fetch the authenticated user's latest notifications, paginated by 20.
        $notifications = $request->user()->notifications()->latest()->paginate(20);

        // Count the number of unread notifications for the authenticated user.
        $unreadNotificationsCount = $request->user()->unreadNotifications()->count();

        // Render the notifications view with both the paginated list and unread count.
        return view('notifications.index', compact('notifications', 'unreadNotificationsCount'));
    }

    public function markAsRead(Request $request, string $id): RedirectResponse
    {
        // Find the specific notification belonging to the user and mark it as read.
        $notification = $request->user()->notifications()->whereKey($id)->firstOrFail();
        $notification->markAsRead();

        // Redirect the user back to their previous page.
        return back();
    }

    public function markAllAsRead(Request $request): RedirectResponse
    {
        // Bulk-update all unread notifications for the user by setting the read timestamp.
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        // Redirect the user back to their previous page.
        return back();
    }
}
