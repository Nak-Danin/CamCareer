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
        $matchedJobs = Career::availableCareers()->whereLike('title', "%{$seeker->title}%")->get();
        $applications = $seeker->applications()->with('career.company')->latest()->get();
        return view('careers.seeker.seeker_profile', compact('seeker', 'matchedJobs', 'applications'));
    }
    public function edit()
    {
        return view('careers.seeker.seeker_profile_edit');
    }
}
