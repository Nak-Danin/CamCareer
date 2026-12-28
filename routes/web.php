<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\EmployerCareerController;
use App\Http\Controllers\EmployerDashboardController;
use App\Http\Controllers\EmployerSeekerController;
use App\Http\Controllers\FindJobController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\SeekerCompanyController;
use App\Http\Controllers\SeekerCvController;
use App\Http\Controllers\SeekerNotificationController;
use App\Http\Controllers\SeekerProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SharedController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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
});


/*
|--------------------------------------------------------------------------
| Seeker
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'no.employers'])->group(function () {

    // Seeker Home
    Route::get('/', [CareerController::class, 'index'])->name('seeker.home');
    // Careers
    Route::get('/findjobs', [FindJobController::class, 'index'])->name('seeker.exploreByCategory');
    //View job
    Route::get('/jobs/{career}', [CareerController::class, 'show'])->name('seeker.viewJob');
    //Filter job
    Route::get('/findjobs/filter', [FindJobController::class, 'filterJobs'])->name('seeker.filterJobs');
    //Companies Page
    Route::get('/companies', [SeekerCompanyController::class, 'filterCompanies'])->name('seeker.companies');
    //Company Profile
    Route::get('/companies/{company}', [SeekerCompanyController::class, 'show'])->name('seeker.company.show');
    // Apply to job
    Route::patch('/applications/{career}', [ApplicationController::class, 'store'])->name('application.store');
    //Accept Offer
    Route::patch('/seeker/applications/{application}/offer/accept', [ApplicationController::class, 'acceptOffer'])
        ->name('seeker.applications.accept_offer');
    //Decline Offer
    Route::patch('/seeker/applications/{application}/offer/decline', [ApplicationController::class, 'declineOffer'])
        ->name('seeker.applications.decline_offer');
    //SeekerProfile
    Route::get('/profile', [SeekerProfileController::class, 'index'])->name('seeker.profile');
    //SeekerProfileEdit
    Route::get('/profile/edit', [SeekerProfileController::class, 'edit'])->name('seeker.profile.edit');
    //SeekerProfileUpdate
    Route::patch('/profile/update', [SeekerProfileController::class, 'update'])->name('seeker.profile.update');
    //Upload and Update ProfilePic
    Route::patch('/profile/updateProfilePic', [SeekerProfileController::class, 'updateProfilePic'])->name('seeker.updateProfilePic');
    //RemoveProfilePic
    Route::patch('/profile/removeProfilePic', [SeekerProfileController::class, 'removeProfilePic'])->name('seeker.profile.removeProfilePic');
    //Get notification
    Route::get('/seeker/notifications', [SeekerNotificationController::class, 'index'])->name('seeker.notifications');
    Route::get('/seeker/notifications/{notification}', [SeekerNotificationController::class, 'show'])->name('seeker.notifications.show');
});


/*
|--------------------------------------------------------------------------
| Employer
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'employer'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Employer Dashboard & Jobs
    |--------------------------------------------------------------------------
    */
    Route::controller(CareerController::class)->group(function () {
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
                'offered'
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

        Route::post('/employer/interviews/{application}', 'store')
            ->name('employer.interviews.store');

        Route::get('/employer/interviews/{interview}/edit', 'edit')
            ->name('employer.interview.edit');

        Route::patch('/employer/interviews/{interview}/update', 'update')
            ->name('employer.interview.update');

        Route::patch('/employer/interviews/{interview}/complete', 'completeInterview')
            ->name('employer.interview.complete');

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
        EmployerDashboardController::class,
        'exportPdf'
    ])->name('dashboard.export-pdf');

    /*
    |--------------------------------------------------------------------------
    | Employer to Seeker
    |--------------------------------------------------------------------------
    */
    Route::get('employer/seekers/{seeker}', [EmployerSeekerController::class, 'show'])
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
    Route::get('/cv/{seeker}/view', [SeekerCvController::class, 'view'])
        ->name('cv.view')->can('viewCv', 'seeker');

    Route::get('/cv/{seeker}/download', [SeekerCvController::class, 'download'])
        ->name('cv.download')->can('viewCv', 'seeker');

    // Replace acts on the logged-in seeker, so there's no {seeker} parameter here
    Route::post('/seeker/cv/replace', [SeekerCvController::class, 'store'])
        ->name('seeker.cv.store')
        ->middleware('throttle:10,1');
});


/*
|--------------------------------------------------------------------------
| Fallback - Invalid Routes
|--------------------------------------------------------------------------
*/

Route::fallback(function () {

    if (!Auth::check()) {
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
