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
@elseif ($applicationStatus === 'offered')
<div class="flex flex-col md:flex-row gap-2">
    <form action="{{ route('seeker.applications.decline_offer', ['application' => $application]) }}" method="post">
        @csrf
        @method('PATCH')
        <button type="submit" class="w-full px-3 py-1 rounded-md text-white bg-red-700 cursor-pointer">Deny</button>
    </form>
    <form action="{{ route('seeker.applications.accept_offer', ['application' => $application]) }}" method="post">
        @csrf
        @method('PATCH')
        <button type="submit" class="w-full px-3 py-1 rounded-md text-white bg-green-700 cursor-pointer">Accept</button>
    </form>
</div>
@else
<span class="w-fit px-3 py-1 rounded-md text-gray-700 bg-gray-100">{{ ucfirst($applicationStatus) }}</span>
@endif
