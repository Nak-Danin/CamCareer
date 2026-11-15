@props(['application'])

<tr class="job-row border-t border-gray-300 font-medium" data-status="{{ $application->status }}">
    <td class="ps-4 py-4">
        <p class="font-bold text-gray-800">{{ $application->career->title }}</p>
        <p class="text-sm text-gray-500">
            {{ $application->career->company->company_name }} &bull; {{ $application->career->location }}
        </p>
    </td>
    <td class="whitespace-nowrap text-sm py-4 text-gray-500">
        {{ $application->created_at->format('M d, Y') }}
    </td>
    <td class="text-sm ps-2 py-4">
        <x-seeker.application_status_badge :applicationStatus="$application->status" />
    </td>
    <td class="px-2 text-sm py-4">
        <div class="flex justify-end">
            <x-seeker.application_status_action :application="$application" />
        </div>
    </td>

</tr>