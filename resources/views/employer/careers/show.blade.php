<x-layouts.employer-layout heading="">
    <div class="flex flex-col gap-5 w-full mb-5">
        <section class="flex justify-between items-center">
            <x-shared.job_heading :career="$career" />
            <div class="flex gap-3">
                <x-employer.button_link
                    link="{{ route('careers.edit',['career' => $career->slug]) }}"
                    id="btn-editjob"
                    styling="btn-warning"
                    title="Update"
                    icon="fi fi-rr-pencil" />
                @if ($career->status === 'available')
                <form action="{{ route('careers.closeout',['career' => $career]) }}" method="post">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-danger flex items-center gap-2 w-[120px] h-[64px] font-normal border-2 border-gray-300">
                        <i class="fi fi-rr-ban mt-1"></i>
                        Close
                    </button>
                </form>
                @elseif(!$career->applications->contains('status', 'offered'))
                <form action="{{ route('careers.reopen',['career' => $career]) }}" method="post">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-success flex items-center gap-2 w-[120px] h-[64px] font-normal border-2 border-gray-300">
                        <i class="fi fi-rr-time-past"></i>
                        Reopen
                    </button>
                </form>
                @endif
                <x-employer.button_link
                    link="{{ route('employer.candidates.show',['career' => $career->slug]) }}"
                    id="btn-view-candidate"
                    styling="btn-primary"
                    title="View Candidates"
                    icon="fi fi-rr-users" />
            </div>
        </section>
        <section class="grid grid-cols-3 gap-10">
            <x-employer.metric-card
                title="TOTAl APPLICATIONS"
                :value="$applicationsCount"
                icon="fi fi-rr-document" />
            <x-employer.metric-card
                title="New Applications"
                :value="$recentApplicationsCount"
                icon="fi fi-rr-document" />
            <x-employer.metric-card
                title="Interviews Schedule"
                :value="$interviewsCount"
                icon="fi fi-rr-document" />

        </section>
        <section class="w-full bg-white border border-gray-100 shadow-sm pb-5 rounded-t-md">
            <h1 class="w-full p-5 bg-[#f3f3fd] text-xl font-medium border-b-2 border-gray-200">Job Description</h1>
            <div class="flex flex-col gap-5 p-5">
                <section class="flex flex-col gap-2">
                    <h1 class="text-blue-700 text-lg uppercase">The Role</h1>
                    <span>{{ $career->description }}</span>
                </section>
                <section class="flex flex-col gap-2">
                    <h1 class="text-blue-700 text-lg uppercase">Key Qualifications</h1>
                    <ul class="flex flex-col gap-3">
                        @foreach ($career->requirements as $requirement)
                        <li class="flex gap-2 items-baseline"><i class="fi fi-ss-circle text-gray-500 text-[6px]"></i>{{ $requirement }}</li>
                        @endforeach
                    </ul>
                </section>
                <section class="flex flex-col gap-2">
                    <h1 class="text-blue-700 text-lg uppercase">Job Responsibilities</h1>
                    <ul class="flex flex-col gap-3">
                        @foreach ($career->responsibilities as $responsibility)
                        <li class="flex gap-2 items-baseline"><i class="fi fi-ss-circle text-gray-500 text-[6px]"></i>{{ $responsibility }}</li>
                        @endforeach
                    </ul>
                </section>
                <section class="flex flex-col gap-2">
                    <h1 class="text-blue-700 text-lg uppercase">Job Benefits</h1>
                    <ul class="flex flex-col gap-3">
                        @foreach ($career->benefits as $benefit)
                        <li class="flex gap-2 items-baseline"><i class="fi fi-ss-circle text-gray-500 text-[6px]"></i>{{ $benefit }}</li>
                        @endforeach
                    </ul>
                </section>
            </div>
            <div class="grid grid-cols-4 gap-5 p-5">
                <x-shared.job_description_card
                    title="Compensation"
                    :value="'$ ' . $career->salary_range . ' (USD)'" />
                <x-shared.job_description_card
                    title="Employment Type"
                    :value="$career->career_type" />
                <x-shared.job_description_card
                    title="Location"
                    :value="$career->location" />
                <x-shared.job_description_card
                    title="Total Interview Rounds"
                    :value="$career->total_interview_round" />
            </div>
        </section>
    </div>
</x-layouts.employer-layout>