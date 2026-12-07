@props([
'label' => null,
'name',
'value' => '',
'rows' => 5,
'required' => false,
'hint' => null,
'maxlength' => 500,
])

@php
$current = old($name, $value);
$hasError = $errors->has($name);
@endphp

<div class="flex flex-col gap-1.5 w-full">
    @if($label)
    <label for="{{ $name }}" class="text-base font-medium text-slate-700">
        {{ $label }}
        @if($required)<span class="text-red-500" aria-hidden="true">*</span>@endif
    </label>
    @endif

    <textarea
        name="{{ $name }}"
        id="{{ $name }}"
        rows="{{ $rows }}"
        maxlength="{{ $maxlength }}"
        @if($required) aria-required="true" @endif
        oninput="document.getElementById('{{ $name }}-count').textContent = this.value.length + ' characters'"
        {{ $attributes->merge(['class' => 'w-full resize-y rounded-lg border bg-white px-3 py-2.5 text-base leading-relaxed text-slate-900 shadow-sm transition-colors focus:outline-none focus:ring-2 '
            . ($hasError
                ? 'border-red-500 focus:border-red-500 focus:ring-red-100'
                : 'border-slate-300 focus:border-blue-600 focus:ring-blue-100')]) }}>{{ $current }}</textarea>

    <div class="flex items-start justify-between gap-4 text-xs text-slate-500">
        <span class="text-sm">{{ $hint }}</span>
        <span id="{{ $name }}-count" class="shrink-0 font-medium text-slate-700 text-sm">{{ mb_strlen($current) }} characters</span>
    </div>

    @error($name)
    <span class="text-xs text-red-600 font-medium">{{ $message }}</span>
    @enderror
</div>