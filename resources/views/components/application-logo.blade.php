@props(['showText' => false, 'iconClass' => 'w-10 h-10', 'textClass' => 'text-lg font-black tracking-tight text-slate-900', 'showMotto' => false])

<div {{ $attributes->merge(['class' => 'flex items-center gap-3']) }}>
    <img src="{{ asset('images/logo-pkbm.jpg') }}" alt="Logo PKBM Bina Insan Kamil" class="object-contain rounded-xl {{ $iconClass }} bg-white shadow-xs p-0.5 border border-slate-200/80">
    @if($showText)
        <div class="flex flex-col">
            <span class="{{ $textClass }} leading-none">
                PKBM <span class="text-indigo-600">Bina Insan Kamil</span>
            </span>
            <span class="text-[10px] text-red-600 font-extrabold uppercase tracking-wider mt-0.5 leading-none">Cerdas · Berakhlak · Berbudaya</span>
        </div>
    @endif
</div>
