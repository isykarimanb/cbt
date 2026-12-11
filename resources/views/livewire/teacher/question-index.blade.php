<div>
  {{-- Page Header --}}
  <div class="flex items-center justify-between mb-8">
    <div>
      <h1 class="text-2xl font-bold text-slate-900">Bank Soal</h1>
      <p class="text-sm text-slate-500 mt-0.5">Kelola butir-butir soal untuk setiap ujian</p>
    </div>
    <button wire:click="create"
      class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
      </svg>
      Tambah Soal
    </button>
  </div>

  {{-- Filters --}}
  <div class="flex flex-col sm:flex-row gap-3 mb-6">
    <div class="relative flex-1">
      <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
        </svg>
      </div>
      <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari teks soal..."
        class="block w-full rounded-xl border-0 py-2.5 pl-10 pr-4 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-200 placeholder:text-slate-400 focus:ring-2 focus:ring-indigo-500 text-sm bg-white">
    </div>
    <div class="sm:w-56">
      <select wire:model.live="filterExam"
        class="block w-full rounded-xl border-0 py-2.5 px-4 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-200 focus:ring-2 focus:ring-indigo-500 text-sm bg-white">
        <option value="">🗂 Semua Ujian</option>
        @foreach($exams as $e)<option value="{{ $e->id }}">{{ $e->title }}</option>@endforeach
      </select>
    </div>
  </div>

  {{-- Question List --}}
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    @forelse($questions as $i => $q)
      @php
        $typeMap = ['multiple_choice'=>['label'=>'Pilihan Ganda','class'=>'bg-sky-100 text-sky-700'],'essay'=>['label'=>'Essay','class'=>'bg-violet-100 text-violet-700'],'short_answer'=>['label'=>'Isian','class'=>'bg-orange-100 text-orange-700']];
        $diffMap = ['easy'=>['label'=>'Mudah','class'=>'bg-emerald-100 text-emerald-700'],'medium'=>['label'=>'Sedang','class'=>'bg-amber-100 text-amber-700'],'hard'=>['label'=>'Sulit','class'=>'bg-rose-100 text-rose-700']];
        $tm = $typeMap[$q->question_type] ?? ['label'=>ucfirst($q->question_type),'class'=>'bg-slate-100 text-slate-700'];
        $dm = $diffMap[$q->difficulty] ?? ['label'=>ucfirst($q->difficulty),'class'=>'bg-slate-100 text-slate-700'];
      @endphp
      <div class="flex items-start gap-4 px-5 py-4 {{ !$loop->last ? 'border-b border-slate-100' : '' }} hover:bg-slate-50/60 transition-colors group">
        {{-- Number --}}
        <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold mt-0.5">
          {{ $questions->firstItem() + $i }}
        </div>

        {{-- Content --}}
        <div class="flex-1 min-w-0">
          <p class="text-sm text-slate-800 font-medium leading-relaxed line-clamp-2">
            {{ Str::limit(strip_tags($q->question_text), 140) }}
          </p>
          <div class="flex items-center gap-2 mt-2 flex-wrap">
            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-semibold {{ $tm['class'] }}">
              {{ $tm['label'] }}
            </span>
            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-semibold {{ $dm['class'] }}">
              {{ $dm['label'] }}
            </span>
            <span class="text-xs text-slate-400">{{ $q->points }} poin</span>
            @if($q->examination)
              <span class="text-xs text-slate-400">· {{ $q->examination->title }}</span>
            @endif
          </div>
        </div>

        {{-- Actions --}}
        <div class="flex-shrink-0 flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
          <button wire:click="edit({{ $q->id }})"
            class="rounded-lg p-1.5 text-indigo-600 hover:bg-indigo-50 transition-colors" title="Edit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
          </button>
          <button wire:click="confirmDelete({{ $q->id }})"
            class="rounded-lg p-1.5 text-rose-600 hover:bg-rose-50 transition-colors" title="Hapus">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
          </button>
        </div>
      </div>
    @empty
      <div class="flex flex-col items-center justify-center py-20 text-center">
        <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
          <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <p class="font-semibold text-slate-700">Belum ada soal</p>
        <p class="text-sm text-slate-400 mt-1">Klik "Tambah Soal" untuk mulai mengisi bank soal</p>
      </div>
    @endforelse
  </div>

  {{-- Pagination --}}
  <div class="mt-5">{{ $questions->links() }}</div>

  {{-- ===================== MODAL FORM ===================== --}}
  @if($showForm)
    <div class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex min-h-full items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="$set('showForm', false)"></div>
        <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl max-h-[92vh] overflow-y-auto">
          <form wire:submit="save">
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
              <div>
                <h3 class="text-lg font-bold text-slate-900">{{ $editingId ? 'Edit' : 'Tambah' }} Butir Soal</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ $editingId ? 'Perbarui soal yang sudah ada' : 'Buat soal baru untuk bank soal ujian' }}</p>
              </div>
              <button type="button" wire:click="$set('showForm', false)" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
              </button>
            </div>

            <div class="p-6 space-y-5">
              {{-- Ujian + Tipe + Poin --}}
              <div class="grid grid-cols-3 gap-4">
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Ujian <span class="text-rose-500">*</span></label>
                  <select wire:model="examination_id" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="">-- Pilih Ujian --</option>
                    @foreach($exams as $e)<option value="{{ $e->id }}">{{ $e->title }}</option>@endforeach
                  </select>
                  @error('examination_id')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                  <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tipe Soal</label>
                  <select wire:model.live="question_type" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="multiple_choice">Pilihan Ganda</option>
                    <option value="short_answer">Isian Singkat</option>
                    <option value="essay">Essay</option>
                  </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                  <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Poin</label>
                    <input wire:model="points" type="number" min="1" placeholder="5"
                      class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                  </div>
                  <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tingkat</label>
                    <select wire:model="difficulty" class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                      <option value="easy">Mudah</option>
                      <option value="medium">Sedang</option>
                      <option value="hard">Sulit</option>
                    </select>
                  </div>
                </div>
              </div>

              {{-- Pertanyaan --}}
              <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Teks Pertanyaan <span class="text-rose-500">*</span></label>
                <textarea wire:model="question_text" rows="4" placeholder="Tulis soal di sini. Anda bisa menggunakan teks biasa atau HTML sederhana."
                  class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm resize-none"></textarea>
                @error('question_text')<p class="text-xs text-rose-500 mt-1">{{ $message }}</p>@enderror
              </div>

              {{-- Pilihan Ganda --}}
              @if($question_type === 'multiple_choice')
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                  <label class="block text-sm font-semibold text-slate-700 mb-3">Pilihan Jawaban (A – E)</label>
                  <div class="space-y-2.5">
                    @foreach($options as $i => $opt)
                      <div class="flex items-center gap-3">
                        <span class="flex-shrink-0 w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-bold">
                          {{ chr(65 + $i) }}
                        </span>
                        <input wire:model="options.{{ $i }}" type="text" placeholder="Teks pilihan {{ chr(65 + $i) }}"
                          class="flex-1 rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                      </div>
                    @endforeach
                  </div>
                </div>
              @endif

              {{-- Jawaban Benar --}}
              <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                  Kunci Jawaban {{ $question_type === 'multiple_choice' ? '(Ketik: A / B / C / D / E)' : '' }}
                </label>
                <input wire:model="correct_answer" type="text" placeholder="{{ $question_type === 'multiple_choice' ? 'Contoh: A' : 'Ketik jawaban yang benar' }}"
                  class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
              </div>

              {{-- Pembahasan --}}
              <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Pembahasan / Penjelasan (opsional)</label>
                <textarea wire:model="explanation" rows="2" placeholder="Jelaskan mengapa jawaban tersebut benar..."
                  class="block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm resize-none"></textarea>
              </div>
            </div>

            <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 border-t border-slate-100 rounded-b-2xl">
              <button type="button" wire:click="$set('showForm', false)"
                class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-700 bg-white ring-1 ring-slate-200 hover:bg-slate-50">Batal</button>
              <button type="submit"
                class="rounded-xl px-5 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-500 shadow-sm">Simpan Soal</button>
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
        <h3 class="text-base font-bold text-slate-900 mb-1">Hapus Soal?</h3>
        <p class="text-sm text-slate-500 mb-6">Soal ini akan dihapus permanen dari bank soal.</p>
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