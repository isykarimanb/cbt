<div wire:poll.5s class="space-y-6">
  {{-- Back + Title --}}
  <div class="flex items-center gap-3">
    <a href="{{ route('teacher.exams.index') }}"
      class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition-colors">
      <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
      </svg>
    </a>
    <div class="flex-1">
      <div class="flex items-center gap-2">
        <h1 class="text-xl font-bold text-slate-900">Pantau Ujian</h1>
        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 text-emerald-700 px-2.5 py-0.5 text-xs font-bold">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Live
        </span>
      </div>
      <p class="text-sm text-slate-500">{{ $examination->title }} · {{ $examination->subject?->name }}</p>
    </div>
  </div>

  {{-- Stats Ticker --}}
  <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 text-center">
      <p class="text-3xl font-black text-slate-900">{{ $stats->total }}</p>
      <p class="text-xs text-slate-500 mt-1 font-medium">Total Siswa</p>
    </div>
    <div class="bg-amber-50 rounded-2xl border border-amber-100 shadow-sm p-4 text-center">
      <p class="text-3xl font-black text-amber-600">{{ $stats->not_started }}</p>
      <p class="text-xs text-amber-600 mt-1 font-medium">Belum Mulai</p>
    </div>
    <div class="bg-blue-50 rounded-2xl border border-blue-100 shadow-sm p-4 text-center">
      <p class="text-3xl font-black text-blue-600">{{ $stats->in_progress }}</p>
      <p class="text-xs text-blue-600 mt-1 font-medium">Mengerjakan</p>
    </div>
    <div class="bg-emerald-50 rounded-2xl border border-emerald-100 shadow-sm p-4 text-center">
      <p class="text-3xl font-black text-emerald-600">{{ $stats->completed }}</p>
      <p class="text-xs text-emerald-600 mt-1 font-medium">Selesai</p>
    </div>
    <div class="bg-indigo-50 rounded-2xl border border-indigo-100 shadow-sm p-4 text-center">
      <p class="text-3xl font-black text-indigo-600">{{ number_format($stats->avg_score, 1) }}</p>
      <p class="text-xs text-indigo-600 mt-1 font-medium">Rata-rata ({{ $stats->passed }} lulus)</p>
    </div>
  </div>

  {{-- Completion Progress Bar --}}
  @php $pct = $stats->total > 0 ? ($stats->completed / $stats->total) * 100 : 0; @endphp
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
    <div class="flex items-center justify-between mb-2">
      <p class="text-sm font-bold text-slate-700">Progress Penyelesaian</p>
      <span class="text-sm font-bold text-indigo-600">{{ $stats->completed }}/{{ $stats->total }} siswa</span>
    </div>
    <div class="w-full bg-slate-100 rounded-full h-4 overflow-hidden">
      <div class="h-4 rounded-full bg-gradient-to-r from-indigo-500 to-violet-500 transition-all duration-700"
        style="width: {{ $pct }}%"></div>
    </div>
    <p class="text-xs text-slate-400 mt-1.5 text-right">{{ number_format($pct, 0) }}% selesai</p>
  </div>

  {{-- Student Monitor Table --}}
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100">
      <p class="text-sm font-bold text-slate-700">Status Per Peserta</p>
    </div>
    <div class="divide-y divide-slate-100">
      @foreach($monitorData as $m)
        <div class="flex items-center gap-4 px-5 py-3.5
          {{ $m->status === 'mengerjakan' ? 'bg-blue-50/50' : ($m->status === 'perlu_dinilai' ? 'bg-orange-50/50' : '') }}">
          {{-- Avatar --}}
          <div class="w-9 h-9 rounded-xl bg-indigo-100 flex items-center justify-center flex-shrink-0 text-indigo-700 font-bold text-xs">
            {{ strtoupper(substr($m->student->user->name, 0, 2)) }}
          </div>

          {{-- Name --}}
          <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-slate-900 truncate">{{ $m->student->user->name }}</p>
            <p class="text-xs text-slate-500">{{ $m->student->nis ?? '' }}</p>
          </div>

          {{-- Status badge --}}
          <div class="flex-shrink-0">
            @if($m->status === 'selesai')
              <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold bg-emerald-100 text-emerald-700">
                ✓ Selesai
              </span>
            @elseif($m->status === 'perlu_dinilai')
              <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold bg-orange-100 text-orange-700">
                ✏ Dinilai
              </span>
            @elseif($m->status === 'mengerjakan')
              <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold bg-blue-100 text-blue-700 animate-pulse">
                ⏳ Aktif
              </span>
            @else
              <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold bg-slate-100 text-slate-500">
                — Belum
              </span>
            @endif
          </div>

          {{-- Progress mini-bar --}}
          <div class="flex-shrink-0 w-24 hidden sm:block">
            <div class="flex items-center gap-1.5">
              <div class="flex-1 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                <div class="h-1.5 rounded-full {{ $m->progress === 100 ? 'bg-emerald-500' : 'bg-indigo-400' }}" style="width: {{ $m->progress }}%"></div>
              </div>
              <span class="text-[10px] text-slate-500 flex-shrink-0">{{ $m->answered }}/{{ $m->total }}</span>
            </div>
          </div>

          {{-- Score --}}
          <div class="flex-shrink-0 w-10 text-right hidden sm:block">
            @if($m->status === 'selesai')
              <span class="text-sm font-bold {{ $m->is_passed ? 'text-emerald-600' : 'text-rose-500' }}">{{ $m->score }}</span>
            @else
              <span class="text-xs text-slate-300">—</span>
            @endif
          </div>

          {{-- Violations --}}
          @if($m->violations > 0)
            <span class="flex-shrink-0 inline-flex items-center rounded-md px-1.5 py-0.5 text-[10px] font-bold bg-rose-100 text-rose-700">
              ⚠ {{ $m->violations }}x
            </span>
          @endif

          {{-- Grade action --}}
          @if($m->status === 'perlu_dinilai' && $m->attempt)
            <a href="{{ route('teacher.exams.grade', [$examination, $m->attempt]) }}"
              class="flex-shrink-0 inline-flex items-center gap-1 rounded-lg bg-orange-600 px-2.5 py-1.5 text-xs font-bold text-white hover:bg-orange-500 transition-colors">
              Nilai
            </a>
          @endif
        </div>
      @endforeach
    </div>
  </div>

  <p class="text-xs text-slate-400 text-center">↻ Diperbarui otomatis setiap 5 detik</p>
</div>