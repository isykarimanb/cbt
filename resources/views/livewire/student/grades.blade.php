<div class="space-y-6">
  {{-- ===== ACADEMIC TRANSCRIPT HEADER HERO ===== --}}
  <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-900 via-indigo-800 to-violet-900 p-6 sm:p-8 text-white shadow-xl shadow-indigo-950/10 border border-indigo-700/30">
    <div class="absolute -right-8 -top-8 w-60 h-60 rounded-full bg-violet-500/20 blur-3xl pointer-events-none"></div>

    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
      <div>
        <div class="flex items-center gap-2 mb-2">
          <span class="inline-flex items-center rounded-md bg-white/10 px-2.5 py-1 text-xs font-bold text-indigo-200 border border-white/10">
            Transkrip Digital
          </span>
          <span class="text-xs text-indigo-300">Semester Berjalan</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">Capaian & Rekapitulasi Nilai</h1>
        <p class="text-indigo-200 text-xs sm:text-sm mt-1 max-w-lg leading-relaxed">
          Tinjau performa akademik Anda dari seluruh penilaian ujian CBT dan tugas mandiri.
        </p>
      </div>

      {{-- Overall Score Badge --}}
      <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/15 flex items-center gap-4 self-start md:self-auto flex-shrink-0">
        <div class="text-center">
          <p class="text-[10px] uppercase font-bold tracking-wider text-indigo-200">Indeks Nilai</p>
          <p class="text-4xl font-black text-white leading-none mt-1">{{ $overallAvg }}</p>
          <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-bold mt-2
            {{ $overallAvg >= 75 ? 'bg-emerald-400/20 text-emerald-300 border border-emerald-400/30' : ($overallAvg >= 60 ? 'bg-amber-400/20 text-amber-300 border border-amber-400/30' : 'bg-rose-400/20 text-rose-300 border border-rose-400/30') }}">
            {{ $overallAvg >= 85 ? 'Sangat Baik (A)' : ($overallAvg >= 75 ? 'Baik (B)' : ($overallAvg >= 60 ? 'Cukup (C)' : 'Kurang (D)')) }}
          </span>
        </div>
      </div>
    </div>

    {{-- Metrics Row --}}
    <div class="grid grid-cols-3 gap-3 mt-6 pt-6 border-t border-white/15">
      <div class="text-center">
        <p class="text-xs text-indigo-300">Rata-Rata Nilai</p>
        <p class="text-lg sm:text-xl font-black text-white mt-0.5">{{ $overallAvg }}</p>
      </div>
      <div class="text-center border-x border-white/15">
        <p class="text-xs text-indigo-300">Ujian Lulus KKM</p>
        <p class="text-lg sm:text-xl font-black text-white mt-0.5">{{ $totalPassed }} / {{ $totalExams }}</p>
      </div>
      <div class="text-center">
        <p class="text-xs text-indigo-300">Kelulusan Evaluasi</p>
        <p class="text-lg sm:text-xl font-black text-white mt-0.5">
          {{ $totalExams > 0 ? round(($totalPassed / $totalExams) * 100) : 0 }}%
        </p>
      </div>
    </div>
  </div>

  {{-- ===== OVERALL PROGRESS BAR CARD ===== --}}
  <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
    <div class="flex items-center justify-between gap-2 mb-2">
      <div class="flex items-center gap-2">
        <span class="text-base">🎯</span>
        <h2 class="text-sm font-bold text-slate-800">Taraf Ketercapaian Kompetensi (KKM 75)</h2>
      </div>
      <span class="text-xs font-bold {{ $overallAvg >= 75 ? 'text-emerald-600' : 'text-amber-600' }}">
        {{ $overallAvg >= 75 ? '✓ Melampaui KKM' : 'Perlu Peningkatan' }}
      </span>
    </div>

    <div class="w-full bg-slate-100 rounded-full h-3.5 p-0.5 overflow-hidden">
      <div class="h-full rounded-full transition-all duration-700
        {{ $overallAvg >= 75 ? 'bg-gradient-to-r from-emerald-500 to-teal-400' : ($overallAvg >= 60 ? 'bg-gradient-to-r from-amber-500 to-yellow-400' : 'bg-gradient-to-r from-rose-500 to-orange-400') }}"
        style="width: {{ min(100, $overallAvg) }}%"></div>
    </div>

    <div class="flex items-center justify-between text-[11px] text-slate-400 mt-2">
      <span>0 (Mulai)</span>
      <span class="font-bold text-indigo-600">Batas Standar KKM (75)</span>
      <span>100 (Sempurna)</span>
    </div>
  </div>

  {{-- ===== SUBJECT REPORT CARDS GRID ===== --}}
  <div>
    <div class="flex items-center justify-between mb-4">
      <div>
        <h2 class="text-base font-bold text-slate-900 leading-tight">Nilai Per Mata Pelajaran</h2>
        <p class="text-xs text-slate-400">Rincian gabungan antara ujian CBT dan tugas mandiri</p>
      </div>
      <span class="text-xs font-bold text-slate-500">{{ $gradesData->count() }} Mata Pelajaran</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
      @forelse($gradesData as $g)
        @php
          $isPassed = $g->overall >= 75;
        @endphp
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:border-indigo-300 hover:shadow-md transition-all flex flex-col overflow-hidden">
          {{-- Top Strip --}}
          <div class="h-1.5 w-full {{ $isPassed ? 'bg-emerald-500' : ($g->overall >= 60 ? 'bg-amber-400' : 'bg-rose-500') }}"></div>

          <div class="p-6 flex-1 flex flex-col">
            {{-- Subject Header --}}
            <div class="flex items-start justify-between gap-3 mb-4">
              <div class="flex-1 min-w-0">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ $g->subject->code ?? 'MAPEL' }}</span>
                <h3 class="font-bold text-slate-900 text-base leading-snug mt-0.5 truncate">
                  {{ $g->subject->name }}
                </h3>
              </div>

              {{-- Circular Overall Badge --}}
              <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-black text-sm flex-shrink-0 shadow-xs
                {{ $isPassed ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($g->overall >= 60 ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200') }}">
                {{ $g->overall }}
              </div>
            </div>

            {{-- Breakdown Columns --}}
            <div class="grid grid-cols-2 gap-2.5 my-auto pt-2">
              <div class="p-3 rounded-2xl bg-indigo-50/60 border border-indigo-100/80">
                <div class="flex items-center justify-between mb-1">
                  <span class="text-[10px] font-bold text-indigo-700 uppercase">Ujian CBT</span>
                  <span class="text-[10px] text-indigo-500 font-bold">{{ $g->passed_exams }}/{{ $g->total_exams }}</span>
                </div>
                <p class="text-xl font-black text-indigo-950">{{ $g->avg_exam }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Rata-rata Ujian</p>
              </div>

              <div class="p-3 rounded-2xl bg-amber-50/60 border border-amber-100/80">
                <div class="flex items-center justify-between mb-1">
                  <span class="text-[10px] font-bold text-amber-700 uppercase">Tugas</span>
                  <span class="text-[10px] text-amber-600 font-bold">{{ $g->total_assignments }} Dinilai</span>
                </div>
                <p class="text-xl font-black text-amber-950">{{ $g->avg_assignment }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Rata-rata Tugas</p>
              </div>
            </div>

            {{-- Status Pill --}}
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
              <span class="text-slate-400 text-[11px]">Kategori Capaian:</span>
              <span class="inline-flex items-center gap-1 font-bold text-[11px] {{ $isPassed ? 'text-emerald-600' : 'text-amber-600' }}">
                {{ $isPassed ? '✓ Tuntas KKM' : '⚠ Remedial / Pengayaan' }}
              </span>
            </div>
          </div>
        </div>
      @empty
        <div class="col-span-full">
          <div class="bg-white rounded-3xl border border-dashed border-slate-200 p-12 text-center max-w-md mx-auto">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-2xl">
              📊
            </div>
            <h3 class="font-bold text-slate-800 text-sm">Belum ada data nilai</h3>
            <p class="text-xs text-slate-500 mt-1">Nilai akan otomatis terisi setelah Anda menyelesaikan ujian atau tugas.</p>
          </div>
        </div>
      @endforelse
    </div>
  </div>
</div>