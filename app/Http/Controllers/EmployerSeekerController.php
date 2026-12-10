<?php

namespace App\Http\Controllers;

use App\Models\CareerSeeker;
use Illuminate\Http\Request;

class EmployerSeekerController extends Controller
{
    public function show(Request $request, CareerSeeker $seeker)
    {
        $companyId = $request->user()->company?->company_id;
        abort_unless($companyId, 403);
        $seeker->load(['cv']);
        $cv = $seeker->cv;
        $jobSlug = session('current_job_slug');
        $applications = $seeker->applications()
            ->whereHas('career', fn($q) => $q->where('commpany_id', $companyId))
            ->with('career')->latest()->get();
        return view('careers.employer.seeker_profile', compact('seeker', 'cv', 'applications', 'jobSlug'));
    }
}
