<div class="space-y-6">

  {{-- Page Header --}}
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <div class="flex items-center gap-2">
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200/60">
          Monitoring Presensi
        </span>
        <span class="text-xs text-slate-400">•</span>
        <span class="text-xs text-slate-500 font-medium">PKBM Bina Insan Kamil</span>
      </div>
      <h2 class="text-2xl font-black tracking-tight text-slate-900 mt-1">Rekap Presensi Tutor</h2>
      <p class="text-xs text-slate-500 mt-0.5">Pantau absensi tutor berdasarkan rentang tanggal lengkap dengan verifikasi foto wajah selfie dan koordinat titik lokasi GPS.</p>
    </div>
  </div>

  {{-- Filter Rentang Tanggal Toolbar --}}
  <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div class="flex flex-wrap items-center gap-3">
      <div class="flex items-center gap-2 text-slate-700 text-xs font-bold">
        <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        <span>Periode:</span>
      </div>

      <div class="inline-flex rounded-xl bg-slate-100 p-1 border border-slate-200/70 text-xs font-semibold">
        <button type="button" wire:click="setPreset('today')"
          class="px-3.5 py-1.5 rounded-lg transition {{ $datePreset === 'today' ? 'bg-white text-indigo-700 shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900' }}">
          Hari Ini
        </button>
        <button type="button" wire:click="setPreset('last_7_days')"
          class="px-3.5 py-1.5 rounded-lg transition {{ $datePreset === 'last_7_days' ? 'bg-white text-indigo-700 shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900' }}">
          7 Hari
        </button>
        <button type="button" wire:click="setPreset('this_month')"
          class="px-3.5 py-1.5 rounded-lg transition {{ $datePreset === 'this_month' ? 'bg-white text-indigo-700 shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900' }}">
          Bulan Ini
        </button>
      </div>
    </div>

    {{-- Input Dari & Sampai Tanggal --}}
    <div class="flex flex-wrap items-center gap-2">
      <div class="flex items-center gap-2 bg-slate-50 border border-slate-200/80 rounded-xl px-3 py-1.5 text-xs">
        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Dari</span>
        <input type="date" wire:model.live="startDate" class="bg-transparent border-0 p-0 text-xs font-semibold text-slate-800 focus:ring-0 cursor-pointer">
      </div>
      <span class="text-slate-300 font-bold px-0.5">—</span>
      <div class="flex items-center gap-2 bg-slate-50 border border-slate-200/80 rounded-xl px-3 py-1.5 text-xs">
        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Sampai</span>
        <input type="date" wire:model.live="endDate" class="bg-transparent border-0 p-0 text-xs font-semibold text-slate-800 focus:ring-0 cursor-pointer">
      </div>
    </div>
  </div>

  {{-- 4 Stat Cards --}}
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
    @if($stats['is_single_day'])
      <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-xs">
        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Tutor</p>
        <p class="text-2xl font-black text-slate-900 mt-1">{{ $stats['total_teachers'] }}</p>
        <p class="text-[11px] text-slate-500 mt-0.5">Terdaftar</p>
      </div>

      <div class="bg-blue-50/60 border border-blue-100 rounded-2xl p-4 shadow-xs">
        <p class="text-[10px] font-bold uppercase tracking-wider text-blue-800">Sedang Bertugas</p>
        <p class="text-2xl font-black text-blue-700 mt-1">{{ $stats['working_count'] }}</p>
        <p class="text-[11px] text-blue-600 mt-0.5">Belum Pulang</p>
      </div>

      <div class="bg-emerald-50/60 border border-emerald-100 rounded-2xl p-4 shadow-xs">
        <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-800">Sudah Pulang</p>
        <p class="text-2xl font-black text-emerald-700 mt-1">{{ $stats['completed_count'] }}</p>
        <p class="text-[11px] text-emerald-600 mt-0.5">Presensi Lengkap</p>
      </div>

      <div class="bg-slate-100 border border-slate-200 rounded-2xl p-4 shadow-xs">
        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Belum Presensi</p>
        <p class="text-2xl font-black text-slate-700 mt-1">{{ $stats['absent_count'] }}</p>
        <p class="text-[11px] text-slate-500 mt-0.5">Belum Datang</p>
      </div>
    @else
      <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-xs">
        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Rentang Periode</p>
        <p class="text-2xl font-black text-slate-900 mt-1">{{ $stats['day_count'] }} Hari</p>
        <p class="text-[11px] text-slate-500 mt-0.5 truncate">{{ \Carbon\Carbon::parse($stats['start_date'])->translatedFormat('d M') }} – {{ \Carbon\Carbon::parse($stats['end_date'])->translatedFormat('d M Y') }}</p>
      </div>

      <div class="bg-indigo-50/60 border border-indigo-100 rounded-2xl p-4 shadow-xs">
        <p class="text-[10px] font-bold uppercase tracking-wider text-indigo-800">Total Kehadiran</p>
        <p class="text-2xl font-black text-indigo-700 mt-1">{{ $stats['attended_count'] }}</p>
        <p class="text-[11px] text-indigo-600 mt-0.5">Sesi Presensi</p>
      </div>

      <div class="bg-emerald-50/60 border border-emerald-100 rounded-2xl p-4 shadow-xs">
        <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-800">Selesai Pulang</p>
        <p class="text-2xl font-black text-emerald-700 mt-1">{{ $stats['completed_count'] }}</p>
        <p class="text-[11px] text-emerald-600 mt-0.5">Presensi Lengkap</p>
      </div>

      <div class="bg-purple-50/60 border border-purple-100 rounded-2xl p-4 shadow-xs">
        <p class="text-[10px] font-bold uppercase tracking-wider text-purple-800">Tutor Aktif</p>
        <p class="text-2xl font-black text-purple-700 mt-1">{{ $stats['active_teachers'] }} <span class="text-xs font-medium text-slate-400">/ {{ $stats['total_teachers'] }}</span></p>
        <p class="text-[11px] text-purple-600 mt-0.5">Pernah Hadir di Periode</p>
      </div>
    @endif
  </div>

  {{-- Filters & Search --}}
  <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="flex-1 max-w-sm">
        <x-search-input wire:model.live.debounce.300ms="search" placeholder="Cari nama tutor atau NIP..." />
      </div>

      <div class="flex items-center gap-2">
        <select wire:model.live="filterStatus" class="text-xs rounded-xl border-slate-200 bg-slate-50 font-medium py-2 px-3 focus:border-indigo-500 focus:ring-indigo-500">
          <option value="all">Semua Presensi</option>
          <option value="belum_pulang">Sedang Bertugas (Belum Pulang)</option>
          <option value="sudah_pulang">Selesai (Sudah Pulang)</option>
        </select>
      </div>
    </div>

    {{-- Attendance Table --}}
    <div class="overflow-x-auto rounded-2xl border border-slate-200/80">
      <table class="w-full text-left border-collapse text-xs">
        <thead class="bg-slate-50/80 text-slate-600 uppercase tracking-wider text-[10px] font-bold border-b border-slate-200">
          <tr>
            <th class="py-3 px-4">Tanggal</th>
            <th class="py-3 px-4">Tutor / Pendidik</th>
            <th class="py-3 px-4">Status</th>
            <th class="py-3 px-4">Presensi Masuk & Foto</th>
            <th class="py-3 px-4">Presensi Pulang & Foto</th>
            <th class="py-3 px-4">Lokasi & Alamat</th>
            <th class="py-3 px-4">Catatan</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
          @forelse($attendances as $row)
            <tr class="hover:bg-slate-50/60 transition-colors">
              <td class="py-3.5 px-4 whitespace-nowrap">
                <p class="font-bold text-slate-900 text-xs">{{ $row->date->translatedFormat('d M Y') }}</p>
                <p class="text-[10px] text-slate-400 font-medium">{{ $row->date->translatedFormat('l') }}</p>
              </td>

              <td class="py-3.5 px-4 font-semibold text-slate-900 whitespace-nowrap">
                <div class="flex items-center gap-2.5">
                  <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-700 flex items-center justify-center font-bold text-xs border border-indigo-200/60">
                    {{ strtoupper(substr($row->teacher?->user?->name ?? 'T', 0, 1)) }}
                  </div>
                  <div>
                    <p class="font-bold text-slate-900 text-xs leading-tight">{{ $row->teacher?->user?->name ?? '-' }}</p>
                    <p class="text-[10px] text-slate-400 font-mono">{{ $row->teacher?->nip ?? 'NIP: -' }}</p>
                  </div>
                </div>
              </td>

              <td class="py-3.5 px-4 whitespace-nowrap">
                @if($row->check_out_time)
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Selesai (Pulang)</span>
                @else
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">Sedang Bertugas</span>
                @endif
              </td>

              <td class="py-3.5 px-4">
                @if($row->check_in_time)
                  <div class="flex items-center gap-2.5">
                    @if($row->check_in_photo_url)
                      <button type="button" wire:click="viewPhoto('{{ $row->check_in_photo_url }}', 'Foto Masuk: {{ $row->teacher?->user?->name }} ({{ $row->date->format('d/m/Y') }})')"
                        class="shrink-0 group">
                        <img src="{{ $row->check_in_photo_url }}" alt="Selfie Masuk"
                          class="w-10 h-10 rounded-xl object-cover border-2 border-emerald-400 group-hover:scale-105 transition-transform shadow-xs">
                      </button>
                    @endif
                    <div>
                      <p class="font-mono font-bold text-slate-900 text-xs">{{ substr($row->check_in_time, 0, 5) }} WIB</p>
                      @if($row->check_in_lat && $row->check_in_lng)
                        <a href="{{ $row->check_in_maps_url }}" target="_blank" rel="noopener noreferrer"
                          class="inline-flex items-center gap-1 text-[10px] font-semibold text-indigo-600 hover:underline">
                          <svg class="w-3 h-3 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                          <span>Peta GPS</span>
                        </a>
                      @endif
                    </div>
                  </div>
                @else
                  <span class="text-slate-400 text-xs">-</span>
                @endif
              </td>

              <td class="py-3.5 px-4">
                @if($row->check_out_time)
                  <div class="flex items-center gap-2.5">
                    @if($row->check_out_photo_url)
                      <button type="button" wire:click="viewPhoto('{{ $row->check_out_photo_url }}', 'Foto Pulang: {{ $row->teacher?->user?->name }} ({{ $row->date->format('d/m/Y') }})')"
                        class="shrink-0 group">
                        <img src="{{ $row->check_out_photo_url }}" alt="Selfie Pulang"
                          class="w-10 h-10 rounded-xl object-cover border-2 border-indigo-400 group-hover:scale-105 transition-transform shadow-xs">
                      </button>
                    @endif
                    <div>
                      <p class="font-mono font-bold text-slate-900 text-xs">{{ substr($row->check_out_time, 0, 5) }} WIB</p>
                      @if($row->check_out_lat && $row->check_out_lng)
                        <a href="{{ $row->check_out_maps_url }}" target="_blank" rel="noopener noreferrer"
                          class="inline-flex items-center gap-1 text-[10px] font-semibold text-indigo-600 hover:underline">
                          <svg class="w-3 h-3 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                          <span>Peta GPS</span>
                        </a>
                      @endif
                    </div>
                  </div>
                @else
                  <span class="text-slate-400 text-xs">Belum Pulang</span>
                @endif
              </td>

              <td class="py-3.5 px-4 max-w-xs text-xs text-slate-600">
                <p class="truncate font-medium">{{ $row->check_in_address ?? '-' }}</p>
                @if($row->check_in_lat && $row->check_in_lng)
                  <p class="text-[10px] text-slate-400 font-mono">{{ number_format($row->check_in_lat, 5) }}, {{ number_format($row->check_in_lng, 5) }}</p>
                @endif
              </td>

              <td class="py-3.5 px-4 text-xs text-slate-500 max-w-xs truncate">
                {{ $row->notes ?: '-' }}
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="py-12 text-center text-slate-400">
                @if($stats['is_single_day'])
                  Belum ada data presensi tutor yang tercatat pada tanggal {{ \Carbon\Carbon::parse($stats['start_date'])->translatedFormat('d F Y') }}.
                @else
                  Belum ada data presensi tutor yang tercatat pada rentang {{ \Carbon\Carbon::parse($stats['start_date'])->translatedFormat('d F Y') }} sampai {{ \Carbon\Carbon::parse($stats['end_date'])->translatedFormat('d F Y') }}.
                @endif
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div>
      {{ $attendances->links() }}
    </div>
  </div>

  {{-- ===== MODAL LIGHTBOX FOTO ===== --}}
  @if($showPhotoModal)
    <div class="fixed inset-0 z-50 overflow-y-auto">
      <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity" wire:click="closePhotoModal"></div>
      <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative max-w-lg w-full bg-white rounded-3xl p-5 shadow-2xl">
          <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3">
            <h4 class="text-sm font-bold text-slate-800">{{ $previewPhotoTitle }}</h4>
            <button type="button" wire:click="closePhotoModal" class="p-1 rounded-lg text-slate-400 hover:text-slate-700">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
          </div>
          <div class="rounded-2xl overflow-hidden bg-slate-100">
            <img src="{{ $previewPhotoUrl }}" alt="Foto Selfie" class="w-full max-h-[70vh] object-contain mx-auto">
          </div>
        </div>
      </div>
    </div>
  @endif

</div>
