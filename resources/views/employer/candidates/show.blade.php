<x-layouts.employer-layout heading=''>
    <div class="flex gap-2 items-center text-lg">
        <a href="{{ route('employer.candidates') }}" class="text-gray-800 font-medium ">Candidates</a>
        <i class="fi fi-rs-angle-small-right mt-1.5"></i>
        <a href="{{ route('employer.viewJob',['career' => $career->slug]) }}" class="font-medium">{{ $career->title }} </a>
        <i class="fi fi-rs-angle-small-right mt-1.5"></i>
        <span class="text-blue-800 font-medium">Pipeline</span>
    </div>
    <x-shared.job_heading :career="$career" />
    <div class="grid grid-cols-4 gap-4 w-full mb-5">
        <!-- Applied -->
        <x-employer.candidates_list_preview title="applied" :applications="$applications->where('status', 'applied')" nextStatus="shortlisted" />
        <!-- Shortlisted -->
        <x-employer.candidates_list_preview title="shortlisted" :applications="$applications->where('status', 'shortlisted')" nextStatus="interview" />
        <!-- Interview -->
        <x-employer.candidates_list_preview title="interview" :applications="$applications->where('status', 'interview')" nextStatus="offered" />
        <!-- Offered -->
        <x-employer.candidates_list_preview title="offer" :applications="$applications->whereIn('status', ['offered','hired'])" nextStatus="" />
    </div>
</x-layouts.employer-layout>