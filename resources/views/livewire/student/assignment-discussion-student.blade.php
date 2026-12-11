<div class="space-y-6 max-w-4xl mx-auto">
  {{-- ===== BACK NAVIGATION & BREADCRUMB ===== --}}
  <div class="flex items-center justify-between">
    <a href="{{ route('student.assignments') }}"
      class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-indigo-600 bg-white border border-slate-200/80 px-4 py-2 rounded-2xl shadow-xs transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
      <span>Kembali ke Daftar Tugas</span>
    </a>

    <span class="inline-flex items-center rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-bold text-indigo-700">
      {{ $assignment->subject?->name ?? 'Mata Pelajaran' }}
    </span>
  </div>

  {{-- ===== ASSIGNMENT CONTEXT SUMMARY ===== --}}
  <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-xs">
    <div class="flex items-start gap-4">
      <div class="w-12 h-12 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center text-xl flex-shrink-0">
        💬
      </div>
      <div class="flex-1 min-w-0">
        <span class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider">Forum Tanya Jawab Tugas</span>
        <h1 class="text-lg sm:text-xl font-black text-slate-900 leading-snug mt-0.5">
          {{ $assignment->title }}
        </h1>
        <p class="text-xs text-slate-500 mt-1 flex items-center gap-3 flex-wrap">
          <span>Tenggat: <strong class="text-slate-700">{{ $assignment->due_date->translatedFormat('d M Y, H:i') }}</strong></span>
          <span>·</span>
          <span>Nilai Maksimum: <strong class="text-slate-700">{{ $assignment->max_score ?? 100 }} Poin</strong></span>
        </p>
      </div>
    </div>

    @if($assignment->instructions)
      <div class="mt-4 p-4 rounded-2xl bg-indigo-50/50 border border-indigo-100/70 text-xs text-indigo-900 leading-relaxed">
        <p class="font-bold mb-1 flex items-center gap-1.5 text-indigo-800">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
          Instruksi Khusus dari Tutor:
        </p>
        <p>{{ $assignment->instructions }}</p>
      </div>
    @endif
  </div>

  {{-- ===== SEND MESSAGE FORM ===== --}}
  <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
    @if($replyingTo)
      @php $replyMsg = $discussions->firstWhere('id', $replyingTo); @endphp
      <div class="flex items-center justify-between mb-3 bg-indigo-50 border border-indigo-100 rounded-2xl px-4 py-2.5 text-xs text-indigo-800">
        <div class="flex items-center gap-2">
          <span class="font-bold">Membalas:</span>
          <span>{{ $replyMsg?->user?->name }}</span>
        </div>
        <button wire:click="cancelReply" class="text-indigo-400 hover:text-indigo-700 font-bold text-sm">
          &times; Batal
        </button>
      </div>
    @endif

    <form wire:submit="send" class="flex flex-col sm:flex-row gap-3">
      <input wire:model="message" type="text" placeholder="Tuliskan pertanyaan atau tanggapan terkait tugas ini..."
        class="flex-1 rounded-2xl border-slate-200 focus:border-indigo-600 focus:ring-indigo-600 text-xs sm:text-sm px-4 py-3 bg-slate-50/50">
      <button type="submit"
        class="inline-flex items-center justify-center gap-2 rounded-2xl bg-indigo-600 px-6 py-3 text-xs sm:text-sm font-bold text-white hover:bg-indigo-500 shadow-md shadow-indigo-200 transition">
        <span>Kirim Pesan</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
      </button>
    </form>
    @error('message')<p class="text-xs text-rose-500 font-semibold mt-1.5">{{ $message }}</p>@enderror
  </div>

  {{-- ===== DISCUSSION THREAD MESSAGES ===== --}}
  <div class="space-y-4">
    <div class="flex items-center justify-between px-2">
      <h2 class="text-sm font-bold text-slate-700">Percakapan Forum ({{ $discussions->count() }})</h2>
      <span class="text-xs text-slate-400">Terbuka untuk seluruh siswa sekelas</span>
    </div>

    @forelse($discussions as $d)
      @php
        $isTeacher = $d->user?->hasRole('tutor') || $d->user?->hasRole('admin');
      @endphp
      <div class="bg-white rounded-3xl p-5 border shadow-xs transition-all {{ $isTeacher ? 'border-indigo-200 bg-indigo-50/20' : 'border-slate-200/80' }}">
        {{-- Comment Header --}}
        <div class="flex items-start justify-between gap-3">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-xs font-black shadow-xs
              {{ $isTeacher ? 'bg-gradient-to-tr from-indigo-600 to-violet-600 text-white' : 'bg-slate-100 text-slate-700' }}">
              {{ strtoupper(substr($d->user?->name ?? '?', 0, 2)) }}
            </div>
            <div>
              <div class="flex items-center gap-1.5">
                <span class="font-bold text-slate-900 text-xs sm:text-sm">{{ $d->user?->name }}</span>
                @if($isTeacher)
                  <span class="inline-flex items-center rounded-md bg-indigo-100 px-1.5 py-0.5 text-[10px] font-bold text-indigo-700">
                    Tutor Pengampu
                  </span>
                @endif
              </div>
              <p class="text-[10px] text-slate-400 mt-0.5">{{ $d->created_at->diffForHumans() }}</p>
            </div>
          </div>

          <button wire:click="reply({{ $d->id }})"
            class="text-xs font-bold text-indigo-600 hover:text-indigo-700 bg-indigo-50 px-3 py-1 rounded-xl transition">
            Balas
          </button>
        </div>

        {{-- Comment Body --}}
        <p class="mt-3 text-xs sm:text-sm text-slate-700 leading-relaxed pl-13">
          {{ $d->message }}
        </p>

        {{-- Nested Replies --}}
        @if($d->replies->count())
          <div class="mt-4 pt-3 border-t border-slate-100 ml-6 sm:ml-10 space-y-3 pl-4 border-l-2 border-indigo-200">
            @foreach($d->replies as $r)
              @php $rIsTeacher = $r->user?->hasRole('tutor') || $r->user?->hasRole('admin'); @endphp
              <div class="bg-slate-50/70 p-3.5 rounded-2xl border border-slate-200/60">
                <div class="flex items-center justify-between gap-2 mb-1">
                  <div class="flex items-center gap-2">
                    <span class="font-bold text-xs text-slate-800">{{ $r->user?->name }}</span>
                    @if($rIsTeacher)
                      <span class="inline-flex items-center rounded-md bg-indigo-100 px-1.5 py-0.2 text-[9px] font-bold text-indigo-700">Tutor</span>
                    @endif
                  </div>
                  <span class="text-[10px] text-slate-400">{{ $r->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">{{ $r->message }}</p>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    @empty
      <div class="bg-white rounded-3xl border border-dashed border-slate-200 p-10 text-center">
        <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-2 text-2xl">
          💬
        </div>
        <p class="text-xs font-bold text-slate-700">Belum ada diskusi untuk tugas ini</p>
        <p class="text-[11px] text-slate-400 mt-0.5">Ada pertanyaan atau kendala? Ajukan pertanyaan pertama di atas!</p>
      </div>
    @endforelse
  </div>
</div>