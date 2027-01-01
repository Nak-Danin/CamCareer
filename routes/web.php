<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Employer\CareerController as EmployerCareerController;
use App\Http\Controllers\Employer\DashboardController;
use App\Http\Controllers\Employer\InterviewController;
use App\Http\Controllers\Employer\NotificationController as EmployerNotificationController;
use App\Http\Controllers\Employer\SeekerController;
use App\Http\Controllers\Employer\SettingController;
use App\Http\Controllers\Seeker\ApplicationController;
use App\Http\Controllers\Seeker\CareerController as SeekerCareerController;
use App\Http\Controllers\Seeker\CompanyController;
use App\Http\Controllers\Seeker\CvController;
use App\Http\Controllers\Seeker\FindJobController;
use App\Http\Controllers\Seeker\NotificationController;
use App\Http\Controllers\Seeker\ProfileController;
use App\Http\Controllers\Shared\SharedController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LinkedInController;

/*
|--------------------------------------------------------------------------
| Footer Link
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->controller(SharedController::class)->group(function () {
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'submitMessage')->name('submitMessage');
    Route::get('/terms_of_service', 'terms')->name('terms');
});

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::controller(AuthController::class)->group(function () {
    // Registration
    Route::get('/register', 'create')
        ->name('register');

    Route::post('/register', 'store')
        ->name('auth.store');

    // Login
    Route::get('/login', 'login')
        ->name('login');

    Route::post('/login', 'authenticate')
        ->name('auth.authenticate');

    // Logout
    Route::post('/logout', 'logout')
        ->name('logout');

    //OAUTH - Google

    Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

    //OAUTH - LinkedIn
    Route::get('/auth/linkedin/redirect', [LinkedInController::class, 'redirect'])->name('linkedin.redirect');
    Route::get('/auth/linkedin/callback', [LinkedInController::class, 'callback']);
});

/*
|--------------------------------------------------------------------------
| Seeker
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'no.employers'])->group(function () {

    // Seeker Home
    Route::get('/', [SeekerCareerController::class, 'index'])->name('seeker.home');
    // Careers
    Route::get('/findjobs', [FindJobController::class, 'index'])->name('seeker.exploreByCategory');
    // View job
    Route::get('/jobs/{career}', [SeekerCareerController::class, 'show'])->name('seeker.viewJob');
    // Filter job
    Route::get('/findjobs/filter', [FindJobController::class, 'filterJobs'])->name('seeker.filterJobs');
    // Companies Page
    Route::get('/companies', [CompanyController::class, 'filterCompanies'])->name('seeker.companies');
    // Company Profile
    Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('seeker.company.show');
    // Apply to job
    Route::patch('/applications/{career}', [ApplicationController::class, 'store'])->name('application.store');
    // Accept Offer
    Route::patch('/seeker/applications/{application}/offer/accept', [ApplicationController::class, 'acceptOffer'])
        ->name('seeker.applications.accept_offer');
    // Decline Offer
    Route::patch('/seeker/applications/{application}/offer/decline', [ApplicationController::class, 'declineOffer'])
        ->name('seeker.applications.decline_offer');
    // SeekerProfile
    Route::get('/profile', [ProfileController::class, 'index'])->name('seeker.profile');
    // SeekerProfileEdit
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('seeker.profile.edit');
    // SeekerProfileUpdate
    Route::patch('/profile/update', [ProfileController::class, 'update'])->name('seeker.profile.update');
    // Upload and Update ProfilePic
    Route::patch('/profile/updateProfilePic', [ProfileController::class, 'updateProfilePic'])->name('seeker.updateProfilePic');
    // RemoveProfilePic
    Route::patch('/profile/removeProfilePic', [ProfileController::class, 'removeProfilePic'])->name('seeker.profile.removeProfilePic');
    // Get notification
    Route::get('/seeker/notifications', [NotificationController::class, 'index'])->name('seeker.notifications');
    Route::get('/seeker/notifications/{notification}', [NotificationController::class, 'show'])->name('seeker.notifications.show');
});

/*
|--------------------------------------------------------------------------
| Employer
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'employer'])->group(function () {

    Route::get('/employer/notifications', [EmployerNotificationController::class, 'index'])
        ->name('employer.notifications');
    Route::get('/employer/notifications/{notification}', [EmployerNotificationController::class, 'show'])
        ->name('employer.notifications.show');

    /*
    |--------------------------------------------------------------------------
    | Employer Dashboard & Jobs
    |--------------------------------------------------------------------------
    */
    Route::controller(EmployerCareerController::class)->group(function () {
        Route::get('/careers/create', 'create')
            ->name('careers.create')
            ->middleware('can:create, App\Models\Career');

        Route::post('/careers', 'store')
            ->name('careers.store');

        Route::get('/careers/{career}', 'show')
            ->name('careers.show');

        Route::get('/careers/edit/{career}', 'edit')
            ->name('careers.edit')
            ->middleware('can:update,career');

        Route::patch('/careers/{career}', 'update')
            ->name('careers.update');

        Route::patch('/careers/closeout/{career}', 'destroy')
            ->name('careers.closeout')
            ->middleware('can:update,career');

        Route::patch('/careers/reopen/{career}', 'reopen')
            ->name('careers.reopen')
            ->middleware('can:update,career');
    });

    Route::controller(EmployerCareerController::class)->group(function () {

        Route::get('/employer/dashboard', 'index')
            ->name('employer.dashboard');

        Route::get('/employer/jobs', 'jobs')
            ->name('employer.jobs');

        Route::get('/employer/jobs/{career}', 'viewJob')
            ->name('employer.viewJob')->middleware('can:view,career');

        Route::get('/employer/candidates', 'candidates')
            ->name('employer.candidates');

        Route::get('/employer/candidates/{career}', 'jobApplications')
            ->name('employer.candidates.show')->middleware('can:view,career');

        // Application status
        Route::patch(
            '/employer/application/{application}/{status}',
            'updateApplicationStatus'
        )
            ->name('employer.application.update_status')
            ->whereIn('status', [
                'shortlisted',
                'interview',
                'offered',
            ]);

        Route::patch(
            '/employer/application/{application}/reject',
            'rejectApplication'
        )
            ->name('employer.application.reject');

        Route::patch(
            '/employer/application/{application}/revoke_offer',
            'revokeOffer'
        )
            ->name('employer.application.revoke_offer');
    });

    /*
    |--------------------------------------------------------------------------
    | Employer Interviews
    |--------------------------------------------------------------------------
    */

    Route::controller(InterviewController::class)->group(function () {

        Route::get('/employer/interviews', 'index')
            ->name('employer.interviews');

        Route::get('/employer/interview/create/{application}', 'create')
            ->name('employer.create_interview');

        Route::get('/employer/interviews/{interview}/next', 'createNext')
            ->name('employer.interview.next.create');

        Route::post('/employer/interviews/{application}', 'store')
            ->name('employer.interviews.store');

        Route::get('/employer/interviews/{interview}/edit', 'edit')
            ->name('employer.interview.edit');

        Route::patch('/employer/interviews/{interview}/update', 'update')
            ->name('employer.interview.update');

        Route::patch('/employer/interviews/{interview}/complete', 'completeInterview')
            ->name('employer.interview.complete');

        Route::post('/employer/interviews/{interview}/proceed', 'proceedToNext')
            ->name('employer.interview.proceed');

        Route::patch('/employer/interviews/{interview}/cancel', 'cancelInterview')
            ->name('employer.interview.cancel');
    });

    /*
    |--------------------------------------------------------------------------
    | Employer Settings
    |--------------------------------------------------------------------------
    */

    Route::controller(SettingController::class)->group(function () {

        Route::get('/employer/settings', 'employerSettings')
            ->name('employer.settings');

        Route::get('/employer/settings/{company}/edit', 'employerSettingsEdit')
            ->name('employer.settings.edit');

        Route::patch('/employer/settings/{company}/update', 'employerSettingsUpdate')
            ->name('employer.settings.update');
    });

    /*
    |--------------------------------------------------------------------------
    | Employer Reports
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard/export-pdf', [
        DashboardController::class,
        'exportPdf',
    ])->name('dashboard.export-pdf');

    /*
    |--------------------------------------------------------------------------
    | Employer to Seeker
    |--------------------------------------------------------------------------
    */
    Route::get('employer/seekers/{seeker}', [SeekerController::class, 'show'])
        ->name('seekers.show')
        ->can('viewProfile', 'seeker')
        ->middleware('throttle:60,1');
});

/*
|-----------------------------------------------------------------
|Seeker Cv and Resume
|-----------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/cv/{seeker}/view', [CvController::class, 'view'])
        ->name('cv.view')->can('viewCv', 'seeker');

    Route::get('/cv/{seeker}/download', [CvController::class, 'download'])
        ->name('cv.download')->can('viewCv', 'seeker');

    // Replace acts on the logged-in seeker, so there's no {seeker} parameter here
    Route::post('/seeker/cv/replace', [CvController::class, 'store'])
        ->name('seeker.cv.store')
        ->middleware('throttle:10,1');
});

/*
|--------------------------------------------------------------------------
| Fallback - Invalid Routes
|--------------------------------------------------------------------------
*/

Route::fallback(function () {

    if (! Auth::check()) {
        return redirect()->route('login');
    }

    if (Auth::user()->role === 'employer') {
        return redirect()->route('employer.dashboard');
    }

    if (Auth::user()->role === 'seeker') {
        return redirect()->route('seeker.home');
    }

    return redirect()->route('login');
});
