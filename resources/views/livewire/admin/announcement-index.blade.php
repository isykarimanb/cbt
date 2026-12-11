<div>
  {{-- Header --}}
  <x-page-header title="Pengumuman" description="Buat dan publikasikan informasi resmi sekolah untuk siswa, tutor, atau seluruh pengguna.">
    <button wire:click="create" class="btn-primary">
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
      </svg>
      Tambah Pengumuman
    </button>
  </x-page-header>

  {{-- Table Card --}}
  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-slate-200/80">
        <thead class="bg-slate-50">
          <tr>
            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Judul Pengumuman</th>
            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Sasaran</th>
            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Status Publikasi</th>
            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Tanggal Dibuat</th>
            <th class="px-6 py-3.5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 bg-white">
          @forelse($announcements as $a)
            <tr class="hover:bg-slate-50/60 transition">
              <td class="px-6 py-4">
                <p class="text-sm font-bold text-slate-900 line-clamp-1">{{ $a->title }}</p>
                <p class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ Str::limit(strip_tags($a->content), 80) }}</p>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                @if($a->target === 'all')
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200/60">Semua Warga</span>
                @elseif($a->target === 'teacher')
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/60">Khusus Tutor</span>
                @else
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/60">Khusus Siswa</span>
                @endif
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <x-status-badge :status="$a->is_published ? 'published' : 'draft'" />
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-500 font-medium">
                {{ $a->created_at->translatedFormat('d F Y, H.i') }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                <div class="inline-flex items-center gap-2">
                  <button wire:click="edit({{ $a->id }})"
                    class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-100 hover:bg-indigo-100 transition">
                    Ubah
                  </button>
                  <button wire:click="confirmDelete({{ $a->id }})"
                    class="text-xs font-semibold text-rose-600 hover:text-rose-800 bg-rose-50 px-2.5 py-1 rounded-lg border border-rose-100 hover:bg-rose-100 transition">
                    Hapus
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-6 py-12 text-center">
                <x-empty-state 
                  title="Belum ada pengumuman" 
                  description="Buat pengumuman penting untuk menginformasikan kegiatan sekolah kepada tutor dan siswa.">
                  <button wire:click="create" class="btn-primary mt-2">
                    + Tambah Pengumuman Baru
                  </button>
                </x-empty-state>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($announcements->hasPages())
      <div class="px-6 py-3 border-t border-slate-100">{{ $announcements->links() }}</div>
    @endif
  </div>

  {{-- Modal Form Tambah / Ubah Pengumuman --}}
  @if($showForm)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-modal="true">
      <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="$set('showForm', false)"></div>
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-100">
          <form wire:submit="save">
            <div class="px-6 pt-6 pb-4 border-b border-slate-100">
              <h3 class="text-lg font-bold text-slate-900">{{ $editingId ? 'Ubah Pengumuman' : 'Tambah Pengumuman Baru' }}</h3>
              <p class="text-xs text-slate-500 mt-0.5">Tulis pesan pengumuman dan tentukan target audiens penerima.</p>
            </div>
            
            <div class="p-6 space-y-4">
              <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Judul Pengumuman</label>
                <input wire:model="title" type="text" placeholder="cth. Jadwal Ujian Akhir Semester Genap"
                  class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3.5">
                @error('title') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Isi Pengumuman</label>
                <textarea wire:model="content" rows="4" placeholder="Tuliskan isi pengumuman lengkap di sini..."
                  class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3.5"></textarea>
                @error('content') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                <div>
                  <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Sasaran Pengumuman</label>
                  <select wire:model="target"
                    class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3.5 bg-white">
                    <option value="all">Semua Pengguna</option>
                    <option value="teacher">Khusus Tutor</option>
                    <option value="student">Khusus Siswa</option>
                  </select>
                </div>
                <div class="sm:pt-5">
                  <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input wire:model="is_published" type="checkbox"
                      class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                    <span class="text-xs font-medium text-slate-700">Terbitkan langsung</span>
                  </label>
                </div>
              </div>
            </div>

            <div class="bg-slate-50 px-6 py-4 flex items-center justify-end gap-3 border-t border-slate-100">
              <button type="button" wire:click="$set('showForm', false)" class="btn-secondary">Batal</button>
              <button type="submit" class="btn-primary">Simpan Pengumuman</button>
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
          <h3 class="text-lg font-bold text-slate-900 mb-1">Hapus Pengumuman?</h3>
          <p class="text-sm text-slate-500 mb-6">Pengumuman ini tidak akan lagi tampil pada dashboard siswa maupun tutor.</p>
          <div class="flex gap-3">
            <button wire:click="$set('showDeleteModal', false)" class="btn-secondary flex-1">Batal</button>
            <button wire:click="delete" class="btn-danger flex-1">Ya, Hapus</button>
          </div>
        </div>
      </div>
    </div>
  @endif
</div>