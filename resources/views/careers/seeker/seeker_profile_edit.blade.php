<x-layouts.master-layout>
    <main class="flex flex-col gap-3 md:gap-5">
        <header class="bg-white">
            <div class="flex gap-2 text-gray-600 px-5 md:px-35 py-2 md:py-5 border-b-2 border-gray-200 font-semibold">
                <a href="{{ route('seeker.profile', ['seeker' => $seeker]) }}">Job Seeker Profile /</a>
                <span class="text-blue-800">Edit Profile</span>
            </div>
            <div class="flex flex-col gap-2 py-2 md:py-5 px-5 md:px-35">
                <div class="flex gap-2 item-start">
                    <h1 class="text-3xl font-semibold">Edit Profile</h1>
                    <span class="text-xs rounded-full h-fit px-2 bg-sky-100 border border-blue-500 text-blue-800 font-semibold">Draft Active</span>
                </div>
                <span class="text-gray-600 text-sm md:text-lg">Update your personal details, contact info, and public presence on CamCareer</span>
            </div>
        </header>
        <div class="mx-auto w-full max-w-[95%] md:max-w-[85%] px-2 md:px-4 py-2 md:py-6 pb-20 md:pb-8">
            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">

                {{-- ============ Left: main form ============ --}}
                <form id="profile-form" method="POST" action="{{ route('seeker.profile.update') }}" enctype="multipart/form-data"
                    class="lg:col-span-2">
                    @csrf
                    @method('PATCH')

                    <x-shared.card class="flex flex-col p-6 md:p-8">

                        @if (session('status'))
                        <p class="rounded-md bg-emerald-50 px-3 py-2 text-sm text-emerald-800">{{ session('status') }}</p>
                        @endif

                        {{-- Basic information --}}
                        <section class="flex flex-col gap-5">
                            <x-seeker.profile_section_heading
                                icon="fi fi-rr-user"
                                title="Basic Information"
                                description="Primary details visible to recruiters and employers across Cambodia." />
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <x-shared.input-field
                                    placeholder="Enter your first name"
                                    variant="outline"
                                    label="Firstname"
                                    name="first_name"
                                    :value="$seeker->first_name"
                                    icon="fi fi-rr-id-badge"
                                    icon-position="right"
                                    required />

                                <x-shared.input-field
                                    placeholder="Enter your last name"
                                    variant="outline"
                                    label="Lastname"
                                    name="last_name"
                                    :value="$seeker->last_name"
                                    icon="fi fi-rr-id-badge"
                                    icon-position="right"
                                    required />
                            </div>
                            <x-shared.input-field
                                placeholder="e.g. Junior Web Developer, UI/UX Designer"
                                variant="outline"
                                label="Professional Title"
                                name="title"
                                :value="$seeker->title"
                                icon="fi fi-rr-badge"
                                icon-position="right"
                                required />

                            <x-shared.textarea-field
                                placeholder="Introduce yourself, highlight your skills, experience, and career interests..."
                                label="Professional Bio Summary"
                                name="bio"
                                :value="$seeker->bio"
                                hint="Highlight key skills, experience level, and domain strengths."
                                :rows="5"
                                :maxlength="500"
                                required />
                        </section>

                        {{-- Contact & location --}}
                        <section class="flex flex-col gap-5 border-t border-slate-100 pt-6">
                            <x-seeker.profile_section_heading
                                icon="fi fi-rr-address-book"
                                title="Contact & Location Information"
                                description="How verified employers and headhunters will get in touch with you." />

                            {{-- Contact & location --}}
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <x-shared.input-field
                                    readonly
                                    placeholder="Enter your email address"
                                    variant="outline"
                                    label="Email Address"
                                    name="email"
                                    type="email"
                                    :value="$user->email"
                                    icon="fi fi-rr-envelope"
                                    required />

                                <x-shared.input-field
                                    placeholder="e.g. +855 12 345 678"
                                    variant="outline"
                                    label="Phone Number"
                                    name="phone"
                                    :value="$seeker->phone"
                                    type="tel"
                                    icon="fi fi-rr-phone-call"
                                    required />
                            </div>
                            <x-shared.input-field
                                placeholder="e.g. Phnom Penh, Cambodia"
                                variant="outline"
                                label="Address / Location"
                                name="location"
                                :value="$seeker->location"
                                icon="fi fi-rr-marker"
                                required />

                        </section>

                        {{-- Actions --}}
                        <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                            <a href="{{ route('seeker.profile') }}"
                                class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50">
                                Cancel
                            </a>
                            <button type="submit"
                                class="flex cursor-pointer items-center gap-2 rounded-lg bg-blue-800 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-300">
                                <i class="fi fi-rr-check mt-0.5"></i> Save Changes
                            </button>
                        </div>
                    </x-shared.card>
                </form>
                {{-- ============ Right: side cards ============ --}}
                <aside class="flex flex-col gap-6">
                    <x-seeker.profile_picture_card :seeker="$seeker" />
                    <x-seeker.active_cv :seeker="$seeker" />
                </aside>
            </div>
        </div>
    </main>
</x-layouts.master-layout>