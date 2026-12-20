<?php

namespace App\Services;

use App\Models\Application;
use App\Notifications\ApplicationStatusUpdated;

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
}
