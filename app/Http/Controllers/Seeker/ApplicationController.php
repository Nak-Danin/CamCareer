<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Career;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ApplicationController extends Controller
{
    public function store(Career $career, NotificationService $notificationService)
    {
        $seeker = Auth::user()->seeker;
        abort_unless($seeker, 404);
        $newApplication = [
            'career_id' => $career->career_id,
            'seeker_id' => $seeker->seeker_id,
            'status' => 'applied',
        ];
        DB::transaction(function () use ($newApplication, $notificationService): void {
            $application = Application::create($newApplication);
            $notificationService->notifyNewApplicationReceived($application);
        });

        return back()->with('success', 'Applied to Job successfully');
    }

    public function acceptOffer(Application $application, NotificationService $notificationService)
    {
        return $this->respondToOffer($application, 'hired', $notificationService);
    }

    public function declineOffer(Application $application, NotificationService $notificationService)
    {
        return $this->respondToOffer($application, 'withdrawn', $notificationService);
    }

    private function respondToOffer(
        Application $application,
        string $status,
        NotificationService $notificationService
    ) {
        $seeker = Auth::user()->seeker;
        abort_unless($seeker, 404);
        $seekerId = $seeker->seeker_id;
        abort_unless($application->seeker_id === $seekerId, 404);

        $updated = DB::transaction(function () use ($application, $seekerId, $status, $notificationService) {
            $lockedApplication = Application::whereKey($application->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedApplication->seeker_id !== $seekerId || $lockedApplication->status !== 'offered') {
                return false;
            }

            $lockedApplication->update(['status' => $status]);
            $notificationService->notifyOfferResponsed($lockedApplication, $status);

            return true;
        });

        if (! $updated) {
            return back()->with('error', 'This offer is no longer available to respond to.');
        }

        $message = $status === 'hired'
            ? 'You accepted the job offer.'
            : 'You declined the job offer.';

        return back()->with('success', $message);
    }
}
