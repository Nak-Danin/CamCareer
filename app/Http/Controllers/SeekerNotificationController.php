<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SeekerNotificationController extends Controller
{
    public function index(Request $request)
    {
        /** @var notifications() */
        $user = Auth::user();
        $notifications = $user->notifications();
        if ($request->filter === 'unread') {
            $notifications = $user->unreadNotifications();
        } elseif ($request->filter === 'read') {
            $notifications = $user->readNotifications();
        }
        // $notifications->update([
        //     'read_at' => null
        // ]);
        $notifications = $notifications
            ->latest()
            ->paginate(10);

        return view('careers.seeker.notifications.index', compact('notifications'));
    }
    public function show(string $id)
    {
        /** @var notifications() */
        $user = Auth::user();
        $notification = $user->notifications()->where('id', $id)->firstOrFail();
        if ($notification->unread()) {
            $notification->markAsRead();
        }
        // Retrieve related application
        $application = Application::with('career')
            ->findOrFail($notification->data['application_id']);
        $career = $application->career;
        return view('careers.seeker.notifications.show', compact('notification', 'career'));
    }
}
