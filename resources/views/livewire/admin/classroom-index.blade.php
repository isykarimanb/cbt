<div>
  {{-- Header --}}
  <x-page-header title="Manajemen Kelas" description="Kelola rombongan belajar, tingkat kelas, kapasitas, dan penugasan wali kelas.">
    <button wire:click="create" class="btn-primary">
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
      </svg>
      Tambah Kelas
    </button>
  </x-page-header>

  {{-- Search & Stat --}}
  <div class="mb-5 flex flex-col sm:flex-row items-center justify-between gap-3">
    <x-search-input wire:model.live.debounce.300ms="search" placeholder="Cari nama kelas atau tingkat..." />
    <span class="text-xs text-slate-500 font-medium">{{ $classrooms->total() }} Kelas Terdaftar</span>
  </div>

  {{-- Table Card --}}
  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-slate-200/80">
        <thead class="bg-slate-50">
          <tr>
            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Nama Kelas</th>
            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Tingkat</th>
            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Wali Kelas</th>
            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Kapasitas Siswa</th>
            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Tahun Ajaran</th>
            <th class="px-6 py-3.5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 bg-white">
          @forelse($classrooms as $c)
            <tr class="hover:bg-slate-50/60 transition">
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="font-bold text-slate-900 text-sm">{{ $c->name }}</span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700">
                  Kelas {{ $c->level }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                @if($c->homeroomTeacher)
                  <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-full bg-indigo-50 text-indigo-700 flex items-center justify-center text-[10px] font-bold">
                      {{ strtoupper(substr($c->homeroomTeacher->user->name, 0, 1)) }}
                    </div>
                    <span>{{ $c->homeroomTeacher->user->name }}</span>
                  </div>
                @else
                  <span class="text-xs text-slate-400 italic">Belum ditentukan</span>
                @endif
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                <div class="flex items-center gap-2">
                  <span class="font-medium text-slate-900">{{ $c->students_count }}</span>
                  <span class="text-slate-400">/</span>
                  <span class="text-slate-500">{{ $c->capacity }} siswa</span>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 font-medium">{{ $c->academic_year }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                <div class="inline-flex items-center gap-2">
                  <button wire:click="edit({{ $c->id }})"
                    class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-100 hover:bg-indigo-100 transition">
                    Ubah
                  </button>
                  <button wire:click="confirmDelete({{ $c->id }})"
                    class="text-xs font-semibold text-rose-600 hover:text-rose-800 bg-rose-50 px-2.5 py-1 rounded-lg border border-rose-100 hover:bg-rose-100 transition">
                    Hapus
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-6 py-12 text-center">
                <x-empty-state 
                  title="Belum ada data kelas" 
                  description="Tambahkan data rombel kelas baru untuk mengelompokkan siswa dan jadwal belajar.">
                  <button wire:click="create" class="btn-primary mt-2">
                    + Tambah Kelas Baru
                  </button>
                </x-empty-state>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($classrooms->hasPages())
      <div class="px-6 py-3 border-t border-slate-100">{{ $classrooms->links() }}</div>
    @endif
  </div>

  {{-- Modal Form Tambah / Ubah Kelas --}}
  @if($showForm)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-modal="true">
      <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="$set('showForm', false)"></div>
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-100">
          <form wire:submit="save">
            <div class="px-6 pt-6 pb-4 border-b border-slate-100">
              <h3 class="text-lg font-bold text-slate-900">{{ $editingId ? 'Ubah Data Kelas' : 'Tambah Kelas Baru' }}</h3>
              <p class="text-xs text-slate-500 mt-0.5">Atur detail rombongan belajar dan wali kelas penanggung jawab.</p>
            </div>
            
            <div class="p-6 space-y-4">
              <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nama Kelas</label>
                <input wire:model="name" type="text" placeholder="cth. X IPA 1 atau VII-A"
                  class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3.5">
                @error('name') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Tingkat Kelas</label>
                  <input wire:model="level" type="number" min="1" max="12" placeholder="cth. 7, 8, 9, 10..."
                    class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3.5">
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Kapasitas Maksimal</label>
                  <input wire:model="capacity" type="number" min="1" placeholder="cth. 36"
                    class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3.5">
                </div>
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Wali Kelas</label>
                <select wire:model="homeroom_teacher_id"
                  class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3.5 bg-white">
                  <option value="">- Pilih Tutor Pengampu -</option>
                  @foreach($teachers as $t)
                    <option value="{{ $t->id }}">{{ $t->user->name }} ({{ $t->nip ?? 'Tanpa NIP' }})</option>
                  @endforeach
                </select>
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Tahun Akademik</label>
                <input wire:model="academic_year" type="text" placeholder="cth. 2025/2026"
                  class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3.5">
              </div>
            </div>

            <div class="bg-slate-50 px-6 py-4 flex items-center justify-end gap-3 border-t border-slate-100">
              <button type="button" wire:click="$set('showForm', false)" class="btn-secondary">Batal</button>
              <button type="submit" class="btn-primary">Simpan Kelas</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

  {{-- Modal Konfirmasi Hapus --}}
  @if($showDeleteModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-modal="true">
      <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="$set('showDeleteModal', false)"></div>
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-sm p-6 text-center border border-slate-100">
          <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
            </svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900 mb-1">Hapus Data Kelas?</h3>
          <p class="text-sm text-slate-500 mb-6">Penghapusan kelas akan memengaruhi penempatan siswa pada rombel terkait.</p>
          <div class="flex gap-3">
            <button wire:click="$set('showDeleteModal', false)" class="btn-secondary flex-1">Batal</button>
            <button wire:click="delete" class="btn-danger flex-1">Ya, Hapus</button>
          </div>
        </div>
      </div>
    </div>
  @endif
</div>