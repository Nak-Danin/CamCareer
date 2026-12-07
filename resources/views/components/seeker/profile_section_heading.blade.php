@props(['icon', 'title', 'description' => null])

<header class="flex flex-col gap-1 border-b border-slate-100 pb-4">
    <div class="flex items-center gap-2.5 text-blue-800">
        <i class="{{ $icon }} mt-1 text-lg font-medium"></i>
        <h2 class="text-lg md:text-xl font-semibold text-slate-900">{{ $title }}</h2>
    </div>
    @if($description)
    <span class="text-sm md:text-base text-slate-500">{{ $description }}</span>
    @endif
</header>