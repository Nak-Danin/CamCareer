@props([
'seeker','applications'
])

@php

$counts = [
'applied' => $seeker->applications()->count(),
'shortlisted' => $seeker->applications()->shortlisted()->count(),
'interview' => $seeker->applications()->interviews()->count(),
'offered' => $seeker->applications()->offers()->count(),
'hired' => $seeker->applications()->where('status', 'hired')->count(),
'withdrawn' => $seeker->applications()->where('status', 'withdrawn')->count(),
'rejected' => $seeker->applications()->where('status', 'rejected')->count(),
];
@endphp
<main class="w-full flex flex-col gap-5">
    <header class="flex gap-2 items-center font-semibold text-xl md:text-2xl">
        <i class="fi fi-ss-grip-dots mt-1 text-blue-800"></i>
        <span>Application Pipeline & Status</span>
    </header>
    <section class="w-full grid grid-cols-2 md:grid-cols-4 justify-evenly gap-4">
        <x-shared.applications_status_count title="Applied" :count="$counts['applied']" />
        <x-shared.applications_status_count title="Shortlisted" :count="$counts['shortlisted']" textColor="blue" />
        <x-shared.applications_status_count title="Interviews" :count="$counts['interview']" textColor="amber" />
        <x-shared.applications_status_count title="Offers" :count="$counts['offered']" textColor="green" />
    </section>
    <section>
        {{-- Filter buttons --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-2 p-0 md:p-1 font-medium text-gray-600">
            <button type="button"
                onclick="filterJobs('all', this)"
                class="filter-tab cursor-pointer bg-blue-800 text-white text-sm rounded-md px-4 py-1 transition-colors">
                All Applications ({{ $applications->count() }})
            </button>
            @foreach ([
            'applied' => 'Applied',
            'shortlisted' => 'Shortlisted',
            'interview' => 'Interviews',
            'offered' => 'Offers',
            'hired' => 'Hired',
            'withdrawn' => 'Offer Declined',
            'rejected' => 'Rejected',
            ] as $key => $label)
            <button type="button"
                onclick="filterJobs('{{ $key }}', this)"
                class="filter-tab cursor-pointer border-2 border-gray-200 rounded-md px-4 py-1 text-sm transition-colors">
                {{ $label }} ({{ $counts[$key] }})
            </button>
            @endforeach
        </div>
    </section>
    <section>
        <x-seeker.applications_table :applications="$applications" />
    </section>
    {{-- Filter Script --}}
    <script>
        const ACTIVE = 'filter-tab cursor-pointer rounded-md px-4 py-1 text-sm transition-colors bg-blue-800 text-white';
        const INACTIVE = 'filter-tab cursor-pointer border-2 border-gray-200 rounded-md px-4 py-1 text-sm transition-colors text-gray-600 hover:text-blue-800';

        function filterJobs(status, selectedBtn) {
            document.querySelectorAll('.filter-tab').forEach(btn => btn.className = INACTIVE);
            selectedBtn.className = ACTIVE;

            let visible = 0;

            document.querySelectorAll('.job-row').forEach(row => {
                const show = status === 'all' || row.dataset.status === status;
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            // Show the empty row only when no job rows are visible
            document.getElementById('empty-row').classList.toggle('hidden', visible > 0);
        }
    </script>
</main>