<div x-data="examEngine({{ $remainingSeconds }})" x-init="init()" class="min-h-screen flex flex-col bg-slate-100/90 font-sans selection:bg-indigo-500 selection:text-white">
  @if(!$examStarted)
    {{-- ===== CONFIRMATION SCREEN BEFORE STARTING ===== --}}
    <div class="flex-1 flex items-center justify-center p-4">
      <div class="bg-white rounded-3xl shadow-xl max-w-lg w-full p-6 sm:p-8 border border-slate-200/80">
        {{-- Emblem & Title --}}
        <div class="text-center mb-6">
          <div class="w-16 h-16 bg-gradient-to-tr from-indigo-600 to-violet-600 text-white rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-indigo-200">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
            </svg>
          </div>
          <span class="inline-flex items-center rounded-md bg-indigo-50 px-2.5 py-0.5 text-xs font-bold text-indigo-700 mb-2">
            Konfirmasi Pengerjaan CBT
          </span>
          <h1 class="text-xl sm:text-2xl font-black text-slate-900 leading-snug">{{ $examination->title }}</h1>
          <p class="text-xs sm:text-sm text-slate-500 mt-1">{{ $examination->subject?->name }} · {{ $examination->classroom?->name ?? 'Semua Kelas' }}</p>
        </div>

        {{-- Metrics Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 mb-6">
          <div class="bg-slate-50 rounded-2xl p-3 text-center border border-slate-100">
            <p class="text-[10px] font-bold text-slate-400 uppercase">Waktu</p>
            <p class="text-base font-black text-slate-800 mt-0.5">{{ $examination->duration_minutes }}'</p>
          </div>
          <div class="bg-slate-50 rounded-2xl p-3 text-center border border-slate-100">
            <p class="text-[10px] font-bold text-slate-400 uppercase">Soal</p>
            <p class="text-base font-black text-slate-800 mt-0.5">{{ $questions->count() }}</p>
          </div>
          <div class="bg-slate-50 rounded-2xl p-3 text-center border border-slate-100">
            <p class="text-[10px] font-bold text-slate-400 uppercase">KKM</p>
            <p class="text-base font-black text-slate-800 mt-0.5">{{ $examination->passing_score }}</p>
          </div>
          <div class="bg-slate-50 rounded-2xl p-3 text-center border border-slate-100">
            <p class="text-[10px] font-bold text-slate-400 uppercase">Tipe</p>
            <p class="text-base font-black text-slate-800 mt-0.5">{{ strtoupper($examination->type) }}</p>
          </div>
        </div>

        {{-- Rules & Anti-Cheat Notice --}}
        <div class="bg-amber-50/70 border border-amber-200/80 rounded-2xl p-4 mb-6 text-xs text-amber-900">
          <div class="flex items-center gap-1.5 font-bold mb-2 text-amber-800">
            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
            <span>Peraturan Ujian Digital:</span>
          </div>
          <ul class="space-y-1.5 text-amber-800/90 leading-relaxed">
            <li class="flex items-start gap-1.5">
              <span class="text-amber-600 font-bold">•</span>
              <span>Jawaban akan <strong>tersimpan secara otomatis</strong> setiap kali Anda memilih opsi.</span>
            </li>
            <li class="flex items-start gap-1.5">
              <span class="text-amber-600 font-bold">•</span>
              <span><strong>Dilarang beralih tab atau meminimize browser</strong>. Sistem mendeteksi dan mencatat pelanggaran ke tutor.</span>
            </li>
            <li class="flex items-start gap-1.5">
              <span class="text-amber-600 font-bold">•</span>
              <span>Jika waktu habis, sistem akan melakukan submit otomatis untuk jawaban yang tersimpan.</span>
            </li>
          </ul>
        </div>

        {{-- CTA Button --}}
        <button wire:click="startExam"
          class="w-full flex items-center justify-center gap-2 rounded-2xl bg-indigo-600 py-3.5 text-sm font-bold text-white hover:bg-indigo-500 shadow-lg shadow-indigo-200 transition">
          <span>Saya Mengerti, Mulai Ujian</span>
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
        </button>

        <a href="{{ route('student.exams') }}" class="block text-center mt-3 text-xs font-semibold text-slate-400 hover:text-slate-600 transition">
          ← Batalkan dan Kembali
        </a>
      </div>
    </div>
  @else
    {{-- ===== EXAM ACTIVE MODE ===== --}}

    {{-- Top Bar --}}
    <header class="sticky top-0 z-50 bg-slate-900 text-white px-4 sm:px-6 py-3 shadow-md border-b border-slate-800">
      <div class="max-w-4xl mx-auto flex items-center justify-between gap-3">
        {{-- Left Title & Number --}}
        <div class="min-w-0">
          <p class="text-[11px] font-semibold text-slate-400 truncate">{{ $examination->title }}</p>
          <p class="text-sm font-black text-white">Soal {{ $currentIndex + 1 }} <span class="text-xs font-normal text-slate-400">/ {{ $questions->count() }}</span></p>
        </div>

        {{-- Center / Right Timer & Progress --}}
        <div class="flex items-center gap-3">
          {{-- Countdown Timer Badge --}}
          <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-800 border border-slate-700 font-mono text-xs font-bold"
            :class="timerColor">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span x-text="timerDisplay">00:00</span>
          </div>

          {{-- Answered Pill --}}
          <span class="hidden sm:inline-flex items-center rounded-xl bg-indigo-500/20 px-3 py-1.5 text-xs font-bold text-indigo-300 border border-indigo-500/30">
            {{ $answeredCount }}/{{ $questions->count() }} Dijawab
          </span>

          {{-- Finish Button --}}
          <button wire:click="confirmFinish"
            class="inline-flex items-center gap-1 rounded-xl bg-rose-600 hover:bg-rose-500 px-3.5 py-1.5 text-xs font-bold text-white shadow-xs transition">
            <span>Selesai</span>
          </button>
        </div>
      </div>
    </header>

    {{-- Question Number Ribbon / Drawer --}}
    <div class="bg-white border-b border-slate-200/80 px-4 py-2.5 shadow-xs overflow-x-auto">
      <div class="max-w-4xl mx-auto flex items-center gap-1.5">
        @foreach($questions as $i => $q)
          @php
            $isAnswered = isset($answers[$q->id]) && $answers[$q->id] !== '';
            $isCurrent = $i === $currentIndex;
          @endphp
          <button wire:click="goTo({{ $i }})"
            class="flex-shrink-0 w-8 h-8 rounded-xl text-xs font-bold transition-all
              {{ $isCurrent ? 'bg-indigo-600 text-white shadow-xs scale-105 ring-2 ring-indigo-600/30' : ($isAnswered ? 'bg-indigo-100 text-indigo-800 border border-indigo-200 font-extrabold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200') }}">
            {{ $i + 1 }}
          </button>
        @endforeach
      </div>
    </div>

    {{-- Question Content Area --}}
    <main class="flex-1 p-4 sm:p-6 pb-24">
      <div class="max-w-4xl mx-auto space-y-5">
        @if($currentQuestion)
          {{-- Question Card --}}
          <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-100">
              <span class="inline-flex items-center rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-bold text-indigo-700">
                Nomor Soal {{ $currentIndex + 1 }}
              </span>
              <span class="text-xs text-slate-400 font-semibold">{{ $currentQuestion->points ?? 1 }} Poin</span>
            </div>

            <div class="text-slate-800 text-base sm:text-lg leading-relaxed font-medium">
              {!! nl2br(e($currentQuestion->question_text)) !!}
            </div>
          </div>

          {{-- Answers Selection --}}
          @if($currentQuestion->question_type === 'multiple_choice' && $currentQuestion->options)
            <div class="space-y-3">
              @foreach($currentQuestion->options as $i => $option)
                @if($option)
                  @php
                    $optLetter = chr(65 + $i);
                    $isSelected = ($answers[$currentQuestion->id] ?? '') === $optLetter;
                  @endphp
                  <button wire:click="saveAnswer({{ $currentQuestion->id }}, '{{ $optLetter }}')"
                    class="w-full text-left rounded-2xl p-4 sm:p-5 border-2 transition-all flex items-center gap-4
                      {{ $isSelected ? 'border-indigo-600 bg-indigo-50/70 shadow-xs ring-1 ring-indigo-600' : 'border-slate-200 bg-white hover:border-indigo-300 hover:bg-slate-50/50' }}">
                    {{-- Option Letter Badge --}}
                    <span class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-black flex-shrink-0 transition-colors
                      {{ $isSelected ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700' }}">
                      {{ $optLetter }}
                    </span>
                    {{-- Option Text --}}
                    <span class="text-sm sm:text-base font-semibold leading-relaxed {{ $isSelected ? 'text-indigo-950' : 'text-slate-800' }}">
                      {{ $option }}
                    </span>
                  </button>
                @endif
              @endforeach
            </div>
          @else
            {{-- Essay / Short Answer Input --}}
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-2">
              <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Jawaban Anda</label>
              <textarea wire:change="saveAnswer({{ $currentQuestion->id }}, $event.target.value)"
                class="w-full rounded-2xl border-slate-200 focus:border-indigo-600 focus:ring-indigo-600 text-sm leading-relaxed p-4" rows="5"
                placeholder="Tuliskan jawaban lengkap Anda di sini...">{{ $answers[$currentQuestion->id] ?? '' }}</textarea>
              <p class="text-[11px] text-slate-400">Jawaban tersimpan otomatis saat Anda berpindah soal.</p>
            </div>
          @endif
        @endif
      </div>
    </main>

    {{-- Bottom Sticky Navigation Bar --}}
    <footer class="sticky bottom-0 bg-white/95 backdrop-blur-md border-t border-slate-200/80 p-3 sm:p-4 shadow-lg">
      <div class="max-w-4xl mx-auto flex items-center justify-between gap-3">
        <button wire:click="prev" @if($currentIndex === 0) disabled @endif
          class="inline-flex items-center gap-1.5 rounded-xl bg-slate-100 px-4 sm:px-6 py-2.5 text-xs sm:text-sm font-bold text-slate-700 hover:bg-slate-200 disabled:opacity-40 disabled:cursor-not-allowed transition">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" /></svg>
          <span>Sebelumnya</span>
        </button>

        @if($currentIndex < $questions->count() - 1)
          <button wire:click="next"
            class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-5 sm:px-7 py-2.5 text-xs sm:text-sm font-bold text-white hover:bg-indigo-500 shadow-md shadow-indigo-200 transition">
            <span>Selanjutnya</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" /></svg>
          </button>
        @else
          <button wire:click="confirmFinish"
            class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-5 sm:px-7 py-2.5 text-xs sm:text-sm font-bold text-white hover:bg-emerald-500 shadow-md shadow-emerald-200 transition">
            <span>Selesai & Kumpulkan</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
          </button>
        @endif
      </div>
    </footer>

    {{-- Anti-Cheat Warning Modal --}}
    <template x-if="showViolationWarning">
      <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-rose-950/80 backdrop-blur-sm"></div>
        <div class="relative bg-white rounded-3xl shadow-2xl max-w-sm w-full p-6 text-center border border-rose-100">
          <div class="w-16 h-16 bg-rose-100 text-rose-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-3xl">
            🚨
          </div>
          <h3 class="text-lg font-black text-rose-700 mb-1">Peringatan Kecurangan!</h3>
          <p class="text-xs text-slate-600 mb-2">Anda terdeteksi meninggalkan layar ujian (beralih tab / minimize).</p>
          <div class="bg-rose-50 rounded-xl p-3 mb-4">
            <p class="text-xs font-bold text-rose-700">Pelanggaran Terdeteksi: <span x-text="violationCount" class="text-base font-black"></span> Kali</p>
            <p class="text-[10px] text-rose-500 mt-0.5">Catatan pelanggaran diteruskan ke pengawas / tutor Anda.</p>
          </div>
          <button @click="showViolationWarning = false"
            class="w-full rounded-xl bg-rose-600 py-3 text-xs font-bold text-white hover:bg-rose-500 shadow-md shadow-rose-200 transition">
            Saya Mengerti, Lanjutkan Ujian
          </button>
        </div>
      </div>
    </template>

    {{-- Finish Confirmation Modal --}}
    @if($showConfirm)
      <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm" wire:click="$set('showConfirm', false)"></div>
        <div class="relative bg-white rounded-3xl shadow-2xl max-w-md w-full p-6 text-center border border-slate-100">
          <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-3xl">
            ⚠️
          </div>
          <h3 class="text-lg font-black text-slate-900 mb-1">Kumpulkan Jawaban Ujian?</h3>
          <p class="text-xs text-slate-500 mb-3">Anda telah menjawab <strong>{{ $answeredCount }}</strong> dari <strong>{{ $questions->count() }}</strong> butir soal.</p>

          @if($answeredCount < $questions->count())
            <div class="bg-rose-50 rounded-2xl p-3 mb-5 text-xs text-rose-700 font-semibold border border-rose-100">
              Perhatian: Masih ada {{ $questions->count() - $answeredCount }} butir soal yang belum Anda jawab!
            </div>
          @else
            <div class="bg-emerald-50 rounded-2xl p-3 mb-5 text-xs text-emerald-700 font-semibold border border-emerald-100">
              Hebat! Semua butir soal telah berhasil Anda jawab.
            </div>
          @endif

          <div class="flex gap-3">
            <button wire:click="$set('showConfirm', false)"
              class="flex-1 rounded-xl bg-slate-100 py-3 text-xs font-bold text-slate-700 hover:bg-slate-200 transition">
              Kembali Periksa
            </button>
            <button wire:click="finishExam"
              class="flex-1 rounded-xl bg-emerald-600 py-3 text-xs font-bold text-white hover:bg-emerald-500 shadow-md shadow-emerald-200 transition">
              Ya, Kumpulkan
            </button>
          </div>
        </div>
      </div>
    @endif
  @endif
</div>

<script>
  function examEngine(remainingSeconds) {
    return {
      seconds: remainingSeconds,
      timerDisplay: '',
      timerColor: '',
      violationCount: 0,
      showViolationWarning: false,
      timerInterval: null,

      init() {
        if (this.seconds > 0) {
          this.updateDisplay();
          this.timerInterval = setInterval(() => {
            this.seconds--;
            this.updateDisplay();
            if (this.seconds <= 0) {
              clearInterval(this.timerInterval);
              this.$wire.autoFinish();
            }
          }, 1000);
        }

        // Anti-cheat: tab switch detection
        document.addEventListener('visibilitychange', () => {
          if (document.hidden && this.seconds > 0) {
            this.violationCount++;
            this.showViolationWarning = true;
            this.$wire.logViolation();
          }
        });

        // Anti-cheat: fullscreen
        try {
          const el = document.documentElement;
          if (el.requestFullscreen) el.requestFullscreen();
          else if (el.webkitRequestFullscreen) el.webkitRequestFullscreen();
        } catch (e) { }

        document.addEventListener('fullscreenchange', () => {
          if (!document.fullscreenElement && this.seconds > 0) {
            this.violationCount++;
            this.showViolationWarning = true;
            this.$wire.logViolation();
            try { document.documentElement.requestFullscreen(); } catch (e) { }
          }
        });
      },

      updateDisplay() {
        const m = Math.floor(this.seconds / 60);
        const s = this.seconds % 60;
        this.timerDisplay = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');

        if (this.seconds <= 60) {
          this.timerColor = 'text-rose-400 bg-rose-950/80 border-rose-800 animate-pulse';
        } else if (this.seconds <= 300) {
          this.timerColor = 'text-amber-300 bg-amber-950/50 border-amber-800';
        } else {
          this.timerColor = 'text-slate-200 bg-slate-800 border-slate-700';
        }
      }
    };
  }
</script>