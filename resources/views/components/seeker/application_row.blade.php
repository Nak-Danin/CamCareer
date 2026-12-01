@props(['application'])

<tr class="job-row border-t border-gray-300 font-medium" data-status="{{ $application->status }}">
    <td class="px-4 py-4 flex flex-col gap-2 md:table-cell">
        <p class="font-bold text-gray-800">{{ $application->career->title }}</p>
        <p class="text-xs md:text-sm text-gray-500 ">
            {{ $application->career->company->company_name }} &bull; {{ $application->career->location }}
        </p>
        <div class="md:hidden">
            <x-seeker.application_status_badge :applicationStatus="$application->status" />
        </div>
    </td>
    <td class="hidden md:table-cell whitespace-nowrap text-sm py-4 text-gray-500">
        {{ $application->created_at->format('M d, Y') }}
    </td>
    <td class="hidden md:table-cell whitespace-nowrap text-sm px-4 py-4 text-gray-500">
        <x-seeker.application_status_badge :applicationStatus="$application->status" />
    </td>
    <td class="w-30 md:w-fit px-4 text-sm py-4">
        <div class="flex justify-end w-full">
            <x-seeker.application_status_action :application="$application" />
        </div>
    </td>

</tr>