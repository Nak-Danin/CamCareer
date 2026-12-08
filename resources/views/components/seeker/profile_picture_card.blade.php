@props(['seeker'])

@php
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Vite;

$photo = $seeker->profile ? Storage::url($seeker->profile) : Vite::asset('resources/images/image.png');
@endphp

<x-shared.card title="Profile Picture" icon="fi fi-rc-circle-user">
    <div class="flex flex-col items-center gap-4">
        <div class="relative">
            <img id="photo-preview" src="{{ $photo }}" alt="{{ $seeker->seeker_name }}"
                class="h-28 w-28 rounded-full object-cover shadow-md ring-4 ring-white outline outline-slate-200">
        </div>

        <div class="text-center">
            <p class="font-semibold text-slate-900">{{ $seeker->seeker_name }}</p>
            <p class="text-xs text-slate-500">{{ $seeker->address }}</p>
        </div>

        <div class="grid w-full grid-cols-2 gap-3">
            {{-- Belongs to #profile-form via the form attribute, so the file is sent with "Save Changes" --}}
            <label for="profile-photo"
                class="flex cursor-pointer items-center justify-center gap-2 rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-sm font-semibold text-blue-700 transition-colors hover:bg-blue-100 has-focus-visible:ring-2 has-focus-visible:ring-blue-300">
                @if($seeker->profile)
                <i class="fi fi-rr-upload mt-0.5"></i> Change Photo
                @else
                <i class="fi fi-rr-upload mt-0.5"></i> Upload Photo
                @endif
                <input id="profile-photo" type="file" name="profile" form="profile-form"
                    accept="image/jpeg,image/png,image/webp" class="sr-only">
            </label>

            <form method="POST" action="{{ route('seeker.profile.removeProfilePic') }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <button type="submit" @disabled(!$seeker->profile)
                    class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg border border-slate-200 bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-600 transition-colors hover:bg-red-50 hover:text-red-600 disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:bg-slate-100 disabled:hover:text-slate-600">
                    <i class="fi fi-rr-trash mt-0.5"></i> Remove
                </button>
            </form>
        </div>

        @error('profile')
        <p class="w-full rounded-md bg-red-50 px-3 py-2 text-xs font-medium text-red-700">{{ $message }}</p>
        @enderror

        <p class="w-full rounded-lg bg-slate-50 px-3 py-2.5  text-sm leading-relaxed text-slate-500">
            <span class="font-semibold text-slate-700">Tip:</span> Recommended square photo 400&times;400px. JPG, PNG or WebP format up to 5MB.
        </p>
    </div>
</x-shared.card>

<script>
    // Instant preview of the chosen photo before saving
    document.getElementById('profile-photo').addEventListener('change', function() {
        const file = this.files[0];
        if (file) document.getElementById('photo-preview').src = URL.createObjectURL(file);
    });
</script>