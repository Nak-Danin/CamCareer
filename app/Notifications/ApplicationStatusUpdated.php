<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ApplicationStatusUpdated extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Application $application,
        public string $status,
        public string $event = 'status_updated'
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => match ($this->event) {
                'offer_revoked' => 'Job Offer Revoked',
                default => 'Application Status Updated',
            },

            'message' => match ($this->event) {
                'offer_revoked' => 'The employer has revoked your previous job offer. Your application has returned to the interview stage.',

                default => match ($this->status) {
                    'shortlisted' => 'Your application has been shortlisted.',
                    'interview' => 'You have been invited for an interview.',
                    'offered' => 'You have received a job offer.',
                    'rejected' => 'Your application was rejected.',
                    default => 'Your application status has been updated.',
                },
            },
            'company_name' => $this->application->career->company->company_name,
            'job_title' => $this->application->career->title,
            'application_id' => $this->application->id,
            'status' => $this->status,
            'event' => $this->event,
        ];
    }
}
