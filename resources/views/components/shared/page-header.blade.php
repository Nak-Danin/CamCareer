@props([
'pageTitle', 'description'
])


<section class="bg-[#f3f3fd] border-b border-[#c3c6d6] py-8 font-['Inter',sans-serif]">
    <div class="max-w-300 mx-auto px-6">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-base leading-5 text-[#434654] mb-4">
            @can('viewAny', App\Models\Career::class)
            <a class="hover:text-[#0052CC] transition-colors" href="{{ route('seeker.home') }}">Home</a>
            @endcan
            <span class="text-[#737685]" aria-hidden="true">/</span>
            <span class="text-blue-800 font-medium" aria-current="page">{{ $pageTitle }}</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-[32px] leading-10 font-semibold tracking-[-0.01em] text-[#191b23]">{{ $pageTitle }}</h1>
                <p class="text-[16px] leading-6 text-[#434654] mt-1">{{ $description }}</p>
            </div>
            <div class="inline-flex items-center bg-white border border-[#c3c6d6] px-4 py-2 rounded-lg self-start md:self-auto">
                <span class="text-base leading-4 font-medium text-[#191b23]">Last Updated: January 15, 2026</span>
            </div>
        </div>
    </div>
</section>