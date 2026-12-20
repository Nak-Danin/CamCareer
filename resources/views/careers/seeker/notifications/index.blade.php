<x-layouts.master-layout>
    <div class="max-w-6xl mx-auto px-4 py-10">

        {{-- Page Header --}}
        <div class="mb-8 flex items-center justify-between gap-4">

            {{-- Title --}}
            <div>
                <h1 class="text-2xl md:text-4xl font-semibold text-gray-900 flex items-center gap-3">
                    Notifications
                    <span class="text-sm md:text-base bg-blue-100 text-blue-700 px-3 py-1 rounded-lg">
                        {{ $notifications->count() }}
                    </span>
                </h1>

                <p class="text-sm md:text-lg text-gray-500 mt-1">
                    Stay updated on your job applications.
                </p>
            </div>

            {{-- Filter --}}
            <div class="relative">
                <select
                    name="filter"
                    id="filter"
                    onchange="window.location.href='?filter=' + this.value"
                    class="appearance-none border border-gray-300 rounded-lg
               pl-4 pr-8 py-2 text-sm text-gray-700 font-semibold
               outline-none bg-white cursor-pointer">
                    <option value="all" {{ request('filter', 'all') === 'all' ? 'selected' : '' }}>
                        All
                    </option>

                    <option value="unread" {{ request('filter') === 'unread' ? 'selected' : '' }}>
                        Unread
                    </option>

                    <option value="read" {{ request('filter') === 'read' ? 'selected' : '' }}>
                        Read
                    </option>
                </select>

                {{-- Custom Dropdown Arrow --}}
                <div class="pointer-events-none absolute inset-y-0 right-2 top-2 flex items-center text-gray-500">
                    <i style="-webkit-text-stroke: 1px;" class="fi fi-tr-angle-small-down"></i>
                </div>
            </div>

        </div>

        {{-- Notification List --}}
        <div class="bg-white shadow-sm border border-gray-200">

            @forelse($notifications as $notification)

            <a href="{{ route('seeker.notifications.show', $notification->id) }}"
                class="flex items-start gap-4 p-5 border-b-2 border-gray-100 hover:bg-gray-50 transition bg-white">
                {{-- Notification Icon --}}
                <div class="shrink-0 w-11 h-11 rounded-full flex items-center justify-center
                    {{ $notification->read_at ? 'bg-gray-100 text-gray-500' : 'bg-blue-100 text-blue-600' }}">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 md:w-7 h-5 md:h-7"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>

                </div>

                {{-- Notification Content --}}
                <div class="flex-1 min-w-0">

                    <div class="flex items-center justify-between gap-3">

                        <h3 class="text-sm md:text-lg font-semibold text-gray-900">
                            {{ $notification->data['title'] ?? 'Notification' }}
                        </h3>

                        @if(!$notification->read_at)
                        <span class="w-2 h-2 bg-blue-600 rounded-full shrink-0"></span>
                        @endif

                    </div>

                    <p class="text-sm md:text-base text-gray-600 mt-1">
                        {{ $notification->data['message'] ?? '' }}
                    </p>

                    <p class="text-xs md:text-sm text-gray-400 mt-2">
                        {{ $notification->created_at->diffForHumans() }}
                    </p>

                </div>

            </a>

            @empty

            <div class="py-16 px-6 text-center">

                <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-7 h-7 text-gray-400"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </div>

                <h3 class="text-base md:text-lg font-semibold text-gray-900">
                    No notifications yet
                </h3>

                <p class="text-sm md:text-base text-gray-500 mt-1">
                    We'll let you know when there's an update on your applications.
                </p>

            </div>

            @endforelse

        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $notifications->links() }}
        </div>

    </div>
</x-layouts.master-layout>