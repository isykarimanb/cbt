<div>
  {{-- Page Header --}}
  <div class="flex items-center justify-between mb-8">
    <div>
      <h1 class="text-2xl font-bold text-slate-900">Ujian & Penilaian</h1>
      <p class="text-sm text-slate-500 mt-0.5">Rancang dan kelola sesi ujian CBT untuk kelas Anda</p>
    </div>
    <button wire:click="create"
      class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
      </svg>
      Rancang Ujian
    </button>
  </div>

  {{-- Search --}}
  <div class="relative mb-6">
    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
      <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
      </svg>
    </div>
    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama ujian..."
      class="block w-full rounded-xl border-0 py-2.5 pl-10 pr-4 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-200 placeholder:text-slate-400 focus:ring-2 focus:ring-indigo-500 text-sm bg-white">
  </div>

  {{-- Exam Cards --}}
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    @forelse($exams as $e)
      @php
        $typeColors = ['quiz'=>'bg-violet-100 text-violet-700','uts'=>'bg-blue-100 text-blue-700','uas'=>'bg-indigo-100 text-indigo-700','praktik'=>'bg-teal-100 text-teal-700','tryout'=>'bg-orange-100 text-orange-700'];
        $tc = $typeColors[$e->type] ?? 'bg-slate-100 text-slate-700';
        $statusMap = ['published'=>['ring'=>'ring-emerald-200','dot'=>'bg-emerald-400','label'=>'Aktif'],'draft'=>['ring'=>'ring-amber-200','dot'=>'bg-amber-400','label'=>'Draf'],'closed'=>['ring'=>'ring-slate-200','dot'=>'bg-slate-400','label'=>'Selesai']];
        $sc = $statusMap[$e->status] ?? $statusMap['draft'];
      @endphp
      <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow flex flex-col">
        <div class="p-5 flex-1">
          {{-- Header row --}}
          <div class="flex items-start justify-between gap-3 mb-4">
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-2 flex-wrap mb-1.5">
                <span class="inline-flex items-center rounded-lg px-2.5 py-0.5 text-xs font-bold uppercase tracking-wide {{ $tc }}">
                  {{ strtoupper($e->type) }}
                </span>
                <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 {{ $sc['ring'] }} bg-white">
                  <span class="w-1.5 h-1.5 rounded-full {{ $sc['dot'] }}"></span>
                  {{ $sc['label'] }}
                </span>
              </div>
              <h3 class="font-bold text-slate-900 text-base leading-snug">{{ $e->title }}</h3>
              <p class="text-xs text-slate-500 mt-0.5">{{ $e->subject?->name }} · {{ $e->classroom?->name }}</p>
            </div>
          </div>

          {{-- Stats Row --}}
          <div class="grid grid-cols-3 gap-3 mb-4">
            <div class="bg-slate-50 rounded-xl p-3 text-center">
              <p class="text-xl font-bold text-slate-900">{{ $e->questions_count }}</p>
              <p class="text-xs text-slate-500 mt-0.5">Soal</p>
            </div>
            <div class="bg-slate-50 rounded-xl p-3 text-center">
              <p class="text-xl font-bold text-slate-900">{{ $e->attempts_count }}</p>
              <p class="text-xs text-slate-500 mt-0.5">Peserta</p>
            </div>
            <div class="bg-slate-50 rounded-xl p-3 text-center">
              <p class="text-xl font-bold text-slate-900">{{ $e->duration_minutes }}'</p>
              <p class="text-xs text-slate-500 mt-0.5">Durasi</p>
            </div>
          </div>

          {{-- Schedule --}}
          <div class="flex items-center gap-2 text-xs text-slate-500">
            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span>{{ $e->start_at?->format('d M Y, H:i') ?? '—' }}</span>
            <span class="text-slate-300">→</span>
            <span>{{ $e->end_at?->format('d M Y, H:i') ?? '—' }}</span>
          </div>
        </div>

        {{-- Card Footer: Actions --}}
        <div class="px-5 py-3.5 border-t border-slate-100 flex items-center gap-2 flex-wrap">
          <a href="{{ route('teacher.exams.monitor', $e->id) }}"
            class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold text-violet-700 bg-violet-50 hover:bg-violet-100 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
            Monitor
          </a>
          <a href="{{ route('teacher.questions.index', ['exam_id' => $e->id]) }}"
            class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold text-sky-700 bg-sky-50 hover:bg-sky-100 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            Bank Soal
          </a>
          <a href="{{ route('teacher.exams.print', $e->id) }}"
            class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
            Cetak
          </a>
          <div class="ml-auto flex items-center gap-1">
            <button wire:click="edit({{ $e->id }})"
              class="rounded-lg px-3 py-1.5 text-xs font-semibold text-indigo-600 hover:bg-indigo-50 transition-colors">Edit</button>
            <button wire:click="confirmDelete({{ $e->id }})"
              class="rounded-lg px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors">Hapus</button>
          </div>
        </div>
      </div>
    @empty
      <div class="col-span-full flex flex-col items-center justify-center py-20 text-center bg-white rounded-2xl border border-slate-100">
        <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
          <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
        </div>
        <p class="font-semibold text-slate-700">Belum ada ujian</p>
        <p class="text-sm text-slate-400 mt-1">Klik "Rancang Ujian" untuk membuat sesi ujian pertama</p>
      </div>
    @endforelse
  </div>

  {{-- Pagination --}}
  <div class="mt-6">{{ $exams->links() }}</div>

  {{-- ===================== MODAL FORM ===================== --}}
  @if($showForm)
    <div class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex min-h-full items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="$set('showForm', false)"></div>
        <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl max-h-[92vh] overflow-y-auto">
          <form wire:submit="save">
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
              <div>
                <h3 class="text-lg font-bold text-slate-900">{{ $editingId ? 'Edit' : 'Rancang' }} Ujian</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ $editingId ? 'Perbarui konfigurasi ujian' : 'Atur semua parameter ujian baru' }}</p>
              </div>
              <button type="button" wire:click="$set('showForm', false)" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
              </button>
            </div>

            <div class="p-6 space-y-5">
              <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Judul Ujian <span class="text-rose-500">*</span></label>
                <input wire:model="title" type="text" placeholder="Contoh: UTS Matematika Kelas X Semester 1"
                  class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                @error('title')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
              </div>

              <div class="grid grid-cols-3 gap-4">
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tipe Ujian</label>
                  <select wire:model="type" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="quiz">Quiz</option>
                    <option value="uts">UTS</option>
                    <option value="uas">UAS</option>
                    <option value="praktik">Praktik</option>
                    <option value="tryout">Tryout</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mata Pelajaran <span class="text-rose-500">*</span></label>
                  <select wire:model="subject_id" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="">-- Pilih --</option>
                    @foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                  </select>
                  @error('subject_id')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kelas</label>
                  <select wire:model="classroom_id" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="">-- Pilih --</option>
                    @foreach($classrooms as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                  </select>
                </div>
              </div>

              <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Deskripsi / Petunjuk Umum</label>
                <textarea wire:model="description" rows="2" placeholder="Tulis petunjuk umum untuk peserta ujian..."
                  class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm resize-none"></textarea>
              </div>

              <div class="grid grid-cols-3 gap-4">
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Durasi (menit)</label>
                  <input wire:model="duration_minutes" type="number" min="1" placeholder="90"
                    class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                </div>
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nilai KKM</label>
                  <input wire:model="passing_score" type="number" min="0" max="100" placeholder="75"
                    class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                </div>
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Status</label>
                  <select wire:model="status" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="draft">Draf</option>
                    <option value="published">Aktif</option>
                    <option value="closed">Tutup</option>
                  </select>
                </div>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Waktu Mulai</label>
                  <input wire:model="start_at" type="datetime-local"
                    class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                  @error('start_at')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Waktu Selesai</label>
                  <input wire:model="end_at" type="datetime-local"
                    class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                  @error('end_at')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                </div>
              </div>

              {{-- Opsi ujian --}}
              <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                <p class="text-sm font-semibold text-slate-700 mb-3">Opsi Pengerjaan</p>
                <div class="grid grid-cols-2 gap-3">
                  <label class="flex items-center gap-3 cursor-pointer">
                    <input wire:model="shuffle_questions" type="checkbox" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span class="text-sm text-slate-700">Acak urutan soal</span>
                  </label>
                  <label class="flex items-center gap-3 cursor-pointer">
                    <input wire:model="shuffle_options" type="checkbox" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span class="text-sm text-slate-700">Acak pilihan jawaban</span>
                  </label>
                  <label class="flex items-center gap-3 cursor-pointer">
                    <input wire:model="show_result" type="checkbox" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span class="text-sm text-slate-700">Tampilkan hasil setelah selesai</span>
                  </label>
                  <label class="flex items-center gap-3 cursor-pointer">
                    <input wire:model="allow_retry" type="checkbox" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span class="text-sm text-slate-700">Izinkan pengerjaan ulang</span>
                  </label>
                </div>
              </div>
            </div>

            <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 border-t border-slate-100 rounded-b-2xl">
              <button type="button" wire:click="$set('showForm', false)"
                class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-700 bg-white ring-1 ring-slate-200 hover:bg-slate-50">Batal</button>
              <button type="submit"
                class="rounded-xl px-5 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-500 shadow-sm">Simpan Ujian</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

  {{-- Modal Hapus --}}
  @if($showDeleteModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
      <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
      <div class="relative bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center">
        <div class="w-12 h-12 rounded-full bg-rose-100 flex items-center justify-center mx-auto mb-4">
          <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
        </div>
        <h3 class="text-base font-bold text-slate-900 mb-1">Hapus Ujian?</h3>
        <p class="text-sm text-slate-500 mb-6">Semua soal dan riwayat jawaban peserta akan ikut terhapus secara permanen.</p>
        <div class="flex gap-3">
          <button wire:click="$set('showDeleteModal', false)"
            class="flex-1 rounded-xl py-2.5 text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200">Batal</button>
          <button wire:click="delete"
            class="flex-1 rounded-xl py-2.5 text-sm font-semibold text-white bg-rose-600 hover:bg-rose-500">Ya, Hapus</button>
        </div>
      </div>
    </div>
  @endif
</div>