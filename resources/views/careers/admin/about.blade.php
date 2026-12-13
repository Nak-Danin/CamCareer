<x-layouts.master-layout>
    <x-shared.page-header pageTitle="About Us" description="Discover the story behind CamCareer, our mission and vision." />
    <section class="bg-white font-['Inter',sans-serif]">
        <div class="mx-auto max-w-3xl px-6 py-8 md:py-16 sm:py-24">
            <h1 class="text-3xl md:text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl">
                We help Cambodians find work that fits.
            </h1>
            <p class="mt-3 md:text-lg leading-8 text-gray-600">
                Camcareer connects job seekers across Cambodia with employers who are hiring, from first jobs and internships to senior roles. Our goal is to make searching, applying, and hiring simple and clear for everyone.
            </p>
        </div>
    </section>

    <section class="bg-gray-50 font-['Inter',sans-serif]">
        <div class="mx-auto grid max-w-5xl gap-8 md:gap-20 px-6 py-16 md:grid-cols-2">
            <div class="rounded-lg border border-gray-200 bg-white p-8">
                <h2 class="text-xl md:text-3xl font-semibold text-gray-900">Our mission</h2>
                <p class="mt-3 md:text-lg leading-7 text-gray-600">
                    Give every job seeker a fair view of the opportunities open to them, and give every employer a reliable way to reach qualified people.
                </p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-8">
                <h2 class="text-xl md:text-3xl font-semibold text-gray-900">Our vision</h2>
                <p class="mt-3 md:text-lg leading-7 text-gray-600">
                    A job market in Cambodia where talent is matched to opportunity quickly, openly, and without unnecessary barriers.
                </p>
            </div>
        </div>
    </section>

    <section class="bg-white font-['Inter',sans-serif]">
        <div class="mx-auto max-w-3xl px-6 py-16">
            <h2 class="text-3xl font-semibold text-gray-900">What we offer</h2>
            <dl class="mt-8 space-y-8 text-lg">
                <div>
                    <dt class="font-medium text-gray-900">For job seekers</dt>
                    <dd class="mt-1 leading-7 text-gray-600">
                        Browse current openings, build a profile, and apply to employers in a few steps.
                    </dd>
                </div>
                <div>
                    <dt class="font-medium text-gray-900">For employers</dt>
                    <dd class="mt-1 leading-7 text-gray-600">
                        Post jobs, review applicants, and find candidates who match your needs.
                    </dd>
                </div>
                <div>
                    <dt class="font-medium text-gray-900">For students and graduates</dt>
                    <dd class="mt-1 leading-7 text-gray-600">
                        Find internships and entry-level roles to start your career.
                    </dd>
                </div>
            </dl>

            <div class="mt-12 flex flex-wrap gap-4">
                @can("viewAny", App\Models\Career::class)
                <a href="{{ route('seeker.filterJobs') }}" class="rounded-md bg-blue-800 px-5 py-3 font-medium text-white hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                    Browse jobs
                </a>
                @elsecan("create", App\Models\Career::class)
                <a href="{{ route('careers.create') }}" class="rounded-md bg-blue-800 px-5 py-3 font-medium text-white hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                    Create New Job
                </a>
                @endcan
                <a href="{{ route('contact') }}" class="rounded-md border border-gray-300 px-5 py-3 font-medium text-gray-800 hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                    Contact us
                </a>
            </div>
        </div>
    </section>
</x-layouts.master-layout>