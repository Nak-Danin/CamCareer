<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\Category;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;

class CareerController extends Controller
{
    public function index()
    {
        $seeker = Auth::user()->seeker;
        $allJobs = Career::all();
        $featuredCompanies = Company::topCompanies()->get();
        $featuredJobs = Career::availableCareers()->latest()->take(4)->get();
        $categories = Category::limit(8)->get();

        return view('seeker.home', compact(
            'featuredJobs',
            'categories',
            'seeker',
            'allJobs',
            'featuredCompanies'
        ));
    }

    public function show(Career $career)
    {
        $seeker = Auth::user()->seeker;
        $isAlreadyApplied = $seeker->applications()
            ->where('career_id', $career->career_id)
            ->exists();

        return view('seeker.resources.show', compact('career', 'isAlreadyApplied'));
    }
}
