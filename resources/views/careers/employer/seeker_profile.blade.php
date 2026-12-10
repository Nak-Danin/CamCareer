@php
$seeker_name = $seeker->first_name . " " . $seeker->last_name;
$profile_pic = $seeker->profile ? Storage::url($seeker->profile) : Vite::asset('resources/images/image.png');
@endphp
<x-layouts.employer-layout heading="">
    <main class="flex flex-col gap-5 p-4">
        <section class="hidden md:flex justify-between items-center">
            <div class="flex gap-2 md:text-xl font-medium">
                <a class="text-gray-700" href="{{ $jobSlug ? route('employer.candidates.show', ['career' => $jobSlug]) : route('employer.candidates') }}">Candidates</a>
                <i class="fi fi-rr-angle-small-right mt-1"></i>
                <span class="text-blue-800">View Seeker Profile</span>
            </div>
            <!-- Button Link -->
            <div class="flex justify-end gap-3 font-medium">
                <button class="cursor-pointer rounded-md px-3 py-2 flex gap-2 items-center border-2 bg-white border-gray-200"><i class="fi fi-rr-share"></i><span class="mb-1">Share Profile</span></button>
                @if ($seeker->cv()->exists())
                <a href="{{ route('cv.download', ['seeker' => $seeker]) }}" class="cursor-pointer rounded-md px-3 py-2 flex gap-2 items-center border-2 bg-white border-gray-200 text-blue-800"><i class="fi fi-br-download"></i><span class="mb-1">Dowbload CV</span></a>
                @endif
            </div>
        </section>
        <section class="w-full h-100 md:h-100 relative border-2 border-gray-200 rounded-md">
            <div class="h-1/4 md:h-1/2 w-full bg-linear-to-r from-blue-700 via-indigo-700 to-violet-600 rounded-t-md"></div>
            <aside class="flex md:hidden gap-2 absolute top-5 right-5 text-white">
                <div class="py-2 px-3 bg-blue-300/50 rounded-md">
                    <i class="fi fi-rr-share"></i>
                </div>
                <div class="py-2 px-3 bg-blue-300/50 rounded-md">
                    <a href="{{ route('cv.download', ['seeker' => $seeker]) }}"><i class="fi fi-br-download"></i></a>
                </div>
            </aside>
            <div class="h-3/4 md:h-1/2 w-full bg-white rounded-b-xl ">
                <!-- This is for mobile app viewport -->
                <main class="flex md:hidden flex-col gap-1 px-5">
                    <h1 class="text-2xl font-semibold mt-15">
                        {{ $seeker_name }}
                    </h1>
                    <h1 class="text-sm font-medium text-blue-900">
                        {{ $seeker->title }}
                    </h1>
                    <div class="flex text-sm gap-2 items-center italic text-gray-600">
                        <i class="fi fi-rs-marker text-blue-800 mt-1"></i>
                        <span>{{ $seeker->location }}, Cambodia</span>
                        &bull;
                        <span>Joined {{ $seeker->created_at->diffForHumans() }}</span>
                    </div>
                    <section class="flex flex-col gap-2 mt-2">
                        <div class="px-2 flex gap-2 items-center bg-violet-100/50 rounded-md text-sm w-fit">
                            <i class="fi fi-rr-envelope mt-1 text-blue-800"></i>
                            <span>{{ $seeker->user->email }}</span>
                        </div>
                        <div class="flex gap-2 justify-between">
                            <div class="px-2 flex gap-2 items-center bg-violet-100/50 rounded-md text-sm w-fit">
                                <i class="fi fi-rr-phone-call mt-1 text-blue-800"></i>
                                <span>{{ $seeker->phone }}</span>
                            </div>
                            <div class="px-2 flex gap-2 items-center bg-violet-100/50 rounded-md text-sm w-fit">
                                <i class="fi fi-tr-file-edit mt-1 text-blue-800"></i>
                                <span>Updated {{ $seeker->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </section>
                </main>
            </div>
            <div class="absolute h-25 md:h-40 top-1/4 md:top-1/2 -translate-y-1/2 left-5 md:left-10 items-end flex gap-5">
                <img class="w-25 md:w-40 h-full rounded-md border-3 border-white shadow-md object-cover object-center" src="{{ $profile_pic }}" alt="Profile-pic">
                <section class="hidden md:flex h-32 flex-col gap-5">
                    <h1 class="text-3xl text-white font-semibold">
                        {{ $seeker_name }}
                    </h1>
                    <section class="flex flex-col gap-1">
                        <h1 class="text-xl text-blue-900 font-medium">
                            {{ $seeker->title }}
                        </h1>
                        <div class="flex text-md gap-2 items-center italic text-gray-600">
                            <i class="fi fi-rs-marker text-blue-800 mt-1"></i>
                            <span>{{ $seeker->location }}, Cambodia</span>
                            &bull;
                            <span>Joined {{ $seeker->created_at->diffForHumans() }}</span>
                        </div>
                    </section>
                </section>
            </div>
            <section class="hidden md:block absolute bottom-0 px-10 h-25 w-full ">
                <main class="flex gap-3 items-center h-20 w-full text-gray-700 font-medium">
                    <div class="px-2 py-1 flex gap-2 items-center bg-violet-100/50 rounded-md">
                        <i class="fi fi-rr-envelope mt-1 text-blue-800"></i>
                        <span>{{ $seeker->user->email }}</span>
                    </div>
                    <div class="px-2 py-1 flex gap-2 items-center bg-violet-100/50 rounded-md">
                        <i class="fi fi-rr-phone-call mt-1 text-blue-800"></i>
                        <span>{{ $seeker->phone }}</span>
                    </div>
                    <div class="px-2 py-1 flex gap-2 items-center bg-violet-100/50 rounded-md">
                        <i class="fi fi-tr-file-edit mt-1 text-blue-800"></i>
                        <span>Updated {{ $seeker->updated_at->diffForHumans() }}</span>
                    </div>
                </main>
            </section>
        </section>
        <section class="grid grid-cols-1 md:grid-cols-[1fr_2fr] gap-5">
            <main class="flex flex-col gap-10">
                <x-seeker.active_cv :seeker="$seeker" class="rounded-md" />
            </main>
            <main class="flex flex-col gap-10 h-full">
                <section class="h-full p-5 flex flex-col gap-5 rounded-md bg-white border-2 border-gray-200">
                    <div class="flex w-full justify-between">
                        <div class="flex w-full gap-2 items-center font-semibold text-xl md:text-2xl">
                            <i class="fi fi-tr-newspaper text-blue-800"></i>
                            <h1>Professional Summary</h1>
                        </div>
                    </div>
                    <span class="text-lg text-gray-800">{{ $seeker->bio }}</span>
                </section>
            </main>
        </section>
    </main>
</x-layouts.employer-layout>