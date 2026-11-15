<?php

namespace App\Http\Controllers;

use App\Models\Career;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SeekerProfileController extends Controller
{
    public function index()
    {
        $seeker = Auth::user()->seeker;
        $applied = $seeker->applications()->applied()->get();
        $shortlisted = $seeker->applications()->shortlisted()->get();
        $interviews = $seeker->applications()->interviews()->get();
        $offers = $seeker->applications()->offers()->get();
        $matchedJobs = Career::availableCareers()->whereLike('title', "%{$seeker->title}%")->get();
        $jobs = [
            'applied' => $applied,
            'shortlisted' => $shortlisted,
            'interviews' => $interviews,
            'offers' => $offers,
            'matched' => $matchedJobs,
        ];

        return view('careers.seeker.seeker_profile', compact('seeker', 'jobs'));
    }
}
