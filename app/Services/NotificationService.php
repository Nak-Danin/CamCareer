<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Interview;
use App\Notifications\ApplicationStatusUpdated;
use App\Notifications\InterviewStatusUpdated;
use App\Notifications\NewApplicationReceived;
use App\Notifications\OfferResponsed;

class NotificationService
{
    public function notifyApplicationStatus(
        Application $application,
        string $newStatus,
        string $event = 'status_updated'
    ): void {

        $user = $application->seeker->user;

        $user->notify(
            new ApplicationStatusUpdated(
                $application,
                $newStatus,
                $event
            )
        );
    }

    public function notifyInterviewStatus(
        Interview $interview,
        string $newStatus,
    ): void {
        $user = $interview->application->seeker->user;
        $user->notify(
            new InterviewStatusUpdated(
                $interview,
                $newStatus
            )
        );
    }

    public function notifyNewApplicationReceived(Application $application): void
    {
        $application->career->company->user->notify(new NewApplicationReceived($application));
    }

    public function notifyOfferResponsed(Application $application, string $status): void
    {
        $application->career->company->user->notify(new OfferResponsed($application, $status));
    }
}
