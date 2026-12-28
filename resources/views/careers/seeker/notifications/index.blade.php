<x-layouts.master-layout>
    <div class="max-w-6xl mx-auto px-4 py-10">
        <div class="mb-8 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl md:text-4xl font-semibold text-gray-900 flex items-center gap-3">
                    Notifications
                    <span class="text-sm md:text-base bg-blue-100 text-blue-700 px-3 py-1 rounded-lg">
                        {{ $notifications->total() }}
                    </span>
                </h1>
                <p class="text-sm md:text-lg text-gray-500 mt-1">
                    Stay updated on your job applications and interviews.
                </p>
            </div>

            <div class="relative">
                <select
                    name="filter"
                    id="filter"
                    onchange="window.location.href='?filter=' + this.value"
                    class="appearance-none border border-gray-300 rounded-lg pl-4 pr-8 py-2 text-sm text-gray-700 font-semibold outline-none bg-white cursor-pointer">
                    <option value="all" {{ request('filter', 'all') === 'all' ? 'selected' : '' }}>All</option>
                    <option value="unread" {{ request('filter') === 'unread' ? 'selected' : '' }}>Unread</option>
                    <option value="read" {{ request('filter') === 'read' ? 'selected' : '' }}>Read</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-2 top-2 flex items-center text-gray-500">
                    <i style="-webkit-text-stroke: 1px;" class="fi fi-tr-angle-small-down"></i>
                </div>
            </div>
        </div>

        <div class="bg-white shadow-sm border border-gray-200">
            @forelse($notifications as $notification)
                @if($notification->type === \App\Notifications\ApplicationStatusUpdated::class)
                    @include('careers.seeker.notifications.partials.application', ['notification' => $notification])
                @elseif($notification->type === \App\Notifications\InterviewStatusUpdated::class)
                    @include('careers.seeker.notifications.partials.interview', ['notification' => $notification])
                @else
                    @include('careers.seeker.notifications.partials.default', ['notification' => $notification])
                @endif
            @empty
                <div class="py-16 px-6 text-center">
                    <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                    <h2 class="text-base md:text-lg font-semibold text-gray-900">No notifications yet</h2>
                    <p class="text-sm md:text-base text-gray-500 mt-1">
                        We'll let you know when there's an update on your applications.
                    </p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $notifications->withQueryString()->links() }}
        </div>
    </div>
</x-layouts.master-layout>
