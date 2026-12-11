<div>
  {{-- Toast --}}
  @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
      x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
      x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150"
      x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
      class="fixed bottom-6 right-6 z-[999] flex items-center gap-3 bg-slate-900 text-white px-5 py-3.5 rounded-2xl shadow-2xl text-sm font-medium border border-slate-700">
      <div class="w-6 h-6 rounded-full bg-indigo-500 flex items-center justify-center flex-shrink-0">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
        </svg>
      </div>
      {{ session('success') }}
    </div>
  @endif

  {{-- Header --}}
  <div class="flex items-center justify-between mb-8">
    <div>
      <h1 class="text-2xl font-bold text-slate-900">Repositori Materi</h1>
      <p class="text-sm text-slate-500 mt-0.5">Kelola konten pembelajaran untuk siswa Anda</p>
    </div>
    <button wire:click="create"
      class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
      </svg>
      Unggah Materi
    </button>
  </div>

  {{-- Search Bar --}}
  <div class="relative mb-6">
    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
      <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
      </svg>
    </div>
    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari materi berdasarkan judul..."
      class="block w-full rounded-xl border-0 py-2.5 pl-10 pr-4 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-200 placeholder:text-slate-400 focus:ring-2 focus:ring-indigo-500 text-sm bg-white">
  </div>

  {{-- Type Icons Legend --}}
  @php
    $typeConfig = [
      'video'    => ['bg' => 'bg-rose-100',   'text' => 'text-rose-600',   'icon' => 'M15 10l4.553-2.069A1 1 0 0121 8.867V15.133a1 1 0 01-1.447.902L15 14M3 8a2 2 0 012-2h10a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z', 'label' => 'Video'],
      'audio'    => ['bg' => 'bg-purple-100', 'text' => 'text-purple-600', 'icon' => 'M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3', 'label' => 'Audio'],
      'link'     => ['bg' => 'bg-sky-100',    'text' => 'text-sky-600',    'icon' => 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1', 'label' => 'Tautan'],
      'text'     => ['bg' => 'bg-amber-100',  'text' => 'text-amber-600',  'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'label' => 'Teks'],
      'document' => ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-600', 'icon' => 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z', 'label' => 'Dokumen'],
    ];
  @endphp

  {{-- Card Grid --}}
  <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @forelse($materials as $m)
      @php $tc = $typeConfig[$m->type] ?? $typeConfig['document']; @endphp
      <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow flex flex-col">
        {{-- Card Top --}}
        <div class="p-5 flex-1">
          <div class="flex items-start justify-between gap-3 mb-4">
            <div class="flex items-center gap-3">
              <div class="w-11 h-11 rounded-xl {{ $tc['bg'] }} flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 {{ $tc['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $tc['icon'] }}" />
                </svg>
              </div>
              <div class="min-w-0">
                <p class="text-xs font-medium {{ $tc['text'] }} uppercase tracking-wide">{{ $tc['label'] }}</p>
                <h3 class="font-semibold text-slate-900 text-sm leading-snug truncate max-w-[16ch]" title="{{ $m->title }}">
                  {{ $m->title }}
                </h3>
              </div>
            </div>
            {{-- Status Pill --}}
            @if($m->is_published)
              <span class="flex-shrink-0 inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
              </span>
            @else
              <span class="flex-shrink-0 inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-amber-200">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span> Draf
              </span>
            @endif
          </div>

          <div class="space-y-1.5">
            <div class="flex items-center gap-2 text-xs text-slate-500">
              <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
              </svg>
              <span>{{ $m->subject?->name ?? '—' }}</span>
            </div>
            <div class="flex items-center gap-2 text-xs text-slate-500">
              <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
              </svg>
              <span>{{ $m->classroom?->name ?? 'Semua Kelas' }}</span>
            </div>
          </div>
        </div>

        {{-- Card Footer --}}
        <div class="px-5 py-3 border-t border-slate-100 flex items-center justify-between">
          <a href="/teacher/materials/{{ $m->id }}/views"
            class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 hover:text-indigo-600 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
            {{ $m->views_count ?? 0 }} dilihat
          </a>
          <div class="flex items-center gap-1">
            <button wire:click="edit({{ $m->id }})"
              class="rounded-lg px-3 py-1.5 text-xs font-semibold text-indigo-600 hover:bg-indigo-50 transition-colors">
              Ubah
            </button>
            <button wire:click="confirmDelete({{ $m->id }})"
              class="rounded-lg px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors">
              Hapus
            </button>
          </div>
        </div>
      </div>
    @empty
      <div class="col-span-full">
        <div class="flex flex-col items-center justify-center py-20 text-center">
          <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
          </div>
          <p class="font-semibold text-slate-700">Repositori materi masih kosong</p>
          <p class="text-sm text-slate-400 mt-1">Klik "Unggah Materi" untuk mulai menambahkan konten</p>
        </div>
      </div>
    @endforelse
  </div>

  {{-- Pagination --}}
  <div class="mt-6">{{ $materials->links() }}</div>

  {{-- ===================== MODAL FORM ===================== --}}
  @if($showForm)
    <div class="fixed inset-0 z-50 overflow-y-auto" x-data>
      <div class="flex min-h-full items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="$set('showForm', false)"></div>
        <div class="relative w-full max-w-xl bg-white rounded-2xl shadow-2xl max-h-[92vh] overflow-y-auto">
          <form wire:submit="save">
            {{-- Modal Header --}}
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
              <div>
                <h3 class="text-lg font-bold text-slate-900">{{ $editingId ? 'Ubah' : 'Unggah' }} Materi</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ $editingId ? 'Perbarui informasi materi yang sudah ada' : 'Tambahkan konten baru ke repositori' }}</p>
              </div>
              <button type="button" wire:click="$set('showForm', false)" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>

            <div class="p-6 space-y-5">
              {{-- Judul --}}
              <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Judul Materi <span class="text-rose-500">*</span></label>
                <input wire:model="title" type="text" placeholder="Contoh: Persamaan Kuadrat Bab 3"
                  class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                @error('title')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
              </div>

              {{-- Tipe + Mapel --}}
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tipe Konten</label>
                  <select wire:model="type" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="document">📄 Dokumen</option>
                    <option value="video">🎬 Video</option>
                    <option value="text">📝 Teks</option>
                    <option value="link">🔗 Tautan</option>
                    <option value="audio">🎵 Audio</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mata Pelajaran <span class="text-rose-500">*</span></label>
                  <select wire:model="subject_id" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="">-- Pilih Mapel --</option>
                    @foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                  </select>
                  @error('subject_id')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                </div>
              </div>

              {{-- Kelas --}}
              <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Target Kelas</label>
                <select wire:model="classroom_id" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                  <option value="">🏫 Semua Kelas</option>
                  @foreach($classrooms as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                </select>
              </div>

              {{-- Deskripsi --}}
              <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Deskripsi Singkat</label>
                <textarea wire:model="description" rows="2" placeholder="Ringkasan isi materi..."
                  class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm resize-none"></textarea>
              </div>

              {{-- Upload File --}}
              <div class="rounded-xl border-2 border-dashed border-slate-200 p-4 text-center hover:border-indigo-300 transition-colors">
                <svg class="w-8 h-8 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                </svg>
                <p class="text-xs text-slate-500 mb-2">Unggah file dokumen, gambar, atau media</p>
                <input wire:model="file_upload" type="file"
                  class="block w-full text-sm text-slate-500 file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
              </div>

              {{-- URL --}}
              <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">URL Eksternal (video/tautan)</label>
                <div class="relative">
                  <span class="absolute inset-y-0 left-3 flex items-center text-slate-400 text-sm">https://</span>
                  <input wire:model="file_url" type="url" placeholder="www.youtube.com/..."
                    class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm pl-20">
                </div>
              </div>

              {{-- Konten Teks --}}
              <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Konten Teks</label>
                <textarea wire:model="content" rows="3" placeholder="Tulis isi materi teks di sini..."
                  class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm resize-none"></textarea>
              </div>

              {{-- Publish Toggle --}}
              <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50 border border-slate-200">
                <div>
                  <p class="text-sm font-semibold text-slate-700">Publikasikan sekarang</p>
                  <p class="text-xs text-slate-500">Siswa dapat langsung mengakses materi ini</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                  <input wire:model="is_published" type="checkbox" class="sr-only peer">
                  <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                </label>
              </div>
            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 border-t border-slate-100 rounded-b-2xl">
              <button type="button" wire:click="$set('showForm', false)"
                class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-700 bg-white ring-1 ring-slate-200 hover:bg-slate-50 transition-colors">
                Batal
              </button>
              <button type="submit"
                class="rounded-xl px-5 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-500 shadow-sm transition-colors">
                Simpan Materi
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

  {{-- ===================== MODAL HAPUS ===================== --}}
  @if($showDeleteModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
      <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
      <div class="relative bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center">
        <div class="w-12 h-12 rounded-full bg-rose-100 flex items-center justify-center mx-auto mb-4">
          <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
          </svg>
        </div>
        <h3 class="text-base font-bold text-slate-900 mb-1">Hapus Materi?</h3>
        <p class="text-sm text-slate-500 mb-6">Tindakan ini tidak dapat dibatalkan. Siswa tidak akan bisa mengakses materi ini lagi.</p>
        <div class="flex gap-3">
          <button wire:click="$set('showDeleteModal', false)"
            class="flex-1 rounded-xl py-2.5 text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors">
            Batal
          </button>
          <button wire:click="delete"
            class="flex-1 rounded-xl py-2.5 text-sm font-semibold text-white bg-rose-600 hover:bg-rose-500 transition-colors">
            Ya, Hapus
          </button>
        </div>
      </div>
    </div>
  @endif
</div>