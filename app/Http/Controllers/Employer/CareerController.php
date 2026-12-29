<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Career;
use App\Models\Category;
use App\Models\Interview;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CareerController extends Controller
{
    public function create()
    {
        $categories = Category::all();

        return view('employer.careers.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'salary_range' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'numeric'],
            'description' => ['required', 'string'],
            'responsibilities' => ['required', 'array', 'min:1'],
            'responsibilities.*' => ['required', 'string'],
            'requirements' => ['required', 'array', 'min:1'],
            'requirements.*' => ['required', 'string'],
            'benefits' => ['required', 'array', 'min:1'],
            'benefits.*' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'career_type' => ['required', 'in:full-time,part-time,internship,contract'],
            'total_interview_round' => ['sometimes', 'integer', 'min:1', 'max:3'],
        ]);

        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $count = 2;
        while (Career::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        Auth::user()->company->careers()->create([
            ...$validated,
            'slug' => $slug,
        ]);

        return redirect()->route('employer.jobs')
            ->with('success', 'Create new career successfully');
    }

    public function show(Career $career)
    {
        return $this->viewJob($career);
    }

    public function edit(Career $career)
    {
        $categories = Category::all();

        return view('employer.careers.edit', compact('career', 'categories'));
    }

    public function update(Request $request, Career $career)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'salary_range' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'numeric'],
            'description' => ['required', 'string'],
            'responsibilities' => ['required', 'array', 'min:1'],
            'requirements' => ['required', 'array', 'min:1'],
            'benefits' => ['required', 'array', 'min:1'],
            'location' => ['required', 'string', 'max:255'],
            'career_type' => ['required', 'in:full-time,part-time,internship,contract'],
            'total_interview_round' => ['sometimes', 'integer', 'min:1', 'max:3'],
            'status' => ['sometimes', 'in:available,unavailable'],
        ]);

        $career->update($validated);

        return redirect()->route('employer.viewJob', $career)
            ->with('success', 'Update Successfully');
    }

    public function destroy(Career $career)
    {
        $career->update(['status' => 'unavailable']);

        return redirect()->route('employer.viewJob', $career)
            ->with('success', 'close out successfully');
    }

    public function reopen(Career $career)
    {
        $career->update(['status' => 'available']);

        return redirect()->route('employer.viewJob', $career)
            ->with('success', 'Reopen Successfully');
    }

    public function index(Request $request)
    {
        $company = Auth::user()->company;
        $company_id = $company->company_id;

        /*
        |--------------------------------------------------------------------------
        | Month Filter
        |--------------------------------------------------------------------------
        */

        $companyStartMonth = Carbon::parse($company->created_at)
            ->startOfMonth();

        $currentMonth = Carbon::now()
            ->startOfMonth();

        $selectedMonth = $request->get(
            'month',
            $currentMonth->format('Y-m')
        );

        // Convert selected month into Carbon
        $selectedDate = Carbon::createFromFormat(
            'Y-m',
            $selectedMonth
        );

        // Prevent selecting a month before company creation
        // or a future month
        if (
            $selectedDate->lt($companyStartMonth) ||
            $selectedDate->gt($currentMonth)
        ) {
            $selectedDate = $currentMonth->copy();

            $selectedMonth = $currentMonth->format('Y-m');
        }

        $startOfMonth = $selectedDate->copy()->startOfMonth();
        $endOfMonth = $selectedDate->copy()->endOfMonth();

        /*
        |--------------------------------------------------------------------------
        | Available Months
        |--------------------------------------------------------------------------
        */

        $availableMonths = collect();

        $month = $currentMonth->copy();

        while ($month->gte($companyStartMonth)) {

            $availableMonths->push([
                'value' => $month->format('Y-m'),
                'label' => $month->format('F Y'),
            ]);

            $month->subMonth();
        }

        /*
        |--------------------------------------------------------------------------
        | 1. Active Jobs
        | Current value - NOT affected by month filter
        |--------------------------------------------------------------------------
        */

        $activeJobsCount = Career::where('company_id', $company_id)
            ->availableCareers()
            ->count();

        /*
        |--------------------------------------------------------------------------
        | 2. New Jobs This Week
        | Current value - NOT affected by month filter
        |--------------------------------------------------------------------------
        */

        $newJobsThisWeekCount = Career::where('company_id', $company_id)
            ->whereDate(
                'careers.created_at',
                '>=',
                Carbon::now()->startOfWeek()
            )
            ->count();

        /*
        |--------------------------------------------------------------------------
        | 3. Applications
        |--------------------------------------------------------------------------
        */
        // Total applications for SELECTED MONTH
        $totalApplicationsCount = $company->applications()
            ->whereBetween('applications.created_at', [
                $startOfMonth,
                $endOfMonth,
            ])
            ->count();

        // Applications for CURRENT MONTH
        // This is NOT affected by the month filter
        $recentApplied = $company->applications()
            ->whereBetween('applications.created_at', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth(),
            ])
            ->count();

        /*
        |--------------------------------------------------------------------------
        | 4. Candidates
        |--------------------------------------------------------------------------
        */

        // Unique candidates for SELECTED MONTH
        $totalCandidatesCount = $company->applications()
            ->whereBetween('applications.created_at', [
                $startOfMonth,
                $endOfMonth,
            ])
            ->distinct('applications.seeker_id')
            ->count('applications.seeker_id');

        // Unique candidates who applied TODAY
        // This is NOT affected by the month filter
        $candidateAppliedToday = $company->applications()
            ->whereBetween('applications.created_at', [
                Carbon::now()->startOfDay(),
                Carbon::now()->endOfDay(),
            ])
            ->distinct('applications.seeker_id')
            ->count('applications.seeker_id');

        /*
        |--------------------------------------------------------------------------
        | 5. Interview Candidates
        |--------------------------------------------------------------------------
        */

        // Interviews for SELECTED MONTH
        $interviewCandidates = $company->applications()
            ->where('applications.status', 'interview')
            ->whereBetween('applications.created_at', [
                $startOfMonth,
                $endOfMonth,
            ])
            ->count();

        /*
        |--------------------------------------------------------------------------
        | 6. Application Statistics / Chart
        |
        | Chart displays application count for each week
        | inside the SELECTED MONTH.
        |--------------------------------------------------------------------------
        */

        $chartLabels = [];
        $chartValues = [];

        $weekStart = $startOfMonth->copy()->startOfWeek();

        while ($weekStart->lte($endOfMonth)) {

            $weekEnd = $weekStart->copy()->endOfWeek();

            // Prevent the week from going outside the selected month
            $actualStart = $weekStart->lt($startOfMonth)
                ? $startOfMonth->copy()
                : $weekStart->copy();

            $actualEnd = $weekEnd->gt($endOfMonth)
                ? $endOfMonth->copy()
                : $weekEnd->copy();

            $count = $company->applications()
                ->whereBetween('applications.created_at', [
                    $actualStart,
                    $actualEnd,
                ])
                ->count();

            $chartLabels[] = 'Week ' . (count($chartLabels) + 1);
            $chartValues[] = $count;

            $weekStart->addWeek();
        }

        /*
        |--------------------------------------------------------------------------
        | 7. Applications Table
        |
        | Keep your existing behavior:
        | latest 5 applications that aren't rejected/offered.
        |--------------------------------------------------------------------------
        */

        $tableApplications = $company->applications()
            ->whereNotIn('applications.status', [
                'rejected',
                'offered',
            ])
            ->latest()
            ->limit(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 8. Upcoming Interviews
        |
        | Only show interviews belonging to the current company.
        |--------------------------------------------------------------------------
        */

        $upcomingInterviews = Interview::with([
            'application' => function ($query) {
                $query->with([
                    'seeker',
                    'career',
                ]);
            },
        ])
            ->whereHas('application.career', function ($query) use ($company_id) {
                $query->where('company_id', $company_id);
            })
            ->whereDate(
                'interview_date',
                '>=',
                Carbon::today()
            )->whereIn('status', ['scheduled', 'rescheduled'])
            ->orderBy('interview_date')
            ->limit(3)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Return Dashboard
        |--------------------------------------------------------------------------
        */

        return view(
            'employer.dashboard',
            compact(
                'company',
                'activeJobsCount',
                'newJobsThisWeekCount',

                // Selected month
                'totalApplicationsCount',
                'totalCandidatesCount',
                'interviewCandidates',
                'chartLabels',
                'chartValues',

                // Current month / today
                'recentApplied',
                'candidateAppliedToday',

                // Other dashboard data
                'upcomingInterviews',
                'tableApplications',

                // Month filter
                'availableMonths',
                'selectedMonth',
                'startOfMonth',
                'endOfMonth'
            )
        );
    }

    public function jobs()
    {
        $careers = Career::companyCareers()->get();
        $paginateAll = Career::companyCareers()->latest()->paginate(5);

        return view('employer.careers.index', compact('careers', 'paginateAll'));
    }

    public function viewJob(Career $career)
    {
        $applicationsCount = $career->applications->count();
        $recentApplicationsCount = $career->applications->whereBetween('applications.create_at', [Carbon::now()->startOfDay(), Carbon::now()->endOfDay()])->count();
        $interviewsCount = $career->applications->where('status', 'interview')->count();

        return view(
            'employer.careers.show',
            compact('career', 'applicationsCount', 'recentApplicationsCount', 'interviewsCount')
        );
    }

    public function candidates()
    {
        $careers = Career::companyCareers()->latest()->get();

        return view('employer.candidates.index', compact('careers'));
    }

    public function jobApplications(Career $career)
    {
        // 1. Load the relationships onto the career model to prevent N+1 queries
        session(['current_job_slug' => $career->slug]);
        $career->load(['applications.seeker', 'applications.interviews']);
        $applications = $career->applications;

        return view('employer.candidates.show', compact('career', 'applications'));
    }

    public function updateApplicationStatus(Application $application, string $status, NotificationService $notificationService)
    {
        $career = $application->career;
        if ($career->status === 'unavailable') {
            return redirect()->back()->with('error', 'This career is unavailable and cannot be modified any applciation');
        }

        if ($status === 'offered') {
            $career->update(['status' => 'unavailable']);
        }
        $application->update(['status' => $status]);
        $notificationService->notifyApplicationStatus($application, $status);

        return redirect()->back()->with('success', 'update status successfully');
    }

    public function rejectApplication(Application $application, NotificationService $notificationService)
    {
        $application->update(['status' => 'rejected']);
        $notificationService->notifyApplicationStatus($application, 'rejected');

        return redirect()->back()->with('success', 'reject applicaiton successfully');
    }

    public function revokeOffer(Application $application, NotificationService $notificationService)
    {
        $application->update(['status' => 'interview']);
        $application->career->update(['status' => 'available']);
        $notificationService->notifyApplicationStatus($application, 'interview', 'offer_revoked');

        return redirect()->back()->with('success', 'Revoke Offer for succeeded candidate');
    }
}
