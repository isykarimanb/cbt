<div class="space-y-6" x-data="{ tab: 'available' }">
  {{-- ===== PAGE HEADER & TABS ===== --}}
  <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <div class="flex items-center gap-2 mb-1">
          <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-0.5 text-[10px] font-bold text-indigo-700">
            Computer Based Test (CBT)
          </span>
        </div>
        <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Evaluasi & Ujian Daring</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Kerjakan ujian terjadwal dan tinjau riwayat pencapaian nilai Anda</p>
      </div>

      {{-- Tab Buttons --}}
      <div class="flex items-center bg-slate-100/80 p-1.5 rounded-2xl border border-slate-200/60 self-start sm:self-auto">
        <button @click="tab = 'available'"
          :class="tab === 'available' ? 'bg-white text-indigo-700 font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900'"
          class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs transition-all">
          <span>Ujian Tersedia</span>
          <span class="rounded-full bg-indigo-100 text-indigo-700 text-[10px] font-black px-1.5 py-0.2">
            {{ $upcomingExams->count() }}
          </span>
        </button>

        <button @click="tab = 'history'"
          :class="tab === 'history' ? 'bg-white text-indigo-700 font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900'"
          class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs transition-all">
          <span>Riwayat & Nilai</span>
          <span class="rounded-full bg-slate-200 text-slate-700 text-[10px] font-black px-1.5 py-0.2">
            {{ $pastAttempts->count() }}
          </span>
        </button>
      </div>
    </div>
  </div>

  {{-- ===== TAB 1: AVAILABLE EXAMS ===== --}}
  <div x-show="tab === 'available'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
      @forelse($upcomingExams as $exam)
        @php
          $isActive = $exam->start_at->isPast() && $exam->end_at->isFuture();
          $isUpcoming = $exam->start_at->isFuture();
        @endphp
        <div class="bg-white rounded-3xl border shadow-xs flex flex-col overflow-hidden transition-all {{ $isActive ? 'border-indigo-300 ring-2 ring-indigo-600/10 shadow-md' : 'border-slate-200/80 hover:border-slate-300' }}">
          {{-- Status Stripe --}}
          <div class="h-1.5 w-full {{ $isActive ? 'bg-gradient-to-r from-indigo-500 via-violet-500 to-indigo-600' : 'bg-slate-200' }}"></div>

          <div class="p-6 flex-1 flex flex-col">
            {{-- Top Badges --}}
            <div class="flex items-center justify-between gap-2 mb-3">
              <div class="flex items-center gap-1.5">
                <span class="inline-flex items-center rounded-md bg-indigo-100 px-2 py-0.5 text-[10px] font-bold text-indigo-700 uppercase">
                  {{ strtoupper($exam->type) }}
                </span>
                <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-700">
                  {{ $exam->subject?->name ?? 'Mata Pelajaran' }}
                </span>
              </div>

              @if($isActive)
                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                  Bisa Dikerjakan
                </span>
              @elseif($isUpcoming)
                <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-bold text-amber-700">
                  Belum Dimulai
                </span>
              @endif
            </div>

            {{-- Exam Title --}}
            <h2 class="font-bold text-slate-900 text-base leading-snug">
              {{ $exam->title }}
            </h2>

            @if($exam->description)
              <p class="text-xs text-slate-500 mt-1.5 line-clamp-2 leading-relaxed">
                {{ $exam->description }}
              </p>
            @endif

            {{-- Exam Metrics Pills --}}
            <div class="grid grid-cols-3 gap-2 my-4">
              <div class="p-2.5 rounded-2xl bg-slate-50 border border-slate-100 text-center">
                <p class="text-[10px] font-bold text-slate-400 uppercase">Durasi</p>
                <p class="text-sm font-black text-slate-800 mt-0.5">{{ $exam->duration_minutes }}'</p>
              </div>
              <div class="p-2.5 rounded-2xl bg-slate-50 border border-slate-100 text-center">
                <p class="text-[10px] font-bold text-slate-400 uppercase">KKM</p>
                <p class="text-sm font-black text-slate-800 mt-0.5">{{ $exam->passing_score }}</p>
              </div>
              <div class="p-2.5 rounded-2xl bg-slate-50 border border-slate-100 text-center">
                <p class="text-[10px] font-bold text-slate-400 uppercase">Soal</p>
                <p class="text-sm font-black text-slate-800 mt-0.5">{{ $exam->questions()->count() }} Butir</p>
              </div>
            </div>

            {{-- Schedule Timeline --}}
            <div class="mt-auto pt-3 border-t border-slate-100 flex flex-col gap-1 text-[11px] text-slate-500">
              <div class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                <span>Mulai: <strong class="text-slate-700">{{ $exam->start_at->translatedFormat('d M Y, H:i') }}</strong></span>
              </div>
              <div class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span>Tenggat: <strong class="text-slate-700">{{ $exam->end_at->translatedFormat('d M Y, H:i') }}</strong></span>
              </div>
            </div>
          </div>

          {{-- Action Footer --}}
          <div class="p-4 bg-slate-50/70 border-t border-slate-100">
            @if($isActive)
              <a href="{{ route('student.exam.start', $exam->id) }}"
                class="flex items-center justify-center gap-2 w-full rounded-2xl bg-indigo-600 py-3 text-xs sm:text-sm font-bold text-white hover:bg-indigo-500 shadow-md shadow-indigo-200 transition">
                <span>Mulai Mengerjakan Ujian</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
              </a>
            @else
              <button disabled
                class="flex items-center justify-center gap-2 w-full rounded-2xl bg-slate-200/80 py-3 text-xs sm:text-sm font-bold text-slate-500 cursor-not-allowed">
                <span>Belum Waktunya Dimulai</span>
              </button>
            @endif
          </div>
        </div>
      @empty
        <div class="col-span-full">
          <div class="bg-white rounded-3xl border border-dashed border-slate-200 p-12 text-center max-w-md mx-auto">
            <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-3 text-2xl">
              📝
            </div>
            <h3 class="font-bold text-slate-800 text-sm">Tidak ada ujian yang aktif</h3>
            <p class="text-xs text-slate-500 mt-1">Ujian CBT yang dijadwalkan oleh tutor kelas Anda akan muncul di sini.</p>
          </div>
        </div>
      @endforelse
    </div>
  </div>

  {{-- ===== TAB 2: PAST ATTEMPTS & RESULTS ===== --}}
  <div x-show="tab === 'history'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
      <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between">
        <div>
          <h2 class="text-base font-bold text-slate-900 leading-tight">Riwayat Ujian CBT</h2>
          <p class="text-xs text-slate-500 mt-0.5">Daftar evaluasi yang telah Anda selesaikan beserta perolehan nilainya</p>
        </div>
      </div>

      @if($pastAttempts->count())
        <div class="divide-y divide-slate-100">
          @foreach($pastAttempts as $attempt)
            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition-colors">
              {{-- Left Info --}}
              <div class="flex items-start gap-3.5">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0 font-black text-sm {{ $attempt->is_passed ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                  {{ $attempt->score }}
                </div>
                <div>
                  <div class="flex items-center gap-2 mb-1 flex-wrap">
                    <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-700">
                      {{ $attempt->examination?->subject?->name ?? 'Mapel' }}
                    </span>
                    @if($attempt->is_passed)
                      <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                        ✓ Lulus KKM ({{ $attempt->examination?->passing_score }})
                      </span>
                    @else
                      <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-bold text-rose-700 ring-1 ring-inset ring-rose-600/20">
                        ✗ Remedial (KKM {{ $attempt->examination?->passing_score }})
                      </span>
                    @endif
                  </div>

                  <h3 class="font-bold text-slate-900 text-sm sm:text-base leading-snug">
                    {{ $attempt->examination?->title }}
                  </h3>

                  <p class="text-xs text-slate-400 mt-1 flex items-center gap-3 flex-wrap">
                    <span>Selesai: {{ $attempt->finished_at?->translatedFormat('d M Y, H:i') }}</span>
                    @if($attempt->started_at && $attempt->finished_at)
                      <span>· Durasi Pengerjaan: {{ $attempt->started_at->diffInMinutes($attempt->finished_at) }} Menit</span>
                    @endif
                  </p>
                </div>
              </div>

              {{-- Score Tag --}}
              <div class="text-right sm:self-center">
                <p class="text-xs font-semibold text-slate-400">Skor Akhir</p>
                <p class="text-2xl font-black {{ $attempt->is_passed ? 'text-emerald-600' : 'text-rose-600' }}">
                  {{ $attempt->score }} <span class="text-xs text-slate-400 font-normal">/ 100</span>
                </p>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="p-12 text-center">
          <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-xl">
            📊
          </div>
          <p class="text-xs font-bold text-slate-700">Belum ada riwayat ujian</p>
          <p class="text-[11px] text-slate-400 mt-0.5">Hasil ujian Anda akan tercatat di sini setelah selesai dinilai.</p>
        </div>
      @endif
    </div>
  </div>
</div>