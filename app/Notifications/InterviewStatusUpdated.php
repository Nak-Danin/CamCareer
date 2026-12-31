<?php

namespace App\Notifications;

use App\Models\Interview;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class InterviewStatusUpdated extends Notification
{
    use Queueable;

    protected Interview $interview;

    protected string $status;

    public function __construct(Interview $interview, string $status)
    {
        $this->interview = $interview;
        $this->status = $status;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $career = $this->interview->application->career;
        $jobTitle = $career->title;
        $companyName = $career->company->company_name;
        $roundNumber = $this->interview->roundNumber();
        $message = match ($this->status) {
            'scheduled' => "Your round {$roundNumber} interview for {$jobTitle} has been scheduled.",
            'rescheduled' => 'Your interview has been rescheduled.',
            'completed' => 'Your interview has been completed.',
            'cancelled' => 'Your interview has been cancelled.',
            default => 'Your interview status has been updated.',
        };

        return [
            'interview_id' => $this->interview->interview_id,
            'application_id' => $this->interview->application_id,
            'company_name' => $companyName,
            'job_title' => $jobTitle,
            'status' => $this->status,
            'interview_round' => $roundNumber,
            'interview_date' => $this->interview->interview_date,
            'interview_time' => $this->interview->interview_time,
            'location' => $this->interview->location,
            'meeting_link' => $this->interview->meeting_link,
            'title' => $this->status === 'scheduled' ? 'New Interview Scheduled' : 'Interview Status Updated',
            'message' => $message,
        ];
    }
}
