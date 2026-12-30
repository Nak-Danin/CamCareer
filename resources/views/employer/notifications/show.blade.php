<x-layouts.employer-layout heading="">
    <div class="w-full pb-10">
        <a href="{{ route('employer.notifications') }}"
            class="inline-flex items-center gap-2 text-sm md:text-lg text-gray-500 hover:text-blue-600 transition mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back to notifications
        </a>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 sm:p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center" aria-hidden="true">
                    @if($notification->type === \App\Notifications\NewApplicationReceived::class)
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    @else
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7h-3V5a2 2 0 00-2-2H9a2 2 0 00-2 2v2H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2zM9 5h6v2H9V5zm-7 6h20M10 11v2h4v-2" />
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

                @if(!empty($notification->data['status']))
                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <p class="text-xs md:text-sm font-medium text-gray-500 uppercase tracking-wide">Application status</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">
                        {{ ucfirst(str_replace('_', ' ', $notification->data['status'])) }}
                    </p>
                </div>
                @endif

                @if($application)
                <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                    @if($application->seeker)
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <dt class="text-xs md:text-sm font-medium text-gray-500 uppercase tracking-wide">Candidate</dt>
                        <dd class="mt-1 text-sm font-semibold text-gray-900">
                            {{ $application->seeker->first_name }} {{ $application->seeker->last_name }}
                        </dd>
                    </div>
                    @endif
                    @if($application->career)
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <dt class="text-xs md:text-sm font-medium text-gray-500 uppercase tracking-wide">Career position</dt>
                        <dd class="mt-1 text-sm font-semibold text-gray-900">{{ $application->career->title }}</dd>
                    </div>
                    @endif
                </dl>
                @if($application->career)
                <a href="{{ route('employer.candidates.show', $application->career) }}"
                    class="inline-flex mt-5 px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
                    View applicants
                </a>
                @endif
                @endif
            </div>
        </div>
    </div>
</x-layouts.employer-layout>