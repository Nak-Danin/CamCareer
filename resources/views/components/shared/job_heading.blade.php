@props([
'career'
])

<main class="flex w-full md:w-fit flex-col gap-2 md:gap-4 bg-white md:bg-transparent p-5 md:p-0 border-2 md:border-0 border-gray-300 rounded-md">
    <div class="flex items-center gap-4">
        <div class="flex w-full flex-col md:flex-row gap-4 items-baseline md:items-center">
            <div class="md:hidden flex justify-between items-center w-full">
                <i class="{{ $career->category->icon }} text-4xl md:text-2xl w-fit md:w-full text-blue-800 bg-blue-200 px-2 py-1 md:py-0 pt-1 rounded-md"></i>
                @can('viewAny', \App\Models\Career::class)
                {{-- Your existing Apply Now / Applied buttons --}}
                @endcan
            </div>
            <i class="hidden md:block {{ $career->category->icon }} text-2xl text-blue-800 bg-blue-200 px-2 pt-1 rounded-md"></i>
            {{-- Career title and status belong to the same block --}}
            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="text-2xl text-heading md:text-3xl">
                    {{ $career->title }}
                    @if ($career->status === 'available')
                    <span class="inline-block align-middle text-sm text-green-600 bg-green-200 rounded px-2 py-1 font-medium uppercase ml-2">
                        Available
                    </span>
                    @else
                    <span class="inline-block align-middle text-sm text-red-600 bg-red-200 rounded px-2 py-1 font-medium uppercase ml-2">
                        Unavailable
                    </span>
                    @endif
                </h1>
            </div>

        </div>
    </div>
    @can('viewAny', \App\Models\Career::class)
    <div class="flex gap-2 text-md text-blue-800 font-medium">
        <i class="fi fi-rs-building"></i>
        <h1>{{ $career->company->company_name }}</h1>
    </div>
    @endcan
    <div class="flex gap-4 items-center text-gray-700">
        <span><i class="fi fi-rs-marker text-red-700"></i> {{ $career->location }}</span>
        <i class="fi fi-ss-circle text-[8px] mt-1 text-green-500"></i>
        <span>Posted {{$career->created_at->diffForHumans()}}</span>
    </div>
</main>