<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Career;
use App\Models\Interview;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InterviewController extends Controller
{
    public function index(Request $request)
    {
        $company = Auth::user()->company;
        $type = $request->query('type', 'upcoming'); // Defaults to 'upcoming'

        // Define status filter logic based on request
        $interviewStatusCallback = function ($q) use ($type) {
            if ($type === 'past') {
                $q->whereIn('status', ['completed', 'cancelled']);
            } else {
                $q->whereNotIn('status', ['completed', 'cancelled']);
            }
        };

        $careers = Career::where('company_id', $company->company_id)
            ->whereHas('applications', function ($query) use ($interviewStatusCallback) {
                $query->where('status', 'interview')
                    ->whereHas('interviews', $interviewStatusCallback);
            })
            ->with([
                'applications' => function ($query) use ($interviewStatusCallback) {
                    $query->where('status', 'interview')
                        ->whereHas('interviews', $interviewStatusCallback)
                        ->with([
                            'seeker',
                            'interviews' => function ($query) use ($interviewStatusCallback) {
                                $interviewStatusCallback($query);
                                $query->with('application.seeker.user');
                            },
                        ]);
                },
            ])
            ->get();

        $interviews_count = $careers->sum(
            fn($career) => $career->applications->sum(fn($application) => $application->interviews->count())
        );

        return view('employer.interviews.index', compact('careers', 'interviews_count'));
    }

    public function completeInterview(Interview $interview, NotificationService $notificationService)
    {
        $application = $interview->application()->with('career')->firstOrFail();
        $stage = (int) $interview->interview_stage_id;
        $totalRounds = (int) $application->career->total_interview_round;

        if ($stage < 1 || $stage > $totalRounds) {
            throw ValidationException::withMessages([
                'interview_round' => 'This interview has an invalid round for its career.',
            ]);
        }

        if ($stage < $totalRounds) {
            return redirect()->route('employer.interview.next.create', ['interview' => $interview]);
        }

        $interview->update(['status' => 'completed']);
        $notificationService->notifyInterviewStatus($interview, 'completed');

        return redirect()->route('employer.candidates.show', ['career' => $application->career->slug]);
    }

    public function cancelInterview(Interview $interview, NotificationService $notificationService)
    {
        $interview->update(['status' => 'cancelled']);
        $notificationService->notifyInterviewStatus($interview, 'cancelled');

        return redirect()->route('employer.interviews');
    }

    public function create(Application $application)
    {
        return view('employer.interviews.create', [
            'application' => $application,
            'previousInterview' => null,
        ]);
    }

    public function createNext(Interview $interview)
    {
        $interview->load('application.career');

        return view('employer.interviews.create', [
            'application' => $interview->application,
            'previousInterview' => $interview,
        ]);
    }

    public function store(Request $request, Application $application, NotificationService $notificationService)
    {
        $validates = $request->validate([
            'interview_date' => ['date', 'required', 'after_or_equal:today'],
            'interview_time' => ['required', 'date_format:H:i'],
            'location' => ['nullable', 'string', 'max:255'],
            'meeting_link' => ['nullable', 'url'],
            'status' => ['in:scheduled,rescheduled,completed,cancelled'],
        ]);
        $interview = $application->interviews()->create([
            'interview_stage_id' => 1,
            'duration' => $request->input('duration', 60),
            'interview_date' => $validates['interview_date'],
            'interview_time' => $validates['interview_time'],
            'location' => $validates['location'] ?? null,
            'meeting_link' => $validates['meeting_link'] ?? null,
            'status' => $validates['status'] ?? 'scheduled',
        ]);
        $application->update(['status' => 'interview']);
        $notificationService->notifyApplicationStatus($application, 'interview');
        $notificationService->notifyInterviewStatus($interview, 'scheduled');

        return redirect()->route('employer.interviews')->with('success', 'schedule created successfully');
    }

    public function proceedToNext(
        Request $request,
        Interview $interview,
        NotificationService $notificationService
    ) {
        // Get the previous interview date
        $previousInterviewDate = \Illuminate\Support\Carbon::parse(
            $interview->interview_date
        )->toDateString();

        // Validate the next interview details
        $validated = $request->validate([
            'interview_date' => [
                'required',
                'date',
                'after:' . $previousInterviewDate,
            ],
            'interview_time' => ['required', 'date_format:H:i'],
            'location' => ['nullable', 'string', 'max:255'],
            'meeting_link' => ['nullable', 'url'],
        ]);

        $nextInterview = DB::transaction(function () use (
            $validated,
            $interview,
            $notificationService
        ) {
            $application = Application::query()
                ->with('career')
                ->lockForUpdate()
                ->findOrFail($interview->application_id);

            $previousInterview = Interview::query()
                ->whereKey($interview->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent creating another subsequent interview
            if ($application->interviews()
                ->where('interview_id', '>', $previousInterview->getKey())
                ->exists()
            ) {
                throw ValidationException::withMessages([
                    'interview_round' => 'A later interview already exists for this application.',
                ]);
            }

            // Validate previous interview stage
            $previousStage = (int) $previousInterview->interview_stage_id;

            if ($previousStage < 1) {
                throw ValidationException::withMessages([
                    'interview_round' => 'This interview has an invalid round for its career.',
                ]);
            }

            // Calculate next interview round
            $nextRound = $previousStage + 1;

            if ($nextRound > $application->career->total_interview_round) {
                throw ValidationException::withMessages([
                    'interview_round' => "This career allows at most {$application->career->total_interview_round} interview rounds.",
                ]);
            }

            // Create next interview
            $nextInterview = $application->interviews()->create([
                'interview_stage_id' => $nextRound,
                'duration' => $previousInterview->duration,
                'interview_date' => $validated['interview_date'],
                'interview_time' => $validated['interview_time'],
                'location' => $validated['location'] ?? $previousInterview->location,
                'meeting_link' => $validated['meeting_link'] ?? $previousInterview->meeting_link,
                'status' => 'scheduled',
            ]);

            // Complete previous interview
            $previousInterview->update([
                'status' => 'completed',
            ]);

            // Notify both interview status changes
            $notificationService->notifyInterviewStatus(
                $previousInterview,
                'completed'
            );

            $notificationService->notifyInterviewStatus(
                $nextInterview,
                'scheduled'
            );

            return $nextInterview;
        });


        return redirect()->route('employer.interviews')
            ->with('success', "Interview round {$nextInterview->roundNumber()} scheduled successfully.");
    }

    public function update(Request $request, Interview $interview, NotificationService $notificationService)
    {
        $validates = $request->validate([
            'interview_date' => ['date', 'required', 'after_or_equal:today'],
            'interview_time' => ['required', 'date_format:H:i'],
            'location' => ['nullable', 'string', 'max:255'],
            'meeting_link' => ['nullable', 'url'],
            'status' => ['in:scheduled,rescheduled,completed,cancelled'],
        ]);
        $validates['meeting_link'] = $request->input('meeting_link', null);
        $validates['status'] = 'rescheduled';
        $interview->update($validates);
        $notificationService->notifyInterviewStatus($interview, 'rescheduled');

        return redirect()->route('employer.interviews')->with('success', 'interview rescheduled successfully');
    }

    public function edit(Interview $interview)
    {
        return view('employer.interviews.edit', compact('interview'));
    }
}
