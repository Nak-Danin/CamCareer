@props([
'company'
])
@php
$companyLogo = $company->logo_url;
$companyName = $company->company_name;
$industry = $company->industry;
$jobCount = $company->careers()->availableCareers()->count();
$location = $company->location;
$description = $company->description;
$companyId = $company->company_id;
@endphp
<main class="w-full flex flex-col md:flex-row gap-3 p-3 bg-white rounded-md border border-gray-200">
    <div class="flex gap-3">
        <img class="w-15 h-15 rounded-xl border-2 border-gray-300 object-cover" src="{{ $companyLogo? Storage::url($companyLogo) : Vite::asset('resources/images/image.png') }}" alt="Company_logo">
        <section class="w-full flex flex-col md:hidden gap-1">
            <h1 class="text-heading text-xl">{{ $companyName }}</h1>
            <div class="flex gap-3 font-semibold font-sans">
                <span class="text-gray-800">{{ $industry }}</span>
                <span class="text-blue-800"><i class="fi fi-rs-marker text-xs"></i> {{ $location }}</span>
            </div>
        </section>
    </div>
    <aside class="w-full flex flex-col gap-1">
        <div class="grid grid-cols-[5fr_1fr]">
            <section class="w-full flex flex-col gap-1">
                <h1 class="hidden md:block text-heading text-xl">{{ $companyName }}</h1>
                <div class="hidden md:flex flex-col md:flex-row gap-1 md:gap-3 font-semibold font-sans">
                    <span class="text-blue-800">{{ $industry }}</span>
                    <span class="text-blue-800"><i class="fi fi-rs-marker text-xs"></i> {{ $location }}</span>
                </div>
            </section>
            <section class="hidden md:flex items-start justify-end">
                <span class="h-fit text-blue-800 font-semibold px-1 py-1">{{ $jobCount }} Open Jobs</span>
            </section>
        </div>
        <div class="flex flex-col gap-4 md:gap-0 md:grid grid-cols-[5fr_1fr]">
            <span class="text-description text-base line-clamp-3">{{ $description }}</span>
            <a class="w-full flex justify-end" href="{{ route('seeker.company.show', ['company' => $company]) }}"><button class="cursor-pointer md:h-fit w-full md:w-fit px-3 py-2 text-lg md:text-base md:py-2 bg-blue-800 text-white rounded-md">View Profile</button></a>
        </div>
    </aside>
</main>