<div>
  {{-- Toast --}}
  @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
      x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
      x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150"
      x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
      class="fixed bottom-6 right-6 z-[999] flex items-center gap-3 bg-slate-900 text-white px-5 py-3.5 rounded-2xl shadow-2xl text-sm font-medium">
      <div class="w-6 h-6 rounded-full bg-indigo-500 flex items-center justify-center flex-shrink-0">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
        </svg>
      </div>
      {{ session('success') }}
    </div>
  @endif

  {{-- Page Header --}}
  <div class="flex items-center justify-between mb-8">
    <div>
      <h1 class="text-2xl font-bold text-slate-900">Pengelolaan Tugas</h1>
      <p class="text-sm text-slate-500 mt-0.5">Buat dan pantau tugas untuk kelas Anda</p>
    </div>
    <button wire:click="create"
      class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
      </svg>
      Buat Tugas Baru
    </button>
  </div>

  {{-- Search --}}
  <div class="relative mb-6">
    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
      <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
      </svg>
    </div>
    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari judul tugas..."
      class="block w-full rounded-xl border-0 py-2.5 pl-10 pr-4 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-200 placeholder:text-slate-400 focus:ring-2 focus:ring-indigo-500 text-sm bg-white">
  </div>

  {{-- Assignment Cards --}}
  <div class="space-y-4">
    @forelse($assignments as $a)
      @php
        $statusMap = [
          'published' => ['bg' => 'bg-emerald-500', 'text' => 'Aktif', 'badge' => 'bg-emerald-50 text-emerald-700 ring-emerald-200'],
          'draft'     => ['bg' => 'bg-amber-400',   'text' => 'Draf',  'badge' => 'bg-amber-50 text-amber-700 ring-amber-200'],
          'closed'    => ['bg' => 'bg-slate-400',   'text' => 'Selesai','badge' => 'bg-slate-100 text-slate-600 ring-slate-200'],
        ];
        $sc = $statusMap[$a->status] ?? $statusMap['draft'];
        $isPast = $a->due_date->isPast();
      @endphp
      <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow overflow-hidden">
        <div class="flex">
          {{-- Left color bar --}}
          <div class="w-1.5 {{ $sc['bg'] }} flex-shrink-0"></div>

          <div class="flex-1 p-5">
            <div class="flex items-start justify-between gap-4">
              <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap mb-1">
                  <h3 class="font-bold text-slate-900 text-sm">{{ $a->title }}</h3>
                  <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 {{ $sc['badge'] }}">
                    {{ $sc['text'] }}
                  </span>
                </div>
                <div class="flex items-center gap-4 text-xs text-slate-500 flex-wrap mt-2">
                  <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    {{ $a->subject?->name ?? '—' }}
                  </span>
                  <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    {{ $a->classroom?->name ?? '—' }}
                  </span>
                  <span class="flex items-center gap-1 {{ $isPast ? 'text-rose-600 font-semibold' : '' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    {{ $isPast ? 'Berakhir' : 'Deadline' }}: {{ $a->due_date->format('d M Y H:i') }}
                  </span>
                </div>
              </div>

              {{-- Submission Count Badge --}}
              <div class="flex-shrink-0 text-center">
                <a href="/teacher/assignments/{{ $a->id }}/submissions"
                  class="inline-flex flex-col items-center justify-center w-14 h-14 rounded-xl bg-indigo-50 hover:bg-indigo-100 transition-colors group">
                  <span class="text-xl font-bold text-indigo-600">{{ $a->submissions_count }}</span>
                  <span class="text-[10px] text-indigo-500 font-medium leading-tight">Jawaban</span>
                </a>
              </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-2 mt-4 pt-3 border-t border-slate-50">
              <a href="/teacher/assignments/{{ $a->id }}/submissions"
                class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                Lihat Jawaban
              </a>
              <button wire:click="edit({{ $a->id }})"
                class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                Edit
              </button>
              <button wire:click="confirmDelete({{ $a->id }})"
                class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                Hapus
              </button>
            </div>
          </div>
        </div>
      </div>
    @empty
      <div class="flex flex-col items-center justify-center py-20 text-center bg-white rounded-2xl border border-slate-100">
        <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
          <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
          </svg>
        </div>
        <p class="font-semibold text-slate-700">Belum ada tugas dibuat</p>
        <p class="text-sm text-slate-400 mt-1">Klik "Buat Tugas Baru" untuk memulai</p>
      </div>
    @endforelse
  </div>

  {{-- Pagination --}}
  <div class="mt-6">{{ $assignments->links() }}</div>

  {{-- ===================== MODAL FORM ===================== --}}
  @if($showForm)
    <div class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex min-h-full items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="$set('showForm', false)"></div>
        <div class="relative w-full max-w-xl bg-white rounded-2xl shadow-2xl max-h-[92vh] overflow-y-auto">
          <form wire:submit="save">
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
              <div>
                <h3 class="text-lg font-bold text-slate-900">{{ $editingId ? 'Edit' : 'Buat' }} Tugas</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ $editingId ? 'Perbarui detail tugas yang ada' : 'Isi semua informasi tugas baru' }}</p>
              </div>
              <button type="button" wire:click="$set('showForm', false)" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
              </button>
            </div>

            <div class="p-6 space-y-5">
              <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Judul Tugas <span class="text-rose-500">*</span></label>
                <input wire:model="title" type="text" placeholder="Contoh: Laporan Praktikum Fisika"
                  class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                @error('title')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mata Pelajaran <span class="text-rose-500">*</span></label>
                  <select wire:model="subject_id" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="">-- Pilih Mapel --</option>
                    @foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                  </select>
                  @error('subject_id')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kelas <span class="text-rose-500">*</span></label>
                  <select wire:model="classroom_id" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($classrooms as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                  </select>
                  @error('classroom_id')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                </div>
              </div>

              <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Deskripsi Tugas</label>
                <textarea wire:model="description" rows="2" placeholder="Jelaskan latar belakang tugas..."
                  class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm resize-none"></textarea>
              </div>

              <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Instruksi Pengerjaan</label>
                <textarea wire:model="instructions" rows="3" placeholder="Langkah-langkah pengerjaan yang harus diikuti siswa..."
                  class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm resize-none"></textarea>
              </div>

              <div class="grid grid-cols-3 gap-4">
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nilai Maksimum</label>
                  <input wire:model="max_score" type="number" min="1" placeholder="100"
                    class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                </div>
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Batas Waktu <span class="text-rose-500">*</span></label>
                  <input wire:model="due_date" type="datetime-local"
                    class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                  @error('due_date')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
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

              <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50 border border-slate-200">
                <div>
                  <p class="text-sm font-semibold text-slate-700">Izinkan pengumpulan terlambat</p>
                  <p class="text-xs text-slate-500">Siswa masih bisa mengumpulkan setelah batas waktu</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                  <input wire:model="allow_late_submission" type="checkbox" class="sr-only peer">
                  <div class="w-11 h-6 bg-slate-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                </label>
              </div>
            </div>

            <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 border-t border-slate-100 rounded-b-2xl">
              <button type="button" wire:click="$set('showForm', false)"
                class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-700 bg-white ring-1 ring-slate-200 hover:bg-slate-50">Batal</button>
              <button type="submit"
                class="rounded-xl px-5 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-500 shadow-sm">Simpan Tugas</button>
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
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
          </svg>
        </div>
        <h3 class="text-base font-bold text-slate-900 mb-1">Hapus Tugas?</h3>
        <p class="text-sm text-slate-500 mb-6">Semua jawaban siswa yang terkait juga akan ikut terhapus.</p>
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