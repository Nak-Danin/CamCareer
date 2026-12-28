<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OfferResponsed extends Notification
{
    use Queueable;

    public function __construct(
        public Application $application,
        public string $status
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $accepted = $this->status === 'hired';

        return [
            'title' => $accepted ? 'Job Offer Accepted' : 'Job Offer Declined',
            'message' => $this->application->seeker->first_name.' '.
                $this->application->seeker->last_name.
                ($accepted ? ' accepted' : ' declined').
                ' the offer for '.$this->application->career->title.'.',
            'application_id' => $this->application->id,
            'career_id' => $this->application->career_id,
            'status' => $this->status,
        ];
    }
}
