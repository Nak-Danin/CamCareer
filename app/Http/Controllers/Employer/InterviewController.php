<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Career;
use App\Models\Interview;
use App\Models\InterviewStage;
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
        $interview->update(['status' => 'completed']);
        $notificationService->notifyInterviewStatus($interview, 'completed');
        $application = $interview->application;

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
        return view('employer.interviews.create', compact('application'));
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

        DB::transaction(function () use ($request, $validates, $application, $notificationService) {
            $application = Application::query()
                ->with('career')
                ->lockForUpdate()
                ->findOrFail($application->id);
            $nextRound = $application->interviews()->count() + 1;

            if ($nextRound > $application->career->total_interview_round) {
                throw ValidationException::withMessages([
                    'interview_round' => "This career allows at most {$application->career->total_interview_round} interview rounds.",
                ]);
            }

            $interview = Interview::create(array_merge($validates, [
                'application_id' => $application->id,
                'interview_stage_id' => InterviewStage::factory()->create()->interview_stage_id,
                'meeting_link' => $request->input('meeting_link'),
                'status' => 'scheduled',
            ]));
            $application->update(['status' => 'interview']);
            $notificationService->notifyApplicationStatus($application, 'interview');
            $notificationService->notifyInterviewStatus($interview, 'scheduled');
        });

        return redirect()->route('employer.interviews')->with('success', 'schedule created successfully');
    }

    public function proceedToNext(
        Request $request,
        Interview $interview,
        NotificationService $notificationService
    ) {
        $validated = $request->validate([
            'interview_date' => ['date', 'required', 'after_or_equal:today'],
            'interview_time' => ['required', 'date_format:H:i'],
        ]);

        $nextInterview = DB::transaction(function () use ($validated, $interview, $notificationService) {
            $application = Application::query()
                ->with('career')
                ->lockForUpdate()
                ->findOrFail($interview->application_id);
            $previousInterview = Interview::query()
                ->whereKey($interview->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $totalInterviews = $application->interviews()->count();

            if ($application->interviews()
                ->where('interview_id', '>', $previousInterview->getKey())
                ->exists()) {
                throw ValidationException::withMessages([
                    'interview_round' => 'A later interview already exists for this application.',
                ]);
            }

            $nextRound = $totalInterviews + 1;
            if ($nextRound > $application->career->total_interview_round) {
                throw ValidationException::withMessages([
                    'interview_round' => "This career allows at most {$application->career->total_interview_round} interview rounds.",
                ]);
            }

            $nextInterview = $application->interviews()->create([
                'interview_stage_id' => InterviewStage::factory()->create()->interview_stage_id,
                'duration' => $previousInterview->duration,
                'interview_date' => $validated['interview_date'],
                'interview_time' => $validated['interview_time'],
                'location' => $previousInterview->location,
                'meeting_link' => $previousInterview->meeting_link,
                'status' => 'scheduled',
            ]);

            $notificationService->notifyInterviewStatus($nextInterview, 'scheduled');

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
