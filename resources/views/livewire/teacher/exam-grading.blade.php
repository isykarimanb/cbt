<div class="space-y-6 max-w-5xl mx-auto">
  {{-- ===== HEADER & BREADCRUMB ===== --}}
  <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <a href="{{ route('teacher.exams.monitor', $examination) }}"
          class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-indigo-600 transition mb-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
          <span>Kembali ke Pemantauan Ujian</span>
        </a>
        <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Koreksi & Penilaian Essay</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">{{ $examination->title }} · {{ $examination->subject?->name }}</p>
      </div>

      {{-- Student Badge --}}
      <div class="flex items-center gap-3 bg-slate-50 border border-slate-200/80 rounded-2xl p-3 self-start sm:self-auto">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-600 flex items-center justify-center text-white text-xs font-black shadow-xs">
          {{ strtoupper(substr($student->user->name, 0, 2)) }}
        </div>
        <div>
          <p class="text-xs font-bold text-slate-900 leading-tight">{{ $student->user->name }}</p>
          <p class="text-[10px] text-slate-500 font-mono">NIS: {{ $student->nis }}</p>
        </div>
      </div>
    </div>
  </div>

  {{-- ===== AUTO-GRADED PG METRICS BANNER ===== --}}
  <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
          🎯
        </div>
        <div>
          <h2 class="text-sm font-bold text-slate-800">Skor Pilihan Ganda (Tersimpan Otomatis)</h2>
          <p class="text-xs text-slate-400">Total poin benar dari butir soal pilihan ganda</p>
        </div>
      </div>

      <div class="flex items-center gap-2 self-start sm:self-auto">
        <span class="text-2xl font-black text-indigo-600">{{ $pgEarned }}</span>
        <span class="text-xs text-slate-400 font-semibold">/ {{ $pgTotal }} Poin Maksimal</span>
        <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-0.5 text-[10px] font-bold text-indigo-700 ml-2">
          {{ $pgTotal > 0 ? round(($pgEarned / $pgTotal) * 100) : 0 }}%
        </span>
      </div>
    </div>
  </div>

  {{-- ===== ESSAY QUESTIONS EVALUATION LIST ===== --}}
  <form wire:submit="saveGrades" class="space-y-6">
    @foreach($essayQuestions as $i => $question)
      @php $answer = $essayAnswers->get($question->id); @endphp
      <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        {{-- Question Header --}}
        <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <span class="inline-flex items-center rounded-lg bg-indigo-100 px-2.5 py-1 text-xs font-bold text-indigo-800">
              Soal Essay #{{ $i + 1 }}
            </span>
            <span class="text-xs font-bold text-slate-500">Bobot: Maksimal {{ $question->points }} Poin</span>
          </div>

          @if($question->difficulty)
            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-bold
              {{ $question->difficulty === 'easy' ? 'bg-emerald-100 text-emerald-700' : ($question->difficulty === 'medium' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
              {{ ucfirst($question->difficulty) }}
            </span>
          @endif
        </div>

        <div class="p-6 sm:p-7 space-y-5">
          {{-- Question Body --}}
          <div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Pertanyaan Soal</p>
            <div class="text-slate-800 text-sm sm:text-base leading-relaxed p-4 rounded-2xl bg-slate-50 border border-slate-200/60 font-medium">
              {!! nl2br(e($question->question_text)) !!}
            </div>
          </div>

          @if($question->image_path)
            <div>
              <img src="{{ asset('storage/' . $question->image_path) }}" alt="Lampiran Soal" class="max-w-md rounded-2xl border border-slate-200">
            </div>
          @endif

          {{-- Student Submitted Answer --}}
          <div>
            <p class="text-xs font-bold text-indigo-600 uppercase tracking-wider mb-1.5">Jawaban Siswa</p>
            @if($answer && $answer->answer_text)
              <div class="text-slate-900 text-sm leading-relaxed p-4 rounded-2xl bg-indigo-50/40 border border-indigo-200/80">
                {!! nl2br(e($answer->answer_text)) !!}
              </div>
            @else
              <div class="text-slate-400 text-xs italic p-4 rounded-2xl bg-slate-50 border border-dashed border-slate-200 text-center">
                Siswa tidak mengisi jawaban untuk butir essay ini.
              </div>
            @endif
          </div>

          {{-- Grading Inputs --}}
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-slate-100">
            <div>
              <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Beri Nilai Poin (0 - {{ $question->points }})
              </label>
              <input type="number" wire:model="grades.{{ $question->id }}.points" min="0" max="{{ $question->points }}"
                class="block w-full rounded-2xl border-slate-200 focus:border-indigo-600 focus:ring-indigo-600 text-sm p-3 font-bold text-slate-900">
            </div>

            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Catatan / Feedback Tutor (Opsional)
              </label>
              <input type="text" wire:model="grades.{{ $question->id }}.feedback"
                class="block w-full rounded-2xl border-slate-200 focus:border-indigo-600 focus:ring-indigo-600 text-sm p-3 text-slate-800"
                placeholder="Tuliskan evaluasi atau saran perbaikan untuk siswa...">
            </div>
          </div>
        </div>
      </div>
    @endforeach

    {{-- Save Bar --}}
    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <p class="text-xs text-slate-500">
        Klik tombol simpan untuk mengakumulasi skor essay dengan pilihan ganda dan menetapkan status kelulusan KKM siswa.
      </p>
      <div class="flex items-center gap-3">
        <a href="{{ route('teacher.exams.monitor', $examination) }}"
          class="px-5 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 transition">
          Batal
        </a>
        <button type="submit"
          class="inline-flex items-center gap-2 rounded-2xl bg-indigo-600 hover:bg-indigo-500 px-6 py-2.5 text-xs font-bold text-white shadow-md shadow-indigo-200 transition">
          <span>Simpan Penilaian Essay</span>
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
        </button>
      </div>
    </div>
  </form>
</div>