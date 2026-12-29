<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompanyFilterRequest;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    public function filterCompanies(CompanyFilterRequest $request)
    {
        $topCompanies = Company::topCompanies()->get();
        $filters = $request->validated();
        $featuredCompanies = Company::query()
            ->companyName($filters['company'] ?? null)
            ->location($filters['location'] ?? null)
            ->industry($filters['industry'] ?? null)
            ->paginate(4)
            ->appends($request->query());

        return view('seeker.companies.index', compact('topCompanies', 'featuredCompanies', 'filters'));
    }

    public function show(Company $company)
    {
        $seeker = Auth::user()->seeker;
        $totalJobsPost = $company->careers()->count();
        $availableJobs = $company->careers()->availableCareers()->paginate(5);
        $availableJobsCount = $company->careers()->availableCareers()->count();
        $similarCompanies = Company::query()->industry($company->industry)->where('company_id', '!=', $company->company_id)->get();

        return view('seeker.companies.show', compact('company', 'totalJobsPost', 'availableJobs', 'availableJobsCount', 'seeker', 'similarCompanies'));
    }
}
