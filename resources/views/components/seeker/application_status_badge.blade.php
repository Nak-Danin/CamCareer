@props([
'applicationStatus'
])
@php
$applicationStatusStyles = [
'applied' => 'bg-[#eff6ff] text-blue-700',
'shortlisted' => 'bg-[#eff6ff] text-blue-700',
'offered' => 'bg-[#f0fdf4] text-green-800',
'interview' => 'bg-[#fff7ed] text-amber-900',
'hired' => 'bg-[#f0fdf4] text-green-800',
'withdrawn' => 'bg-gray-100 text-gray-700',
'rejected' => 'bg-red-50 text-red-700'
];
$applicationStatusTexts = [
'applied' => "Applied",
'shortlisted' => "Shortlisted",
'interview' => "Interview Scheduled",
'offered' => "Offer Received",
'hired' => "Hired",
'withdrawn' => "Offer Declined",
'rejected' => "Rejected"
];
$style = $applicationStatusStyles[$applicationStatus];
$status = $applicationStatusTexts[$applicationStatus];
@endphp

<span class="hidden md:block w-fit px-3 py-1 {{ $style }} rounded-xl">&bull; {{ $status }}</span>
<span class="text-xs md:hidden px-3 py-1 {{ $style }} rounded-xl">{{ $status }}</span>