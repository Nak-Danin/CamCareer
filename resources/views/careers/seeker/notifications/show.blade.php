<x-layouts.master-layout>
    <div class="max-w-6xl mx-auto px-4 py-10">

        {{-- Back Button --}}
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

        {{-- Notification Card --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 sm:p-8">

            <div class="flex items-center gap-3 mb-6">

                <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-6 h-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>

                </div>

                <div>
                    <p class="text-xs md:text-sm text-gray-500">
                        Notification
                    </p>
                    <p class="text-sm font-medium text-gray-700">
                        {{ $notification->created_at->format('d M Y, h:i A') }}
                    </p>
                </div>

            </div>

            <div class="border-t border-gray-100 pt-6">

                <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
                    {{ $notification->data['title'] ?? 'Notification' }}
                </h1>

                <p class="text-gray-600 leading-relaxed mt-4">
                    {{ $notification->data['message'] ?? '' }}
                </p>

                @if(isset($notification->data['status']))
                <!-- Application Status -->
                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <p class="text-xs md:text-sm font-medium text-gray-500 uppercase tracking-wide">
                        Application status
                    </p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">
                        {{ ucfirst($notification->data['status']) }}
                    </p>
                </div>
                @endif
                <!-- Career -->
                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <p class="text-xs md:text-sm font-medium text-gray-500 uppercase tracking-wide">
                        Career Position
                    </p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">
                        {{ $career->title }}
                    </p>
                </div>
                <!-- Company -->
                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <p class="text-xs md:text-sm font-medium text-gray-500 uppercase tracking-wide">
                        Company Name
                    </p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">
                        {{ $career->company->company_name }}
                    </p>
                </div>

            </div>

        </div>

    </div>
</x-layouts.master-layout>