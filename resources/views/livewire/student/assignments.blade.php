<div class="space-y-6">
  {{-- ===== PAGE HEADER ===== --}}
  <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <div class="flex items-center gap-2 mb-1">
          <span class="inline-flex items-center rounded-md bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-amber-700">
            Portofolio & Penugasan
          </span>
        </div>
        <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Tugas Mandiri & Proyek</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Selesaikan penugasan dari tutor pengampu sebelum batas waktu</p>
      </div>

      <div class="flex items-center gap-3">
        <span class="inline-flex items-center gap-1.5 rounded-2xl bg-slate-100 px-3.5 py-2 text-xs font-bold text-slate-700">
          <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
          {{ count($submittedIds) }} Dikumpulkan
        </span>
      </div>
    </div>
  </div>

  {{-- ===== ASSIGNMENTS GRID ===== --}}
  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    @forelse($assignments as $a)
      @php
        $submitted = in_array($a->id, $submittedIds);
        $late = $a->due_date->isPast();
        $canSubmit = !$submitted && (!$late || $a->allow_late_submission);
        $hoursLeft = now()->diffInHours($a->due_date, false);
      @endphp
      <div class="bg-white rounded-3xl border shadow-xs flex flex-col overflow-hidden transition-all {{ $submitted ? 'border-emerald-200 bg-emerald-50/10' : ($late ? 'border-rose-200' : 'border-slate-200/80 hover:border-indigo-300') }}">
        {{-- Accent Strip --}}
        <div class="h-1.5 w-full {{ $submitted ? 'bg-emerald-500' : ($late ? 'bg-rose-500' : 'bg-indigo-500') }}"></div>

        <div class="p-6 flex-1 flex flex-col">
          {{-- Header Meta --}}
          <div class="flex items-center justify-between gap-2 mb-3">
            <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-700">
              {{ $a->subject?->name ?? 'Mata Pelajaran' }}
            </span>

            @if($submitted)
              <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                Terkumpul
              </span>
            @elseif($late)
              <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2.5 py-0.5 text-[10px] font-bold text-rose-700 ring-1 ring-inset ring-rose-600/20">
                Tenggat Lewat
              </span>
            @elseif($hoursLeft >= 0 && $hoursLeft <= 24)
              <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-[10px] font-bold text-amber-700 ring-1 ring-inset ring-amber-600/20">
                ⚡ Sisa {{ $hoursLeft }} Jam
              </span>
            @else
              <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-bold text-slate-600">
                Belum Dikumpulkan
              </span>
            @endif
          </div>

          {{-- Title --}}
          <h2 class="font-bold text-slate-900 text-base leading-snug">
            {{ $a->title }}
          </h2>

          @if($a->description)
            <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed flex-1">
              {{ $a->description }}
            </p>
          @else
            <div class="flex-1"></div>
          @endif

          {{-- Timeline & Score Info --}}
          <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
            <div class="flex items-center gap-1.5 {{ $late && !$submitted ? 'text-rose-600 font-bold' : 'text-slate-500' }}">
              <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
              <span>Batas: <strong>{{ $a->due_date->translatedFormat('d M Y, H:i') }}</strong></span>
            </div>
            <span class="text-slate-400 font-medium">Maks: {{ $a->max_score ?? 100 }} Poin</span>
          </div>
        </div>

        {{-- Actions Footer --}}
        <div class="px-6 py-3.5 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between gap-3">
          <a href="/student/assignments/{{ $a->id }}/discussion"
            class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-indigo-600 transition">
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
            <span>Ruang Diskusi</span>
          </a>

          @if($canSubmit)
            <button wire:click="openSubmit({{ $a->id }})"
              class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-4 py-2 text-xs font-bold text-white hover:bg-indigo-500 shadow-xs transition">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg>
              <span>Kumpulkan Tugas</span>
            </button>
          @elseif($submitted)
            <span class="text-xs font-bold text-emerald-600 flex items-center gap-1">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
              Telah Terkirim
            </span>
          @else
            <span class="text-xs font-medium text-rose-500">Tenggat Ditutup</span>
          @endif
        </div>
      </div>
    @empty
      <div class="col-span-full">
        <div class="bg-white rounded-3xl border border-dashed border-slate-200 p-12 text-center max-w-md mx-auto">
          <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-3 text-2xl">
            📋
          </div>
          <h3 class="font-bold text-slate-800 text-sm">Tidak ada tugas aktif</h3>
          <p class="text-xs text-slate-500 mt-1">Bagus! Semua tugas sudah Anda kerjakan atau belum ada tugas baru dari tutor.</p>
        </div>
      </div>
    @endforelse
  </div>

  {{-- Pagination --}}
  <div class="mt-6">{{ $assignments->links() }}</div>

  {{-- ===== UPLOAD SUBMISSION MODAL ===== --}}
  @if($showSubmit)
    <div class="fixed inset-0 z-[100] overflow-y-auto">
      <div class="flex min-h-full items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm" wire:click="$set('showSubmit', false)"></div>

        <div class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-100">
          <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
              <h3 class="text-base font-black text-slate-900">Kumpulkan Tugas</h3>
              <p class="text-xs text-slate-500 mt-0.5">Unggah berkas tugas Anda untuk dinilai oleh tutor</p>
            </div>
            <button wire:click="$set('showSubmit', false)" class="w-8 h-8 rounded-xl bg-slate-100 text-slate-400 hover:text-slate-600 flex items-center justify-center transition">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
          </div>

          <form wire:submit="submit" class="p-6 space-y-4">
            {{-- File Upload Dropzone --}}
            <div>
              <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih File Tugas</label>
              <div class="rounded-2xl border-2 border-dashed border-slate-200 p-6 text-center hover:border-indigo-400 hover:bg-indigo-50/20 transition-all">
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-2 text-xl">
                  📁
                </div>
                <p class="text-xs font-bold text-slate-800">Klik atau seret file Anda ke sini</p>
                <p class="text-[11px] text-slate-400 mt-1">Mendukung PDF, Word (DOCX), PPT, Excel, Gambar, atau ZIP (Maks. 50MB)</p>
                <input wire:model="submission_file" type="file"
                  class="mt-3 block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
              </div>
              @error('submission_file')<p class="text-xs text-rose-500 font-semibold mt-1.5">{{ $message }}</p>@enderror
            </div>

            {{-- Notes / Remarks --}}
            <div>
              <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Catatan Tambahan (Opsional)</label>
              <textarea wire:model="notes" rows="3"
                class="block w-full rounded-2xl border-slate-200 focus:border-indigo-600 focus:ring-indigo-600 text-xs sm:text-sm p-3.5"
                placeholder="Tuliskan keterangan pengumpulan atau pesan untuk tutor pengampu..."></textarea>
            </div>

            {{-- Modal Buttons --}}
            <div class="flex gap-3 pt-2">
              <button type="button" wire:click="$set('showSubmit', false)"
                class="flex-1 rounded-2xl bg-slate-100 py-3 text-xs font-bold text-slate-700 hover:bg-slate-200 transition">
                Batal
              </button>
              <button type="submit"
                class="flex-1 rounded-2xl bg-indigo-600 py-3 text-xs font-bold text-white hover:bg-indigo-500 shadow-md shadow-indigo-200 transition flex items-center justify-center gap-1.5">
                <span>Kirim Tugas Sekarang</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif
</div>