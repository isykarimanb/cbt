<div class="space-y-6">
  {{-- ===== HEADER & METRICS ===== --}}
  <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <a href="{{ route('teacher.assignments.index') }}"
          class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-indigo-600 transition mb-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
          <span>Kembali ke Daftar Penugasan</span>
        </a>
        <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Pengumpulan & Penilaian Tugas</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
          {{ $assignment->title }} · {{ $assignment->subject?->name }} · Kelas {{ $assignment->classroom?->name }}
        </p>
      </div>

      <div class="flex items-center gap-3 self-start sm:self-auto">
        <a href="{{ route('teacher.assignments.discussion', $assignment->id) }}"
          class="inline-flex items-center gap-1.5 rounded-2xl bg-indigo-50 border border-indigo-100 px-4 py-2.5 text-xs font-bold text-indigo-700 hover:bg-indigo-100 transition shadow-xs">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
          <span>Forum Diskusi</span>
        </a>
      </div>
    </div>

    {{-- Stats Row --}}
    @php
      $totalStudents = $students->count();
      $totalSubmitted = $submissions->count();
      $totalGraded = $submissions->where('status', 'graded')->count();
      $needGrade = $totalSubmitted - $totalGraded;
    @endphp
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-6 pt-6 border-t border-slate-100">
      <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 text-center">
        <p class="text-[10px] font-bold text-slate-400 uppercase">Total Siswa</p>
        <p class="text-xl font-black text-slate-900 mt-0.5">{{ $totalStudents }}</p>
      </div>
      <div class="p-3 rounded-2xl bg-indigo-50 border border-indigo-100 text-center">
        <p class="text-[10px] font-bold text-indigo-700 uppercase">Terkumpul</p>
        <p class="text-xl font-black text-indigo-900 mt-0.5">{{ $totalSubmitted }}</p>
      </div>
      <div class="p-3 rounded-2xl bg-amber-50 border border-amber-100 text-center">
        <p class="text-[10px] font-bold text-amber-700 uppercase">Perlu Dinilai</p>
        <p class="text-xl font-black text-amber-900 mt-0.5">{{ $needGrade }}</p>
      </div>
      <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-100 text-center">
        <p class="text-[10px] font-bold text-emerald-700 uppercase">Sudah Dinilai</p>
        <p class="text-xl font-black text-emerald-900 mt-0.5">{{ $totalGraded }}</p>
      </div>
    </div>
  </div>

  {{-- ===== SUBMISSIONS LIST TABLE ===== --}}
  <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100">
      <h2 class="text-sm font-bold text-slate-800">Daftar Pengumpulan Tugas Siswa</h2>
    </div>

    <div class="divide-y divide-slate-100">
      @foreach($students as $i => $student)
        @php $sub = $submissions->get($student->id); @endphp
        <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition-colors {{ !$sub ? 'opacity-70' : '' }}">
          {{-- Student Info --}}
          <div class="flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-xs font-black shadow-xs flex-shrink-0
              {{ $sub ? ($sub->status === 'graded' ? 'bg-emerald-100 text-emerald-700' : 'bg-indigo-100 text-indigo-700') : 'bg-slate-100 text-slate-400' }}">
              {{ strtoupper(substr($student->user?->name ?? '?', 0, 2)) }}
            </div>

            <div>
              <div class="flex items-center gap-2">
                <p class="text-sm font-bold text-slate-900 leading-tight">{{ $student->user?->name ?? '-' }}</p>
                @if(!$sub)
                  <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-500">
                    Belum Mengumpulkan
                  </span>
                @elseif($sub->status === 'graded')
                  <span class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                    ✓ Sudah Dinilai
                  </span>
                @else
                  <span class="inline-flex items-center rounded-md bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-amber-700 ring-1 ring-inset ring-amber-600/20">
                    Menunggu Koreksi
                  </span>
                @endif
              </div>
              <p class="text-xs text-slate-400 mt-1 flex items-center gap-2">
                <span class="font-mono">{{ $student->nis }}</span>
                @if($sub)
                  <span>·</span>
                  <span>Dikirim: {{ $sub->submitted_at?->translatedFormat('d M Y, H:i') }}</span>
                @endif
              </p>
            </div>
          </div>

          {{-- File & Actions --}}
          <div class="flex items-center gap-3 sm:self-center">
            @if($sub?->file_path)
              <a href="{{ asset('storage/' . $sub->file_path) }}" target="_blank" download
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 transition">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                <span>Unduh File</span>
              </a>
            @endif

            @if($sub)
              <div class="text-right mr-2">
                @if($sub->status === 'graded')
                  <p class="text-base font-black text-emerald-600">{{ $sub->score }} <span class="text-xs text-slate-400 font-normal">/ {{ $assignment->max_score }}</span></p>
                @else
                  <span class="text-xs text-slate-400 font-medium">—</span>
                @endif
              </div>

              <button wire:click="startGrade({{ $sub->id }})"
                class="inline-flex items-center gap-1 rounded-xl px-3.5 py-1.5 text-xs font-bold transition
                  {{ $sub->status === 'graded' ? 'bg-slate-100 hover:bg-slate-200 text-slate-700' : 'bg-indigo-600 hover:bg-indigo-500 text-white shadow-xs' }}">
                <span>{{ $sub->status === 'graded' ? 'Edit Nilai' : 'Beri Nilai' }}</span>
              </button>
            @endif
          </div>
        </div>
      @endforeach
    </div>
  </div>

  {{-- ===== GRADING MODAL ===== --}}
  @if($gradingId)
    @php $gradingSub = $submissions->first(fn($s) => $s->id === $gradingId); @endphp
    <div class="fixed inset-0 z-[100] overflow-y-auto">
      <div class="flex min-h-full items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm" wire:click="$set('gradingId', null)"></div>

        <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl p-6 border border-slate-100">
          <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <div>
              <h3 class="text-base font-black text-slate-900">Form Penilaian Tugas</h3>
              <p class="text-xs text-slate-500 mt-0.5">{{ $gradingSub?->student?->user?->name }}</p>
            </div>
            <button wire:click="$set('gradingId', null)" class="w-8 h-8 rounded-xl bg-slate-100 text-slate-400 hover:text-slate-600 flex items-center justify-center transition">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
          </div>

          @if($gradingSub?->notes)
            <div class="p-3 rounded-2xl bg-indigo-50/60 border border-indigo-100 text-xs text-indigo-900 mb-4">
              <p class="font-bold mb-0.5">Catatan Pengiriman dari Siswa:</p>
              <p class="leading-relaxed">{{ $gradingSub->notes }}</p>
            </div>
          @endif

          <form wire:submit="saveGrade" class="space-y-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Nilai Tugas (0 - {{ $assignment->max_score }})
              </label>
              <input type="number" wire:model="score" min="0" max="{{ $assignment->max_score }}"
                class="block w-full rounded-2xl border-slate-200 focus:border-indigo-600 focus:ring-indigo-600 text-base font-black p-3 text-slate-900">
              @error('score')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Umpan Balik / Catatan Tutor (Opsional)
              </label>
              <textarea wire:model="feedback" rows="3"
                class="block w-full rounded-2xl border-slate-200 focus:border-indigo-600 focus:ring-indigo-600 text-xs sm:text-sm p-3"
                placeholder="Tuliskan apresiasi atau saran perbaikan untuk siswa..."></textarea>
              @error('feedback')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-3 pt-2">
              <button type="button" wire:click="$set('gradingId', null)"
                class="flex-1 rounded-2xl bg-slate-100 py-3 text-xs font-bold text-slate-700 hover:bg-slate-200 transition">
                Batal
              </button>
              <button type="submit"
                class="flex-1 rounded-2xl bg-indigo-600 py-3 text-xs font-bold text-white hover:bg-indigo-500 shadow-md shadow-indigo-200 transition">
                Simpan Nilai
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif
</div>
