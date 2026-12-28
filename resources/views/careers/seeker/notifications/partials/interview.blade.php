<a href="{{ route('seeker.notifications.show', $notification->id) }}"
    class="flex items-start gap-4 p-5 border-b-2 border-gray-100 hover:bg-gray-50 transition {{ $notification->read_at ? 'bg-white' : 'bg-blue-50/40' }}">
    <div class="shrink-0 w-11 h-11 rounded-full flex items-center justify-center {{ $notification->read_at ? 'bg-gray-100 text-gray-500' : 'bg-blue-100 text-blue-600' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 md:w-6 md:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
        </svg>
    </div>
    <div class="flex-1 min-w-0">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-sm md:text-lg font-semibold text-gray-900">
                {{ $notification->data['title'] ?? 'Interview update' }}
            </h2>
            @if(!$notification->read_at)
                <span class="w-2 h-2 bg-blue-600 rounded-full shrink-0" aria-label="Unread"></span>
            @endif
        </div>
        <p class="text-sm md:text-base text-gray-600 mt-1">
            {{ $notification->data['message'] ?? 'There is an update to your interview.' }}
        </p>
        @if(!empty($notification->data['jobTitle']) || !empty($notification->data['company_name']))
            <p class="text-sm text-gray-700 mt-2">
                {{ $notification->data['jobTitle'] ?? 'Interview' }}
                @if(!empty($notification->data['company_name']))
                    <span class="text-gray-500">at {{ $notification->data['company_name'] }}</span>
                @endif
            </p>
        @endif
        @if(!empty($notification->data['interview_date']))
            <p class="text-xs md:text-sm text-gray-500 mt-2">
                {{ \Illuminate\Support\Carbon::parse($notification->data['interview_date'])->format('M j, Y') }}
                @if(!empty($notification->data['interview_time']))
                    at {{ \Illuminate\Support\Carbon::parse($notification->data['interview_time'])->format('g:i A') }}
                @endif
            </p>
        @endif
        <p class="text-xs md:text-sm text-gray-400 mt-2">{{ $notification->created_at->diffForHumans() }}</p>
    </div>
</a>
