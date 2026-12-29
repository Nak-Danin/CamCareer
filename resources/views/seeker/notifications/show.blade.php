<x-layouts.master-layout>
    <div class="max-w-6xl mx-auto px-4 py-10">
        <a href="{{ route('seeker.notifications') }}"
            class="inline-flex items-center gap-2 text-sm md:text-lg text-gray-500 hover:text-blue-600 transition mb-6">
            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-4 h-4"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M15 19l-7-7 7-7" />
            </svg>
            Back to notifications
        </a>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 sm:p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center" aria-hidden="true">
                    @if($notification->type === \App\Notifications\InterviewStatusUpdated::class)
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                        </svg>
                    @elseif($notification->type === \App\Notifications\ApplicationStatusUpdated::class)
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    @endif
                </div>
                <div>
                    <p class="text-xs md:text-sm text-gray-500">Notification</p>
                    <p class="text-sm font-medium text-gray-700">{{ $notification->created_at->format('d M Y, h:i A') }}</p>
                </div>
            </div>

            <div class="border-t border-gray-100 pt-6">
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
                    {{ $notification->data['title'] ?? 'Notification' }}
                </h1>
                <p class="text-gray-600 leading-relaxed mt-4 whitespace-pre-line">
                    {{ $notification->data['message'] ?? '' }}
                </p>

                @if($notification->type === \App\Notifications\ApplicationStatusUpdated::class)
                    @if(!empty($notification->data['status']))
                        <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                            <p class="text-xs md:text-sm font-medium text-gray-500 uppercase tracking-wide">Application status</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">
                                {{ ucfirst(str_replace('_', ' ', $notification->data['status'])) }}
                            </p>
                        </div>
                    @endif
                    @if($career)
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div class="p-4 bg-gray-50 rounded-lg">
                                <p class="text-xs md:text-sm font-medium text-gray-500 uppercase tracking-wide">Career position</p>
                                <p class="mt-1 text-sm font-semibold text-gray-900">{{ $career->title }}</p>
                            </div>
                            @if($career->company)
                                <div class="p-4 bg-gray-50 rounded-lg">
                                    <p class="text-xs md:text-sm font-medium text-gray-500 uppercase tracking-wide">Company name</p>
                                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ $career->company->company_name }}</p>
                                </div>
                            @endif
                        </div>
                    @endif
                @elseif($notification->type === \App\Notifications\InterviewStatusUpdated::class)
                    <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                        @foreach([
                            'jobTitle' => 'Career position',
                            'company_name' => 'Company name',
                            'status' => 'Interview status',
                            'interview_date' => 'Interview date',
                            'interview_time' => 'Interview time',
                            'location' => 'Location',
                        ] as $key => $label)
                            @if(!empty($notification->data[$key]))
                                <div class="p-4 bg-gray-50 rounded-lg">
                                    <dt class="text-xs md:text-sm font-medium text-gray-500 uppercase tracking-wide">{{ $label }}</dt>
                                    <dd class="mt-1 text-sm font-semibold text-gray-900">
                                        @if($key === 'interview_date')
                                            {{ \Illuminate\Support\Carbon::parse($notification->data[$key])->format('d M Y') }}
                                        @elseif($key === 'interview_time')
                                            {{ \Illuminate\Support\Carbon::parse($notification->data[$key])->format('h:i A') }}
                                        @else
                                            {{ ucfirst(str_replace('_', ' ', $notification->data[$key])) }}
                                        @endif
                                    </dd>
                                </div>
                            @endif
                        @endforeach
                    </dl>
                    @if(!empty($notification->data['meeting_link']))
                        <a href="{{ $notification->data['meeting_link'] }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex mt-5 px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
                            Join interview
                        </a>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-layouts.master-layout>