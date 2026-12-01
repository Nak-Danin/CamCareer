@props(['applications'])

<div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-indigo-50/60 text-sm md:text-sm font-semibold uppercase tracking-wider text-slate-600">
                <tr>
                    <th class="hidden md:table-cell ps-3 py-2 text-xs md:text-sm md:px-4 md:py-4">Role &amp; Company</th>
                    <th class="ps-3 text-xs md:hidden md:text-sm md:px-4 md:py-4">Role</th>
                    <th class="hidden md:table-cell text-sm px-4 md:py-4">Date</th>
                    <th class="hidden md:table-cell p-1 text-xs md:text-sm md:px-4 md:py-4">Status</th>
                    <th class="px-3 py-2 text-xs md:text-sm md:px-4 md:py-4 text-right">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($applications as $application)
                <x-seeker.application_row :application="$application" />
                @endforeach

                {{-- Empty state: shown by the filter script when nothing matches --}}
                <tr id="empty-row" class="border-t-2 border-gray-300 {{ $applications->isEmpty() ? '' : 'hidden' }}">
                    <td colspan="4" class="px-4 py-10 text-center text-slate-500">
                        No data record found.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>