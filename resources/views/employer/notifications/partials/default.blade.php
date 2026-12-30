<a href="{{ route('employer.notifications.show', $notification->id) }}"
    class="flex items-start gap-4 p-5 border-b-2 border-gray-100 hover:bg-gray-50 transition {{ $notification->read_at ? 'bg-white' : 'bg-blue-50/40' }}">
    <div class="shrink-0 w-11 h-11 rounded-full flex items-center justify-center {{ $notification->read_at ? 'bg-gray-100 text-gray-500' : 'bg-blue-100 text-blue-600' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 md:w-6 md:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
    </div>
    <div class="flex-1 min-w-0">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-sm md:text-lg font-semibold text-gray-900">
                {{ $notification->data['title'] ?? 'Notification' }}
            </h2>
            @if(!$notification->read_at)
                <span class="w-2 h-2 bg-blue-600 rounded-full shrink-0" aria-label="Unread"></span>
            @endif
        </div>
        <p class="text-sm md:text-base text-gray-600 mt-1">
            {{ $notification->data['message'] ?? 'You have a new update.' }}
        </p>
        <p class="text-xs md:text-sm text-gray-400 mt-2">{{ $notification->created_at->diffForHumans() }}</p>
    </div>
</a>
