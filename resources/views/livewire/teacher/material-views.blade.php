<div class="space-y-6 max-w-4xl mx-auto">
  {{-- ===== HEADER & BREADCRUMB ===== --}}
  <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <a href="{{ route('teacher.materials.index') }}"
          class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-indigo-600 transition mb-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
          <span>Kembali ke Repositori Materi</span>
        </a>
        <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Analitik Pembaca Materi</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
          {{ $material->title }} · {{ $material->subject?->name }} · {{ $material->classroom?->name ?? 'Semua Kelas' }}
        </p>
      </div>

      @php
        $viewedCount = count(array_filter($viewedStudentIds));
        $totalStudents = $students->count();
        $pct = $totalStudents > 0 ? round(($viewedCount / $totalStudents) * 100) : 0;
      @endphp
      <div class="flex items-center gap-3 self-start sm:self-auto bg-slate-50 border border-slate-200/80 rounded-2xl p-3">
        <div class="text-right">
          <p class="text-[10px] uppercase font-bold text-slate-400">Rasio Dibaca</p>
          <p class="text-base font-black text-indigo-600 leading-tight">{{ $viewedCount }} / {{ $totalStudents }} Siswa</p>
        </div>
        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-black text-xs">
          {{ $pct }}%
        </div>
      </div>
    </div>

    {{-- Progress Bar --}}
    <div class="mt-5 pt-4 border-t border-slate-100">
      <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
        <div class="h-full bg-gradient-to-r from-indigo-500 to-violet-500 rounded-full transition-all duration-700"
          style="width: {{ $pct }}%"></div>
      </div>
    </div>
  </div>

  {{-- ===== STUDENTS VIEW STATUS LIST ===== --}}
  <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
      <h2 class="text-sm font-bold text-slate-800">Daftar Siswa Kelas</h2>
      <span class="text-xs text-slate-400">{{ $students->count() }} Terdaftar</span>
    </div>

    <div class="divide-y divide-slate-100">
      @forelse($students as $i => $s)
        @php $viewedAt = $viewedStudentIds[$s->id] ?? null; @endphp
        <div class="p-4 sm:p-5 flex items-center justify-between gap-4 hover:bg-slate-50/70 transition-colors {{ !$viewedAt ? 'opacity-75' : '' }}">
          <div class="flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-xs font-black shadow-xs flex-shrink-0
              {{ $viewedAt ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-400' }}">
              {{ strtoupper(substr($s->user?->name ?? '?', 0, 2)) }}
            </div>

            <div>
              <p class="text-sm font-bold text-slate-900 leading-tight">{{ $s->user?->name ?? $s->name }}</p>
              <p class="text-xs text-slate-400 mt-1 font-mono">NIS: {{ $s->nis }}</p>
            </div>
          </div>

          <div class="text-right">
            @if($viewedAt)
              <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                Sudah Membaca
              </span>
              <p class="text-[11px] text-slate-400 mt-1">
                {{ \Carbon\Carbon::parse($viewedAt)->translatedFormat('d M Y, H:i') }}
              </p>
            @else
              <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-bold text-slate-500">
                Belum Membaca
              </span>
            @endif
          </div>
        </div>
      @empty
        <div class="p-10 text-center">
          <p class="text-xs font-bold text-slate-500">Tidak ada siswa terdaftar pada kelas ini.</p>
        </div>
      @endforelse
    </div>
  </div>
</div>