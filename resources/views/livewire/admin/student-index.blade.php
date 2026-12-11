<div>
  {{-- Header --}}
  <x-page-header title="Manajemen Siswa & Warga Belajar" description="Kelola data warga belajar, rombel kelas, dan akses akun masuk ke sistem PKBM Bina Insan Kamil.">
    <div class="flex items-center gap-2.5">
      <button wire:click="$set('showImport', true)" class="btn-secondary">
        <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
        </svg>
        Impor Excel
      </button>
      <button wire:click="create" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Tambah Siswa
      </button>
    </div>
  </x-page-header>

  {{-- Search & Filter Controls --}}
  <div class="mb-5 flex flex-col sm:flex-row items-center justify-between gap-3">
    <div class="flex flex-1 flex-col sm:flex-row items-center gap-3 w-full">
      <x-search-input wire:model.live.debounce.300ms="search" placeholder="Cari nama siswa atau NIS..." />
      <div class="w-full sm:w-56">
        <select wire:model.live="filterClassroom"
          class="block w-full rounded-xl border-slate-200 bg-white py-2 px-3 text-sm text-slate-800 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
          <option value="">Semua Kelas</option>
          @foreach($classrooms as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
          @endforeach
        </select>
      </div>
    </div>
    <span class="text-xs text-slate-500 font-medium whitespace-nowrap">{{ $students->total() }} Siswa Terdaftar</span>
  </div>

  {{-- Table Card --}}
  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-slate-200/80">
        <thead class="bg-slate-50">
          <tr>
            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Nama Lengkap</th>
            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">NIS</th>
            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Kelas</th>
            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">JK</th>
            <th class="px-6 py-3.5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 bg-white">
          @forelse($students as $student)
            <tr class="hover:bg-slate-50/60 transition">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center gap-3">
                  <div class="flex items-center justify-center w-8 h-8 rounded-xl bg-indigo-50 text-indigo-700 font-bold text-xs border border-indigo-100">
                    {{ strtoupper(substr($student->user->name, 0, 1)) }}
                  </div>
                  <div>
                    <p class="text-sm font-semibold text-slate-900">{{ $student->user->name }}</p>
                    <p class="text-xs text-slate-500">{{ $student->user->email }}</p>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 font-mono">{{ $student->nis }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                @if($student->classroom)
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200/60">
                    {{ $student->classroom->name }}
                  </span>
                @else
                  <span class="text-xs text-slate-400 italic">Belum ada kelas</span>
                @endif
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-600">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md {{ $student->gender === 'L' ? 'bg-blue-50 text-blue-700' : 'bg-pink-50 text-pink-700' }} text-xs font-bold">
                  {{ $student->gender }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                <div class="inline-flex items-center gap-2">
                  <a href="/admin/impersonate/{{ $student->user_id }}" 
                    class="inline-flex items-center gap-1 text-xs font-semibold text-amber-600 hover:text-amber-700 bg-amber-50 px-2 py-1 rounded-lg border border-amber-200/60 hover:bg-amber-100/60 transition"
                    title="Masuk sebagai siswa ini">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                    Login
                  </a>
                  <button wire:click="edit({{ $student->id }})"
                    class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-100 hover:bg-indigo-100 transition">
                    Ubah
                  </button>
                  <button wire:click="confirmDelete({{ $student->id }})"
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
                  title="Belum ada data siswa" 
                  description="Silakan tambahkan data siswa atau lakukan impor dari berkas Excel.">
                  <div class="flex items-center justify-center gap-3 mt-3">
                    <button wire:click="$set('showImport', true)" class="btn-secondary">
                      Impor Excel
                    </button>
                    <button wire:click="create" class="btn-primary">
                      + Tambah Siswa
                    </button>
                  </div>
                </x-empty-state>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($students->hasPages())
      <div class="px-6 py-3 border-t border-slate-100">{{ $students->links() }}</div>
    @endif
  </div>

  {{-- Modal Form Tambah / Ubah Siswa --}}
  @if($showForm)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-modal="true">
      <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="$set('showForm', false)"></div>
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-100">
          <form wire:submit="save">
            <div class="px-6 pt-6 pb-4 border-b border-slate-100">
              <h3 class="text-lg font-bold text-slate-900">{{ $editingId ? 'Ubah Data Siswa' : 'Tambah Siswa Baru' }}</h3>
              <p class="text-xs text-slate-500 mt-0.5">Isi rincian informasi data siswa dan akun portal.</p>
            </div>
            
            <div class="p-6 space-y-4">
              <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                <input wire:model="name" type="text" placeholder="cth. Andi Pratama"
                  class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3.5">
                @error('name') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">NIS</label>
                  <input wire:model="nis" type="text" placeholder="Nomor Induk Siswa"
                    class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3.5 font-mono">
                  @error('nis') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">NISN</label>
                  <input wire:model="nisn" type="text" placeholder="NISN Nasional"
                    class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3.5 font-mono">
                  @error('nisn') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Email</label>
                <input wire:model="email" type="email" placeholder="nama@isykariman.id"
                  class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3.5">
                @error('email') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Kelas</label>
                  <select wire:model="classroom_id"
                    class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3.5 bg-white">
                    <option value="">Pilih Kelas</option>
                    @foreach($classrooms as $c)
                      <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                  </select>
                  @error('classroom_id') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Jenis Kelamin</label>
                  <select wire:model="gender"
                    class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3.5 bg-white">
                    <option value="L">Laki-laki (L)</option>
                    <option value="P">Perempuan (P)</option>
                  </select>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal Lahir</label>
                  <input wire:model="birth_date" type="date"
                    class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3.5">
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                    Kata Sandi {{ $editingId ? '(opsional)' : '' }}
                  </label>
                  <input wire:model="password" type="password" placeholder="Minimal 8 karakter"
                    class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3.5">
                  @error('password') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
                </div>
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Tempat Tinggal</label>
                <textarea wire:model="address" rows="2" placeholder="Alamat lengkap domisili siswa"
                  class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 py-2.5 px-3.5"></textarea>
              </div>
            </div>

            <div class="bg-slate-50 px-6 py-4 flex items-center justify-end gap-3 border-t border-slate-100">
              <button type="button" wire:click="$set('showForm', false)" class="btn-secondary">Batal</button>
              <button type="submit" class="btn-primary">Simpan Siswa</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

  {{-- Modal Impor Excel --}}
  @if($showImport)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-modal="true">
      <div class="flex min-h-full items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" wire:click="$set('showImport', false)"></div>
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:w-full sm:max-w-md border border-slate-100">
          <form wire:submit="importExcel">
            <div class="px-6 pt-6 pb-4 border-b border-slate-100">
              <h3 class="text-lg font-bold text-slate-900">Impor Siswa dari Excel</h3>
              <p class="text-xs text-slate-500 mt-0.5">Unggah berkas spreadsheet untuk menambahkan banyak siswa sekaligus.</p>
            </div>

            <div class="p-6 space-y-4">
              <div class="bg-indigo-50/70 border border-indigo-100 rounded-xl p-3.5 text-xs text-indigo-900">
                <p class="font-bold mb-1">Format kolom yang didukung:</p>
                <p class="text-slate-600 font-mono text-[11px]">nama, email, nis, nisn, kelas, gender (L/P), tanggal_lahir, alamat, password</p>
                <p class="mt-2 text-indigo-700 font-semibold">* Kolom wajib: nama, email, nis, kelas</p>
              </div>

              <div>
                <a href="/samples/import_siswa_sample.csv" download
                  class="inline-flex items-center gap-2 text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-xl px-3 py-2 transition w-full justify-center">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                  </svg>
                  Unduh Contoh Berkas (.csv)
                </a>
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Berkas Spreadsheet (.xlsx, .xls, .csv)</label>
                <input wire:model="importFile" type="file" accept=".xlsx,.xls,.csv"
                  class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer border border-slate-200 rounded-xl">
                @error('importFile')<span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span>@enderror
              </div>

              <div wire:loading wire:target="importFile" class="text-xs text-indigo-600 font-medium flex items-center gap-2">
                <svg class="animate-spin h-3.5 w-3.5" viewBox="0 0 24 24" fill="none">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
                Mengunggah berkas...
              </div>
            </div>

            <div class="bg-slate-50 px-6 py-4 flex items-center justify-end gap-3 border-t border-slate-100">
              <button type="button" wire:click="$set('showImport', false)" class="btn-secondary">Batal</button>
              <button type="submit" wire:loading.attr="disabled" wire:target="importExcel" class="btn-primary">
                <span wire:loading.remove wire:target="importExcel">Mulai Impor</span>
                <span wire:loading wire:target="importExcel" class="flex items-center gap-1.5">
                  <svg class="animate-spin h-3.5 w-3.5" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                  </svg>
                  Mengimpor Data...
                </span>
              </button>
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
          <h3 class="text-lg font-bold text-slate-900 mb-1">Hapus Data Siswa?</h3>
          <p class="text-sm text-slate-500 mb-6">Data siswa, riwayat nilai, dan pengerjaan ujian akan terhapus secara permanen.</p>
          <div class="flex gap-3">
            <button wire:click="$set('showDeleteModal', false)" class="btn-secondary flex-1">Batal</button>
            <button wire:click="delete" class="btn-danger flex-1">Ya, Hapus</button>
          </div>
        </div>
      </div>
    </div>
  @endif
</div>