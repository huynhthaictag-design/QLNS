<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function markAsRead($id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->where('id', $id)->first();

        if ($notification) {
            $notification->markAsRead();
            $targetUrl = $notification->data['url'] ?? null;
            if ($targetUrl) {
                return redirect($targetUrl);
            }
        }

        return back();
    }

    public function markAllAsRead(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            $user->unreadNotifications->markAsRead();
        }

        return back()->with('status', 'Đã đánh dấu tất cả thông báo là đã đọc.');
    }
}
