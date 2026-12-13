<main class="bg-[#E1E2EC] p-5 pb-30 md:px-20 md:pt-20 md:pb-10 flex flex-col gap-5">
    <section class="border-b pb-5 text-gray-400 grid grid-cols-1 md:grid-cols-4 gap-6 md:gap-20">
        <div class="flex flex-col gap-3 md:gap-4">
            <h1 class="text-heading text-3xl text-blue-800">CamCareer</h1>
            <span class="text-description text-[16px]">The leading professional recruitment platform in Cambodia, connecting premium talent with the Kingdom's most ambitious companies.</span>
        </div>
        <div class="flex flex-col gap-3 md:gap-4">
            <h1 class="text-heading text-2xl">Explore</h1>
            <a class="text-description text-[16px]" href="{{ route('seeker.filterJobs') }}">Browse Jobs</a>
            <a class="text-description text-[16px]" href="{{ route('seeker.profile') }}">My Profile</a>
            <a class="text-description text-[16px]" href="{{ route('seeker.companies') }}">Top Companies</a>
        </div>
        <div class="flex flex-col gap-3 md:gap-4">
            <h1 class="text-heading text-2xl">Company</h1>
            <a class="text-description text-[16px]" href="{{ route('about') }}">About Us</a>
            <a class="text-description text-[16px]" href="{{ route('contact') }}">Contact Us</a>
            <a class="text-description text-[16px]" href="{{ route('terms') }}">Terms of Service</a>
        </div>
        <div class="flex flex-col gap-3 md:gap-4">
            <h1 class="text-heading text-2xl">Follow us</h1>
            <span class="text-description text-[16px]">Customer Service: ( +855 ) 81 505 193</span>
            <span class="text-description text-[16px]">Working Hours: Monday ~ Friday, 8:00 AM to 05:00 PM</span>
            <span class="text-description text-[16px]">7th Floor, Olympia City, Sensok District, Phnom Penh, Cambodia</span>
        </div>
    </section>
    <section class="flex justify-between items-center">
        <span><i class="fi fi-rr-copyright"></i> 2026 CamCareer. All rights reserved.</span>
        <div class="hidden md:flex gap-4 justify-end">
            <i class="fi fi-brands-facebook"></i>
            <i class="fi fi-brands-telegram"></i>
            <i class="fi fi-brands-tik-tok"></i>
            <i class="fi fi-brands-instagram"></i>
            <i class="fi fi-brands-linkedin"></i>
        </div>
    </section>
</main>