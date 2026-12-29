<x-layouts.master-layout>
    <section class="bg-white font-['Inter',sans-serif] antialiased">
        <x-shared.page-header pageTitle="Contact Us" description="Send us a message and we will reply by email." />
        <div class="mx-auto grid max-w-5xl gap-12 px-6 py-8 sm:py-10 lg:grid-cols-5">
            <div class="lg:col-span-2">
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Get in touch with us</h1>
                <p class="mt-4 leading-7 text-gray-600">
                    Questions about your account, a job posting, or partnering with Camcareer? Send us a message and we will reply by email.
                </p>

                <dl class="mt-8 space-y-5 text-gray-600">
                    <div>
                        <dt class="font-semibold text-gray-900">Email</dt>
                        <dd><a href="mailto:info@camcareer.com" class="text-blue-600 hover:underline">info@camcareer.com</a></dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-900">Phone</dt>
                        <dd>( +855 ) 81 505 193</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-900">Office</dt>
                        <dd>Phnom Penh, Cambodia</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-gray-900">Hours</dt>
                        <dd>Monday to Friday, 8:00 to 17:00</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-3">
                @if (session('status'))
                <div role="status" class="mb-6 rounded-md border border-green-200 bg-green-50 p-4 text-green-800">
                    {{ session('status') }}
                </div>
                @endif

                <form method="POST" action="{{ route('submitMessage') }}" class="space-y-6">
                    @csrf

                    <div>
                        @php
                        $user = auth()->user();
                        $defaultName = match ($user?->role) {
                        'seeker' => trim($user->seeker?->first_name . ' ' . $user->seeker?->last_name),
                        'employer' => $user->company?->company_name,
                        default => $user?->name,
                        };
                        @endphp
                        <x-shared.input-field label="Full name" name="name" autocomplete="name" :value="old('name', $defaultName)" required />
                        @error('name')
                        <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    @guest
                    <div>
                        <x-shared.input-field label="Email address" name="email" type="email" autocomplete="email" required />
                        @error('email')
                        <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    @endguest

                    <div>
                        <x-shared.input-field label="Subject" name="subject" required />
                        @error('subject')
                        <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <x-shared.textarea-field
                            label="Message"
                            name="message"
                            :rows="6"
                            :maxlength="3000"
                            :required="true"
                            hint="Tell us how we can help." />
                        @error('message')
                        <p class="mt-1 text-sm text-red-600" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="rounded-md text-base bg-blue-800 px-6 py-3 font-medium text-white hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                        Send message
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.master-layout>