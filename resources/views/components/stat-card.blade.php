@props([
    'title' => '',
    'value' => '0',
    'icon' => null,
    'description' => null,
    'color' => 'indigo', // indigo, emerald, amber, rose, slate
])

@php
    $colorMap = [
        'indigo' => ['bg' => 'bg-indigo-50 text-indigo-600', 'border' => 'border-indigo-100'],
        'emerald' => ['bg' => 'bg-emerald-50 text-emerald-600', 'border' => 'border-emerald-100'],
        'amber' => ['bg' => 'bg-amber-50 text-amber-600', 'border' => 'border-amber-100'],
        'rose' => ['bg' => 'bg-rose-50 text-rose-600', 'border' => 'border-rose-100'],
        'slate' => ['bg' => 'bg-slate-100 text-slate-600', 'border' => 'border-slate-200'],
    ];
    $selectedColor = $colorMap[$color] ?? $colorMap['indigo'];
@endphp

<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl border border-slate-200/80 p-5 shadow-subtle hover:shadow-card transition-all duration-200']) }}>
    <div class="flex items-center justify-between">
        <div class="min-w-0 flex-1">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 truncate">{{ $title }}</p>
            <p class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">{{ $value }}</p>
            @if($description)
                <p class="text-xs text-slate-500 mt-1 flex items-center gap-1">{{ $description }}</p>
            @endif
        </div>
        @if($icon)
            <div class="flex-shrink-0 flex items-center justify-center w-12 h-12 rounded-xl {{ $selectedColor['bg'] }}">
                {{ $icon }}
            </div>
        @endif
    </div>
</div>

