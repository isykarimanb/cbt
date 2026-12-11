<div class="space-y-6">
  {{-- ===== HEADER & SEARCH BAR ===== --}}
  <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <div class="flex items-center gap-2 mb-1">
          <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-0.5 text-[10px] font-bold text-indigo-700">
            Perpustakaan Digital
          </span>
        </div>
        <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Materi Pembelajaran</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Akses modul, video, ringkasan, dan materi dari tutor pengampu</p>
      </div>

      {{-- Search Bar --}}
      <div class="relative w-full md:w-80">
        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
          </svg>
        </div>
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari materi atau topik..."
          class="block w-full rounded-2xl border-0 py-2.5 pl-10 pr-4 text-xs sm:text-sm text-slate-900 shadow-xs ring-1 ring-inset ring-slate-200 placeholder:text-slate-400 focus:ring-2 focus:ring-indigo-600 bg-slate-50/50">
        @if($search)
          <button wire:click="$set('search', '')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
          </button>
        @endif
      </div>
    </div>
  </div>

  {{-- ===== MATERIALS GRID ===== --}}
  @php
    $typeStyles = [
      'video'    => ['bg' => 'bg-rose-50 text-rose-700 ring-rose-600/20', 'icon_bg' => 'bg-rose-500 text-white', 'icon' => '🎬', 'label' => 'Video'],
      'audio'    => ['bg' => 'bg-purple-50 text-purple-700 ring-purple-600/20', 'icon_bg' => 'bg-purple-500 text-white', 'icon' => '🎵', 'label' => 'Audio'],
      'link'     => ['bg' => 'bg-sky-50 text-sky-700 ring-sky-600/20', 'icon_bg' => 'bg-sky-500 text-white', 'icon' => '🔗', 'label' => 'Tautan'],
      'text'     => ['bg' => 'bg-amber-50 text-amber-700 ring-amber-600/20', 'icon_bg' => 'bg-amber-500 text-white', 'icon' => '📝', 'label' => 'Artikel Teks'],
      'document' => ['bg' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20', 'icon_bg' => 'bg-indigo-500 text-white', 'icon' => '📄', 'label' => 'Dokumen PDF'],
    ];
  @endphp

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($materials as $m)
      @php $ts = $typeStyles[$m->type] ?? $typeStyles['document']; @endphp
      <div class="group bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-md hover:border-indigo-300 hover:-translate-y-1 transition-all flex flex-col overflow-hidden">
        {{-- Card Body --}}
        <div class="p-5 flex-1 flex flex-col">
          {{-- Meta Header: Subject & Type --}}
          <div class="flex items-center justify-between gap-2 mb-3">
            <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-700">
              {{ $m->subject?->name ?? 'Mata Pelajaran' }}
            </span>
            <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[10px] font-bold ring-1 ring-inset {{ $ts['bg'] }}">
              <span>{{ $ts['icon'] }}</span>
              <span>{{ $ts['label'] }}</span>
            </span>
          </div>

          {{-- Title --}}
          <h2 class="font-bold text-slate-900 text-sm sm:text-base leading-snug group-hover:text-indigo-600 transition-colors line-clamp-2">
            <a href="/student/materials/{{ $m->id }}">{{ $m->title }}</a>
          </h2>

          {{-- Description --}}
          @if($m->description)
            <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed flex-1">
              {{ $m->description }}
            </p>
          @else
            <div class="flex-1"></div>
          @endif

          {{-- Date & Creator --}}
          <div class="flex items-center justify-between pt-4 mt-4 border-t border-slate-100 text-[11px] text-slate-400">
            <span class="flex items-center gap-1">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
              {{ $m->created_at->translatedFormat('d M Y') }}
            </span>
            <span>Oleh: <strong>{{ $m->teacher?->user?->name ?? 'Tutor' }}</strong></span>
          </div>
        </div>

        {{-- Card Action Footer --}}
        <div class="px-5 py-3 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between">
          <span class="text-[11px] font-semibold text-slate-500">Akses Pembelajaran</span>
          <a href="/student/materials/{{ $m->id }}"
            class="inline-flex items-center gap-1 text-xs font-bold text-indigo-600 group-hover:text-indigo-700 group-hover:translate-x-0.5 transition-all">
            <span>Buka Materi</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
          </a>
        </div>
      </div>
    @empty
      <div class="col-span-full">
        <div class="bg-white rounded-3xl border border-dashed border-slate-200 p-12 text-center max-w-md mx-auto">
          <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-3 text-2xl">
            📚
          </div>
          <h3 class="font-bold text-slate-800 text-sm">Tidak ada materi ditemukan</h3>
          <p class="text-xs text-slate-500 mt-1">
            @if($search)
              Tidak ada hasil yang sesuai dengan kata kunci "<strong>{{ $search }}</strong>".
            @else
              Tutor pengampu belum mempublikasikan materi untuk kelas Anda.
            @endif
          </p>
          @if($search)
            <button wire:click="$set('search', '')" class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-indigo-600 hover:underline">
              Reset Pencarian
            </button>
          @endif
        </div>
      </div>
    @endforelse
  </div>

  {{-- Pagination --}}
  <div class="mt-6">{{ $materials->links() }}</div>
</div>