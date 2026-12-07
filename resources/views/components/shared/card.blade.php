@props([
'title' => null,
'icon' => null
])

<section {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200 bg-white p-6 shadow-sm']) }}>
    <div class="flex gap-2 items-center">
        @if($icon)
        <i class="{{ $icon }}"></i>
        @endif
        @if($title)
        <h2 class="mb-4 border-b border-slate-100 pb-3 text-xl font-semibold text-slate-900">{{ $title }}</h2>
        @endif
    </div>
    {{ $slot }}
</section>