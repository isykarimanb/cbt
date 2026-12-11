<div class="space-y-6 max-w-4xl mx-auto">
  {{-- ===== HEADER & BREADCRUMB ===== --}}
  <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <a href="{{ route('teacher.assignments.submissions', $assignment->id) }}"
          class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-indigo-600 transition mb-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
          <span>Kembali ke Pengumpulan Tugas</span>
        </a>
        <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Forum Diskusi Tugas</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
          {{ $assignment->title }} · {{ $assignment->subject?->name }} · Kelas {{ $assignment->classroom?->name }}
        </p>
      </div>

      <div class="flex items-center gap-2 self-start sm:self-auto">
        <span class="inline-flex items-center rounded-2xl bg-indigo-50 px-3.5 py-1.5 text-xs font-bold text-indigo-700">
          {{ $discussions->count() }} Percakapan
        </span>
      </div>
    </div>
  </div>

  {{-- ===== SEND MESSAGE FORM ===== --}}
  <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
    @if($replyingTo)
      @php $replyMsg = $discussions->firstWhere('id', $replyingTo); @endphp
      <div class="flex items-center justify-between mb-3 bg-indigo-50 border border-indigo-100 rounded-2xl px-4 py-2.5 text-xs text-indigo-800">
        <div class="flex items-center gap-2">
          <span class="font-bold">Membalas pesan dari:</span>
          <strong>{{ $replyMsg?->user?->name }}</strong>
        </div>
        <button wire:click="cancelReply" class="text-indigo-500 hover:text-indigo-800 font-bold text-sm">
          &times; Batal
        </button>
      </div>
    @endif

    <form wire:submit="send" class="flex flex-col sm:flex-row gap-3">
      <input wire:model="message" type="text" placeholder="Tulis tanggapan atau instruksi tambahan untuk siswa..."
        class="flex-1 rounded-2xl border-slate-200 focus:border-indigo-600 focus:ring-indigo-600 text-xs sm:text-sm px-4 py-3 bg-slate-50/50">
      <button type="submit"
        class="inline-flex items-center justify-center gap-2 rounded-2xl bg-indigo-600 px-6 py-3 text-xs sm:text-sm font-bold text-white hover:bg-indigo-500 shadow-md shadow-indigo-200 transition">
        <span>Kirim Pesan</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
      </button>
    </form>
    @error('message')<p class="text-xs text-rose-500 font-semibold mt-1.5">{{ $message }}</p>@enderror
  </div>

  {{-- ===== DISCUSSION MESSAGES LIST ===== --}}
  <div class="space-y-4">
    @forelse($discussions as $d)
      @php
        $isTeacher = $d->user?->hasRole('tutor') || $d->user?->hasRole('admin');
      @endphp
      <div class="bg-white rounded-3xl p-5 border shadow-xs transition-all {{ $isTeacher ? 'border-indigo-200 bg-indigo-50/20' : 'border-slate-200/80' }}">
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
                @else
                  <span class="inline-flex items-center rounded-md bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold text-slate-600">
                    Siswa
                  </span>
                @endif
              </div>
              <p class="text-[10px] text-slate-400 mt-0.5">{{ $d->created_at->diffForHumans() }}</p>
            </div>
          </div>

          <div class="flex items-center gap-2">
            <button wire:click="reply({{ $d->id }})"
              class="text-xs font-bold text-indigo-600 hover:text-indigo-700 bg-indigo-50 px-3 py-1 rounded-xl transition">
              Balas
            </button>
            <button wire:click="confirmDeleteMessage({{ $d->id }})"
              class="text-xs font-bold text-rose-500 hover:text-rose-700 bg-rose-50 px-3 py-1 rounded-xl transition">
              Hapus
            </button>
          </div>
        </div>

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
                  <div class="flex items-center gap-2">
                    <span class="text-[10px] text-slate-400">{{ $r->created_at->diffForHumans() }}</span>
                    <button wire:click="confirmDeleteMessage({{ $r->id }})" class="text-[10px] text-rose-400 hover:text-rose-600">
                      Hapus
                    </button>
                  </div>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">{{ $r->message }}</p>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    @empty
      <div class="bg-white rounded-3xl border border-dashed border-slate-200 p-12 text-center">
        <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-2 text-2xl">
          💬
        </div>
        <p class="text-xs font-bold text-slate-700">Belum ada percakapan untuk tugas ini</p>
        <p class="text-[11px] text-slate-400 mt-0.5">Tulis pesan pertama untuk memulai tanya jawab dengan siswa.</p>
      </div>
    @endforelse
  </div>

  {{-- Delete Confirmation Modal --}}
  @if($deletingMessageId)
    <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
      <div class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm" wire:click="$set('deletingMessageId', null)"></div>
      <div class="relative bg-white rounded-3xl shadow-2xl max-w-sm w-full p-6 text-center border border-slate-100">
        <div class="w-14 h-14 bg-rose-50 text-rose-500 rounded-2xl flex items-center justify-center mx-auto mb-3 text-2xl">
          🗑
        </div>
        <h3 class="text-base font-black text-slate-900 mb-1">Hapus Pesan Diskusi?</h3>
        <p class="text-xs text-slate-500 mb-5 leading-relaxed">Pesan ini beserta seluruh balasan di dalamnya akan dihapus permanen.</p>
        <div class="flex gap-2.5">
          <button wire:click="$set('deletingMessageId', null)"
            class="flex-1 rounded-xl bg-slate-100 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-200 transition">
            Batal
          </button>
          <button wire:click="deleteMessage"
            class="flex-1 rounded-xl bg-rose-600 py-2.5 text-xs font-bold text-white hover:bg-rose-500 shadow-md shadow-rose-200 transition">
            Ya, Hapus
          </button>
        </div>
      </div>
    </div>
  @endif
</div>