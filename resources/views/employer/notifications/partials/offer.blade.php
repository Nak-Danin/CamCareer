<a href="{{ route('employer.notifications.show', $notification->id) }}"
    class="flex items-start gap-4 p-5 border-b-2 border-gray-100 hover:bg-gray-50 transition {{ $notification->read_at ? 'bg-white' : 'bg-blue-50/40' }}">
    <div class="shrink-0 w-11 h-11 rounded-full flex items-center justify-center {{ $notification->read_at ? 'bg-gray-100 text-gray-500' : 'bg-blue-100 text-blue-600' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 md:w-6 md:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7h-3V5a2 2 0 00-2-2H9a2 2 0 00-2 2v2H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2zM9 5h6v2H9V5zm-7 6h20M10 11v2h4v-2" />
        </svg>
    </div>
    <div class="flex-1 min-w-0">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-sm md:text-lg font-semibold text-gray-900">
                {{ $notification->data['title'] ?? 'Offer response' }}
            </h2>
            @if(!$notification->read_at)
                <span class="w-2 h-2 bg-blue-600 rounded-full shrink-0" aria-label="Unread"></span>
            @endif
        </div>
        <p class="text-sm md:text-base text-gray-600 mt-1">
            {{ $notification->data['message'] ?? 'A candidate responded to a job offer.' }}
        </p>
        @if(!empty($notification->data['status']))
            <span class="inline-flex mt-3 px-2.5 py-1 rounded-full bg-gray-100 text-xs font-medium text-gray-700">
                {{ ucfirst(str_replace('_', ' ', $notification->data['status'])) }}
            </span>
        @endif
        <p class="text-xs md:text-sm text-gray-400 mt-2">{{ $notification->created_at->diffForHumans() }}</p>
    </div>
</a>
