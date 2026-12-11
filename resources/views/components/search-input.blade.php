@props([
    'placeholder' => 'Cari data...',
])

<div {{ $attributes->merge(['class' => 'relative rounded-xl shadow-subtle flex-1 max-w-md']) }}>
    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
        </svg>
    </div>
    <input 
        {{ $attributes->whereStartsWith('wire:model') }}
        type="text" 
        placeholder="{{ $placeholder }}"
        class="block w-full rounded-xl border border-slate-200 bg-white py-2 pl-10 pr-4 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition-all shadow-sm"
    >
</div>

