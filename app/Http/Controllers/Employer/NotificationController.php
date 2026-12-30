<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $notifications = $user->notifications();

        if ($request->filter === 'unread') {
            $notifications = $user->unreadNotifications();
        } elseif ($request->filter === 'read') {
            $notifications = $user->readNotifications();
        }

        $notifications = $notifications
            ->latest()
            ->paginate(10);

        return view('employer.notifications.index', compact('notifications'));
    }

    public function show(string $id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->where('id', $id)->firstOrFail();

        if ($notification->unread()) {
            $notification->markAsRead();
        }

        $applicationId = $notification->data['application_id'] ?? null;
        $application = $applicationId
            ? Application::with(['career', 'seeker'])
                ->whereHas('career.company', fn ($query) => $query->where('user_id', $user->user_id))
                ->find($applicationId)
            : null;

        return view('employer.notifications.show', compact('notification', 'application'));
    }
}
