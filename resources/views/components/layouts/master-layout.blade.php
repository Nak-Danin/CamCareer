<?php

use Illuminate\Support\Facades\Auth;

$seeker = Auth::user()->seeker;
$company = Auth::user()->company;
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="success-message" content="{{ session('success') }}">
    <title>CamCareer - {{ ucfirst(Auth::user()->role) }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/png" href="{{ Vite::asset('resources/images/company_logo.png') }}" alt="">
    @stack('scripts')
</head>

<style>
    ::-webkit-scrollbar {
        display: none;
    }
</style>

<body>
    @can('create', App\Models\Career::class)
    <main class="w-full h-screen">
        <nav class="flex justify-between sticky items-center top-0 px-6 h-15 border-b-2 border-gray-200 bg-[#faf8ff]">
            <img class="w-20 h-10" src="{{ Vite::asset('resources/images/company_logo.png') }}" alt="Company Logo">
            <div class="flex gap-5 items-center">
                <a href="{{ route('employer.notifications') }}" class="relative inline-flex" aria-label="Notifications">
                    <i class="text-xl fa-regular fa-bell"></i>
                    @if ($unreadCount > 0)
                    <span class="absolute -top-2 -right-2 flex items-center justify-center min-w-4 h-4 px-1 rounded-full bg-red-500 text-white text-[10px] font-semibold">
                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                    </span>
                    @endif
                </a>
                <i class="text-xl fa-regular fa-circle-question"></i>
                <i class="text-xl fa-solid fa-grip-lines-vertical"></i>
                <a href="{{ route('employer.settings') }}">
                    <img class="w-7.5 h-7.5 rounded-md" src="{{$company->logo_url ? Storage::url($company->logo_url) : Vite::asset('resources/images/image.png') }}" alt="Company Logo">
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-gray-500 rounded-lg hover:bg-red-50 hover:text-red-600 transition-all duration-200 cursor-pointer">
                        <span>Logout</span>
                        <i class="fi fi-rs-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </nav>
        <section class="w-full h-[calc(100vh-60px)]">
            {{ $slot }}
        </section>
    </main>
    @endcan
    @can('viewAny', App\Models\Career::class)
    <main class="w-screen h-full relative">
        <nav class="flex justify-between sticky z-100 items-center top-0 px-6 h-15 border-b-2 border-gray-200 bg-[#faf8ff]">
            <img class="w-20 h-10" src="{{ Vite::asset('resources/images/company_logo.png') }}" alt="Company Logo">
            <div class="hidden md:flex gap-5">
                <x-seeker.nav-link href="/" :active="request()->is('/')">Home</x-seeker.nav-link>
                <x-seeker.nav-link href="/findjobs" :active="request()->is('findjobs*')">Find Jobs</x-seeker.nav-link>
                <x-seeker.nav-link href="/companies" :active="request()->is('companies*')">Companies</x-seeker.nav-link>
            </div>
            <div class="flex gap-5 items-center">
                <a href="{{ route('seeker.notifications') }}" class="relative inline-flex">
                    <i class="text-xl fa-regular fa-bell"></i>
                    @if ($unreadCount > 0)
                    <span class="absolute -top-2 -right-2 flex items-center justify-center
                     min-w-4 h-4 px-1 rounded-full bg-red-500
                     text-white text-[10px] font-semibold">
                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                    </span>
                    @endif
                </a>
                <i class="text-xl fa-regular fa-circle-question"></i>
                <i class="text-xl fa-solid fa-grip-lines-vertical"></i>
                <a href="{{ route('seeker.profile') }}">
                    <img class="w-7.5 h-7.5 rounded-md object-cover object-center" src="{{$seeker->profile ? Storage::url($seeker->profile) : Vite::asset('resources/images/image.png') }}" alt="Seeker Profile">
                </a>
                <form class="hidden md:block" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-gray-500 rounded-lg hover:bg-red-50 hover:text-red-600 transition-all duration-200 cursor-pointer">
                        <span>Logout</span>
                        <i class="fi fi-rs-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </nav>
        <section class="w-full h-full bg-[#F4F5F7]">
            {{ $slot }}
            <x-seeker.seeker_footer />
        </section>
        <footer class="md:hidden fixed bottom-0 z-100 h-12.5 w-full border-t-2 border-gray-400">
            <nav class="grid grid-cols-3 bg-white h-full">
                <div class="flex justify-center">
                    <x-seeker.nav-link href="/" :active="request()->is('/')">Home</x-seeker.nav-link>
                </div>
                <div class="flex justify-center">
                    <x-seeker.nav-link href="/findjobs" :active="request()->is('findjobs')">Find Jobs</x-seeker.nav-link>
                </div>
                <div class="flex justify-center">
                    <x-seeker.nav-link href="/companies" :active="request()->is('companies')">Companies</x-seeker.nav-link>
                </div>
            </nav>
        </footer>
    </main>
    @endcan
</body>

</html>