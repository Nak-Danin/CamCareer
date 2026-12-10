@props(['seeker'])

@php $cv = $seeker->cv; @endphp

<div {{ $attributes->merge(['class' => 'flex flex-col gap-4 rounded-2xl border-2 border-gray-200 bg-white p-6']) }}>
    <header class="flex items-center gap-2 text-xl font-semibold">
        <i class="fi fi-rr-document mt-1 text-blue-800"></i>
        <span>Active CV &amp; Resume</span>
    </header>

    @if (session('status'))
    <p class="rounded-md bg-emerald-50 px-3 py-2 text-sm text-emerald-800">{{ session('status') }}</p>
    @endif

    @error('cv')
    <p class="rounded-md bg-red-50 px-3 py-2 text-sm text-red-700">{{ $message }}</p>
    @enderror

    @if ($cv)
    @can('manageCv', $seeker)
    <span class="w-fit rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-sm font-semibold text-emerald-700">
        Ready for Application
    </span>
    @endcan

    <div class="rounded-xl border border-slate-200 bg-indigo-50/60 p-5">
        <div class="flex items-start gap-4">
            {{-- File icon --}}
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-red-100 text-2xl text-red-700">
                <i class="fi fi-rr-file-pdf"></i>
            </div>

            {{-- min-w-0 is what lets `truncate` work inside a flex row --}}
            <div class="min-w-0">
                <p class="truncate font-bold text-slate-900" title="{{ $cv->original_name }}">
                    {{ $cv->original_name }}
                </p>
                <p class="text-sm text-slate-600">
                    Updated {{ $cv->updated_at->diffForHumans() }} &bull; {{ $cv->readable_size }}
                </p>
            </div>
        </div>
        <div class="mt-4 flex flex-wrap md:flex-nowrap gap-2">
            @can('viewCv', $seeker)
            <a href="{{ route('cv.view', ['seeker' => $seeker]) }}" target="_blank" rel="noopener"
                class="w-fit flex items-center gap-2 rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-50">
                <i class="fi fi-rr-eye mt-1"></i> View
            </a>

            <a href="{{ route('cv.download', ['seeker' => $seeker]) }}"
                class="flex items-center gap-2 rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-blue-800 hover:bg-slate-50">
                <i class="fi fi-rr-download mt-1"></i> Download
            </a>
            @endcan

            @can('manageCv', $seeker)
            <form method="POST" action="{{ route('seeker.cv.store') }}" enctype="multipart/form-data">
                @csrf
                <label class="flex cursor-pointer items-center gap-2 rounded-md bg-blue-800 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-900">
                    <i class="fi fi-rr-upload mt-1"></i> Replace
                    <input type="file" name="cv" accept=".pdf,.doc,.docx" class="sr-only"
                        onchange="this.form.submit()">
                </label>
            </form>
            @endcan
        </div>
    </div>
    @else
    {{-- Empty state: no CV uploaded yet --}}
    @can('manageCv', $seeker)
    <div class="rounded-xl border border-dashed border-slate-300 p-6 text-center">
        <p class="text-slate-600">You haven't uploaded a CV yet.</p>

        <form method="POST" action="{{ route('seeker.cv.store') }}" enctype="multipart/form-data" class="mt-3">
            @csrf
            <label class="inline-flex cursor-pointer items-center gap-2 rounded-md bg-blue-800 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-900">
                <i class="fi fi-rr-upload"></i> Upload CV
                <input type="file" name="cv" accept=".pdf,.doc,.docx" class="sr-only"
                    onchange="this.form.submit()">
            </label>
        </form>
    </div>
    @else
    @can('viewProfile', $seeker)
    <div class="rounded-xl border border-dashed border-slate-300 p-6 text-center">
        <p class="text-slate-600">No CV available.</p>
    </div>
    @endcan
    @endcan
    @endif
</div>