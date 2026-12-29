<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\CareerSeeker;
use Illuminate\Http\Request;

class SeekerController extends Controller
{
    public function show(Request $request, CareerSeeker $seeker)
    {
        $companyId = $request->user()->company?->company_id;
        abort_unless($companyId, 403);
        $seeker->load(['cv']);
        $cv = $seeker->cv;
        $jobSlug = session('current_job_slug');
        $applications = $seeker->applications()
            ->whereHas('career', fn($q) => $q->where('company_id', $companyId))
            ->with('career')->latest()->get();

        return view('employer.seekers.show', compact('seeker', 'cv', 'applications', 'jobSlug'));
    }
}
