@props(['application'])
@php
$applicationStatus = $application->status;
@endphp
@if ($applicationStatus === 'applied' || $applicationStatus === 'shortlisted')
<a class="w-fit px-3 py-1 rounded-md text-blue-700 bg-indigo-100" href="{{ route('seeker.viewJob', ['career' => $application->career]) }}">View Job</a>
@elseif ($applicationStatus === 'interview')
<a class="w-fit px-3 py-1 rounded-md bg-amber-100
    text-amber-800
    hover:bg-amber-200
    transition-colors" href="{{ route('seeker.viewJob', ['career' => $application->career]) }}">Schedule</a>
@else
<div class="flex flex-col md:flex-row gap-2">
    <button class="w-full px-3 py-1 rounded-md text-white bg-red-700 cursor-pointer">Decline</button>
    <button class="w-full px-3 py-1 rounded-md text-white bg-green-700 cursor-pointer">Accept</button>
</div>
@endif