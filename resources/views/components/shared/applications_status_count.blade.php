@props([
'title', 'count', 'textColor'=>'gray-700'
])
@php
$colors = [
'blue' => 'text-blue-800',
'amber' => 'text-amber-700',
'green' => 'text-green-800',
];
$colorClass = $colors[$textColor] ?? 'text-gray-700'
@endphp
<main @class([ 'w-full rounded-lg px-3 py-2 flex flex-col gap-2 border border-gray-200 text-sm' , 'bg-green-100 border-green-400'=> $textColor === 'green',
    'bg-violet-100/50' => $textColor !== 'green',
    $colorClass,
    ])>
    <h1 class="text-md font-medium">{{ $title }}</h1>
    <span class="text-3xl font-semibold {{ $colors[$textColor]??'text-black' }}">{{ $count }}</span>
</main>