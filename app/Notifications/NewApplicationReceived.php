<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewApplicationReceived extends Notification
{
    use Queueable;

    public function __construct(public Application $application) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'New Application Received',
            'message' => $this->application->seeker->first_name.' '.
                $this->application->seeker->last_name.' applied for '.
                $this->application->career->title.'.',
            'application_id' => $this->application->id,
            'career_id' => $this->application->career_id,
            'status' => $this->application->status,
        ];
    }
}
