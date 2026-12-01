@props(['job'])
<a class="group" href="{{ route('seeker.viewJob',['career' => $job]) }}">
    <li class="group-hover:border-blue-800 border-2 border-gray-200 rounded-xl px-4 py-2 w-full flex flex-col gap-2">
        <div class="flex justify-between items-center font-medium">
            <h1>{{ $job->title }}</h1>
            <span class="text-green-800">{{ $job->salary_range }} $</span>
        </div>
        <div class="flex items-center gap-2 text-gray-700 border-b-2 border-gray-200 pb-2">
            <span>{{ $job->company->company_name }}</span>
            &bull;
            <span>{{ $job->location }}</span>
        </div>
        <div class="hidden md:flex gap-2 text-gray-700">
            <span>{{ $job->company->industry }}</span>
            &bull;
            <span>{{ $job->category->category_name }}</span>
            &bull;
            <span class="text-blue-800 capitalize font-medium">{{ $job->career_type }}</span>
        </div>
        <div class="flex gap-2 text-gray-700 md:hidden">
            <span>{{ $job->category->category_name }}</span>
            &bull;
            <span class="text-blue-800 capitalize font-medium">{{ $job->career_type }}</span>
        </div>
    </li>
</a>