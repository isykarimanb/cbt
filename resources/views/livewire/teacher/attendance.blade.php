<div x-data="{
    serverTimeOffset: 0,
    nowTime: '',
    nowDate: '{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}',
    syncServerTime() {
        const start = Date.now();
        fetch('{{ route('api.server-time') }}')
            .then(res => res.json())
            .then(data => {
                const end = Date.now();
                const latency = Math.round((end - start) / 2);
                this.serverTimeOffset = (data.timestamp + latency) - Date.now();
                if (data.date) this.nowDate = data.date;
                this.updateClock();
            })
            .catch(() => {
                this.updateClock();
            });
    },
    updateClock() {
        const syncedMs = Date.now() + (this.serverTimeOffset || 0);
        const d = new Date(syncedMs);
        this.nowTime = d.toLocaleTimeString('id-ID', {
            timeZone: 'Asia/Jakarta',
            hour12: false,
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        }) + ' WIB';
    }
}" x-init="syncServerTime(); setInterval(() => updateClock(), 1000); setInterval(() => syncServerTime(), 60000)" class="space-y-6">

  {{-- Header --}}
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <div class="flex items-center gap-2">
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200/60">
          Presensi & Kehadiran
        </span>
        <span class="text-xs text-slate-400">•</span>
        <span class="text-xs text-slate-500 font-medium">PKBM Bina Insan Kamil</span>
      </div>
      <h2 class="text-2xl font-black tracking-tight text-slate-900 mt-1">Presensi Mandiri Tutor</h2>
      <p class="text-xs text-slate-500 mt-0.5">Catat kehadiran mengajar dengan verifikasi foto wajah selfie dan koordinat lokasi GPS secara real-time.</p>
    </div>

    <div class="flex items-center gap-3">
      <div class="text-right">
        <p class="text-xs font-bold text-slate-700" x-text="nowDate"></p>
        <p class="text-lg font-mono font-black text-indigo-600" x-text="nowTime"></p>
      </div>
    </div>
  </div>

  {{-- Flash Message --}}
  @if (session()->has('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-3 shadow-xs">
      <div class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
      </div>
      <div class="flex-1">{{ session('success') }}</div>
    </div>
  @endif

  @if (session()->has('error'))
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-3 shadow-xs">
      <div class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
      </div>
      <div class="flex-1">{{ session('error') }}</div>
    </div>
  @endif

  {{-- ===== SECTION 1: KARTU PRESENSI HARI INI ===== --}}
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    {{-- Card Status Hari Ini --}}
    <div class="lg:col-span-2 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs relative overflow-hidden">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
        <div>
          <h3 class="text-base font-bold text-slate-900">Status Kehadiran Hari Ini</h3>
          <p class="text-xs text-slate-500">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
        </div>
        
        @if(!$todayAttendance)
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
            <span class="w-2 h-2 rounded-full bg-slate-400"></span> Belum Presensi
          </span>
        @else
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Hadir
          </span>
        @endif
      </div>

      {{-- Dual Status Box: Masuk & Pulang --}}
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        {{-- Box Check-In --}}
        <div class="rounded-2xl border {{ $todayAttendance ? 'border-emerald-200/80 bg-emerald-50/30' : 'border-dashed border-slate-200 bg-slate-50/50' }} p-4">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
              <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
              </svg>
              Presensi Masuk
            </span>
            @if($todayAttendance)
              <span class="text-xs font-mono font-black text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-lg">
                {{ substr($todayAttendance->check_in_time, 0, 5) }} WIB
              </span>
            @else
              <span class="text-[11px] text-slate-400">Menunggu presensi</span>
            @endif
          </div>

          @if($todayAttendance)
            <div class="flex items-center gap-3">
              @if($todayAttendance->check_in_photo_url)
                <button type="button" wire:click="viewPhoto('{{ $todayAttendance->check_in_photo_url }}', 'Foto Selfie Presensi Masuk ({{ $todayAttendance->date->format('d/m/Y') }})')"
                  class="relative group shrink-0">
                  <img src="{{ $todayAttendance->check_in_photo_url }}" alt="Selfie Masuk"
                    class="w-14 h-14 rounded-xl object-cover border-2 border-emerald-400 shadow-xs group-hover:scale-105 transition-transform">
                  <div class="absolute inset-0 bg-slate-900/40 rounded-xl opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" /></svg>
                  </div>
                </button>
              @else
                <div class="w-14 h-14 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 text-xs font-bold shrink-0">
                  —
                </div>
              @endif

              <div class="min-w-0 flex-1 space-y-1">
                <p class="text-xs font-bold text-slate-800 truncate">
                  {{ $todayAttendance->check_in_address ?? 'Presensi Masuk Berhasil' }}
                </p>
                @if($todayAttendance->check_in_lat && $todayAttendance->check_in_lng)
                  <a href="{{ $todayAttendance->check_in_maps_url }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-1 text-[11px] font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                    <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    <span>{{ number_format($todayAttendance->check_in_lat, 5) }}, {{ number_format($todayAttendance->check_in_lng, 5) }} (Buka Peta)</span>
                  </a>
                @endif
              </div>
            </div>
          @else
            <div class="py-3 text-center">
              <p class="text-xs text-slate-400">Anda belum mengambil presensi masuk.</p>
            </div>
          @endif
        </div>

        {{-- Box Check-Out --}}
        <div class="rounded-2xl border {{ ($todayAttendance && $todayAttendance->check_out_time) ? 'border-indigo-200/80 bg-indigo-50/30' : 'border-dashed border-slate-200 bg-slate-50/50' }} p-4">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
              <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
              </svg>
              Presensi Pulang
            </span>
            @if($todayAttendance && $todayAttendance->check_out_time)
              <span class="text-xs font-mono font-black text-indigo-700 bg-indigo-100 px-2 py-0.5 rounded-lg">
                {{ substr($todayAttendance->check_out_time, 0, 5) }} WIB
              </span>
            @else
              <span class="text-[11px] text-slate-400">Waktu: > 14:00 WIB</span>
            @endif
          </div>

          @if($todayAttendance && $todayAttendance->check_out_time)
            <div class="flex items-center gap-3">
              @if($todayAttendance->check_out_photo_url)
                <button type="button" wire:click="viewPhoto('{{ $todayAttendance->check_out_photo_url }}', 'Foto Selfie Presensi Pulang ({{ $todayAttendance->date->format('d/m/Y') }})')"
                  class="relative group shrink-0">
                  <img src="{{ $todayAttendance->check_out_photo_url }}" alt="Selfie Pulang"
                    class="w-14 h-14 rounded-xl object-cover border-2 border-indigo-400 shadow-xs group-hover:scale-105 transition-transform">
                  <div class="absolute inset-0 bg-slate-900/40 rounded-xl opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" /></svg>
                  </div>
                </button>
              @endif

              <div class="min-w-0 flex-1 space-y-1">
                <p class="text-xs font-bold text-slate-800 truncate">
                  {{ $todayAttendance->check_out_address ?? 'Presensi Pulang Berhasil' }}
                </p>
                @if($todayAttendance->check_out_lat && $todayAttendance->check_out_lng)
                  <a href="{{ $todayAttendance->check_out_maps_url }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-1 text-[11px] font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                    <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    <span>{{ number_format($todayAttendance->check_out_lat, 5) }}, {{ number_format($todayAttendance->check_out_lng, 5) }} (Buka Peta)</span>
                  </a>
                @endif
              </div>
            </div>
          @else
            <div class="py-3 text-center">
              <p class="text-xs text-slate-400">
                {{ $todayAttendance ? 'Belum mengambil presensi pulang.' : 'Menunggu presensi masuk.' }}
              </p>
            </div>
          @endif
        </div>
      </div>

      {{-- Action Buttons --}}
      <div class="flex flex-wrap items-center gap-3 pt-3 border-t border-slate-100">
        @if(!$todayAttendance)
          <button type="button" wire:click="openCheckIn"
            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-xs font-bold hover:bg-indigo-700 shadow-md shadow-indigo-200 transition-all hover:scale-[1.02]">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" />
            </svg>
            Ambil Presensi Masuk (Check-In)
          </button>
        @elseif(!$todayAttendance->check_out_time)
          <button type="button" wire:click="openCheckOut"
            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 shadow-md shadow-emerald-200 transition-all hover:scale-[1.02]">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
            </svg>
            Ambil Presensi Pulang (Check-Out)
          </button>
        @else
          <div class="flex items-center gap-2 text-xs font-bold text-emerald-700 bg-emerald-50 px-3 py-2 rounded-xl border border-emerald-200">
            <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            Presensi Anda hari ini telah lengkap (Masuk & Pulang).
          </div>
        @endif
      </div>
    </div>

    {{-- Card Ringkasan Ketentuan Presensi --}}
    <div class="bg-gradient-to-br from-indigo-900 to-slate-900 text-white rounded-3xl p-6 shadow-sm flex flex-col justify-between">
      <div>
        <div class="flex items-center gap-2 text-indigo-300 text-xs font-bold mb-3">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
          </svg>
          Protokol Presensi PKBM
        </div>
        <h4 class="text-base font-black mb-2">Panduan Tutor</h4>
        <ul class="text-xs text-slate-300 space-y-2 leading-relaxed">
          <li class="flex items-start gap-2">
            <span class="text-indigo-400 font-bold">•</span>
            <span><strong>Jam Presensi:</strong> Lakukan presensi masuk saat tiba di lokasi kampus dan presensi pulang saat selesai bertugas.</span>
          </li>
          <li class="flex items-start gap-2">
            <span class="text-indigo-400 font-bold">•</span>
            <span><strong>Verifikasi Foto:</strong> Pastikan wajah terlihat jelas tanpa masker dan berada di area berpenerangan cukup.</span>
          </li>
          <li class="flex items-start gap-2">
            <span class="text-indigo-400 font-bold">•</span>
            <span><strong>Akses GPS:</strong> Aktifkan layanan lokasi pada peramban Anda untuk mencatat koordinat titik presensi.</span>
          </li>
        </ul>
      </div>

      <div class="mt-6 pt-4 border-t border-slate-800 text-[11px] text-slate-400 flex items-center justify-between">
        <span>Tutor: {{ $teacher?->user?->name }}</span>
        <span class="font-mono text-indigo-300">{{ $teacher?->nip ?? '-' }}</span>
      </div>
    </div>
  </div>

  {{-- ===== SECTION 2: STATISTIK BULANAN & RIWAYAT ===== --}}
  <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h3 class="text-lg font-bold text-slate-900">Riwayat Presensi</h3>
        <p class="text-xs text-slate-500">Daftar rekaman kehadiran dan verifikasi lokasi Anda.</p>
      </div>

      {{-- Month & Year Filter --}}
      <div class="flex items-center gap-2">
        <select wire:model.live="filterMonth" class="text-xs rounded-xl border-slate-200 bg-slate-50 font-medium py-2 px-3 focus:border-indigo-500 focus:ring-indigo-500">
          @for($m = 1; $m <= 12; $m++)
            <option value="{{ $m }}">{{ \Carbon\Carbon::create(2026, $m, 1)->translatedFormat('F') }}</option>
          @endfor
        </select>

        <select wire:model.live="filterYear" class="text-xs rounded-xl border-slate-200 bg-slate-50 font-medium py-2 px-3 focus:border-indigo-500 focus:ring-indigo-500">
          <option value="2025">2025</option>
          <option value="2026">2026</option>
          <option value="2027">2027</option>
        </select>
      </div>
    </div>

    {{-- Stat Badge --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <div class="bg-emerald-50/60 border border-emerald-100 rounded-2xl p-3.5 flex items-center justify-between">
        <div>
          <p class="text-[11px] font-bold text-emerald-800 uppercase tracking-wider">Total Hadir</p>
          <p class="text-xl font-black text-emerald-700 mt-0.5">{{ $stats['total_hadir'] }} Hari</p>
        </div>
        <div class="w-9 h-9 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center font-bold">✓</div>
      </div>
    </div>

    {{-- Attendance Table --}}
    <div class="overflow-x-auto rounded-2xl border border-slate-200/80">
      <table class="w-full text-left border-collapse text-xs">
        <thead class="bg-slate-50/80 text-slate-600 uppercase tracking-wider text-[10px] font-bold border-b border-slate-200">
          <tr>
            <th class="py-3 px-4">Tanggal</th>
            <th class="py-3 px-4">Status</th>
            <th class="py-3 px-4">Presensi Masuk</th>
            <th class="py-3 px-4">Presensi Pulang</th>
            <th class="py-3 px-4">Catatan</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
          @forelse($attendances as $row)
            <tr class="hover:bg-slate-50/60 transition-colors">
              <td class="py-3.5 px-4 font-semibold text-slate-800 whitespace-nowrap">
                {{ $row->date->translatedFormat('d M Y') }}
                <span class="block text-[10px] font-normal text-slate-400">{{ $row->date->translatedFormat('l') }}</span>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Hadir</span>
              </td>
              <td class="py-3.5 px-4">
                @if($row->check_in_time)
                  <div class="flex items-center gap-2.5">
                    @if($row->check_in_photo_url)
                      <button type="button" wire:click="viewPhoto('{{ $row->check_in_photo_url }}', 'Foto Masuk - {{ $row->date->translatedFormat('d M Y') }}')"
                        class="shrink-0 group">
                        <img src="{{ $row->check_in_photo_url }}" alt="Selfie" class="w-9 h-9 rounded-lg object-cover border border-slate-200 group-hover:scale-110 transition-transform shadow-2xs">
                      </button>
                    @endif
                    <div>
                      <p class="font-mono font-bold text-slate-900 text-xs">{{ substr($row->check_in_time, 0, 5) }} WIB</p>
                      @if($row->check_in_lat && $row->check_in_lng)
                        <a href="{{ $row->check_in_maps_url }}" target="_blank" rel="noopener noreferrer"
                          class="inline-flex items-center gap-1 text-[10px] text-indigo-600 hover:underline">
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
                      <button type="button" wire:click="viewPhoto('{{ $row->check_out_photo_url }}', 'Foto Pulang - {{ $row->date->translatedFormat('d M Y') }}')"
                        class="shrink-0 group">
                        <img src="{{ $row->check_out_photo_url }}" alt="Selfie" class="w-9 h-9 rounded-lg object-cover border border-slate-200 group-hover:scale-110 transition-transform shadow-2xs">
                      </button>
                    @endif
                    <div>
                      <p class="font-mono font-bold text-slate-900 text-xs">{{ substr($row->check_out_time, 0, 5) }} WIB</p>
                      @if($row->check_out_lat && $row->check_out_lng)
                        <a href="{{ $row->check_out_maps_url }}" target="_blank" rel="noopener noreferrer"
                          class="inline-flex items-center gap-1 text-[10px] text-indigo-600 hover:underline">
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
              <td class="py-3.5 px-4 text-xs text-slate-600 max-w-xs truncate">
                {{ $row->notes ?: '-' }}
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-10 text-center text-slate-400">
                Belum ada data presensi pada bulan yang dipilih.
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

  {{-- ===== MODAL PRESENSI (KAMERA & GPS) ===== --}}
  @if($showModal)
    <div x-data="attendanceModal()" x-init="initComponent()" class="fixed inset-0 z-50 overflow-y-auto">
      {{-- Backdrop --}}
      <div class="fixed inset-0 bg-slate-900/70 backdrop-blur-xs transition-opacity" @click="$wire.closeModal()"></div>

      <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl p-6 sm:p-7 border border-slate-100 transition-all">
          
          {{-- Modal Header --}}
          <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
            <div>
              <h3 class="text-lg font-black text-slate-900">
                @if($modalMode === 'check_in')
                  Presensi Masuk Tutor
                @else
                  Presensi Pulang Tutor
                @endif
              </h3>
              <p class="text-xs text-slate-500 mt-0.5">
                <span x-text="nowDate"></span> • <span x-text="nowTime" class="font-mono font-bold text-indigo-600"></span>
              </p>
            </div>
            <button type="button" wire:click="closeModal" class="p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
          </div>

          {{-- FORM CONTENT: Kamera & Lokasi GPS --}}
          <div class="space-y-4">
              {{-- 1. Deteksi Geolokasi GPS --}}
              <div class="p-3.5 rounded-2xl border transition-all text-xs"
                :class="gpsStatus === 'success' ? 'bg-emerald-50/50 border-emerald-200' : (gpsStatus === 'loading' ? 'bg-indigo-50/50 border-indigo-200' : 'bg-rose-50/50 border-rose-200')">
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-2">
                    <template x-if="gpsStatus === 'loading'">
                      <svg class="animate-spin w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                    </template>
                    <template x-if="gpsStatus === 'success'">
                      <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                    </template>
                    <template x-if="gpsStatus === 'error'">
                      <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>
                    </template>
                    <span class="font-bold text-slate-800" x-text="gpsMessage"></span>
                  </div>

                  <button type="button" @click="detectLocation()" class="text-[11px] font-bold text-indigo-600 hover:text-indigo-800 hover:underline">
                    Perbarui GPS
                  </button>
                </div>

                <template x-if="latitude && longitude">
                  <div class="mt-2 pt-2 border-t border-slate-200/60 flex items-center justify-between text-[11px] text-slate-600">
                    <span>Koordinat: <strong class="font-mono" x-text="latitude.toFixed(6) + ', ' + longitude.toFixed(6)"></strong></span>
                    <span class="text-emerald-700 font-semibold" x-text="'Akurasi: ±' + Math.round(accuracy) + ' m'"></span>
                  </div>
                </template>
              </div>
              @error('location') <span class="text-[11px] text-rose-600 font-semibold block">{{ $message }}</span> @enderror

              {{-- 2. Kamera Selfie Live --}}
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Wajah Selfie *</label>
                
                {{-- Video Container --}}
                <div class="relative bg-slate-900 rounded-2xl overflow-hidden aspect-4/3 flex items-center justify-center border border-slate-800 shadow-inner">
                  {{-- Video Stream --}}
                  <video x-ref="video" autoplay playsinline class="w-full h-full object-cover" :class="photoCaptured ? 'hidden' : 'block'"></video>

                  {{-- Captured Photo Preview --}}
                  <img x-show="photoCaptured" :src="photoPreview" alt="Hasil Foto Selfie" class="w-full h-full object-cover">

                  {{-- Canvas element (hidden) --}}
                  <canvas x-ref="canvas" class="hidden"></canvas>

                  {{-- Face Oval Guideline Overlay (when camera is streaming) --}}
                  <div x-show="!photoCaptured && cameraActive" class="absolute inset-0 pointer-events-none flex items-center justify-center">
                    <div class="w-48 h-60 border-2 border-dashed border-white/60 rounded-[50%] flex items-center justify-center">
                      <span class="text-[10px] text-white/80 font-bold bg-slate-900/60 px-2.5 py-1 rounded-full backdrop-blur-xs">
                        Posisikan Wajah Di Sini
                      </span>
                    </div>
                  </div>

                  {{-- Camera Loading / Fallback State --}}
                  <div x-show="!cameraActive && !photoCaptured" class="text-center p-4">
                    <svg class="w-10 h-10 text-slate-500 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                    </svg>
                    <p class="text-xs text-slate-300 mb-3" x-text="cameraError || 'Kamera belum aktif.'"></p>
                    <button type="button" @click="startCamera()" class="px-3.5 py-1.5 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700 transition">
                      Aktifkan Kamera
                    </button>
                  </div>
                </div>

                {{-- Camera Action Controls --}}
                <div class="mt-3 flex items-center justify-between gap-2">
                  <div>
                    <template x-if="!photoCaptured && cameraActive">
                      <button type="button" @click="takePhoto()"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700 shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /></svg>
                        Ambil Foto
                      </button>
                    </template>

                    <template x-if="photoCaptured">
                      <button type="button" @click="retakePhoto()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-100 text-slate-700 rounded-xl text-xs font-bold hover:bg-slate-200 transition">
                        <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                        Foto Ulang
                      </button>
                    </template>
                  </div>

                  {{-- Upload File Alternative / Fallback --}}
                  <label class="cursor-pointer text-[11px] font-semibold text-slate-500 hover:text-indigo-600 transition flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                    <span>Gunakan File Galeri / HP</span>
                    <input type="file" wire:model="photoFile" accept="image/*" capture="user" class="hidden" @change="onFileChosen($event)">
                  </label>
                </div>
                @error('photo') <span class="text-[11px] text-rose-600 font-semibold block mt-1">{{ $message }}</span> @enderror
              </div>

              {{-- Notes Field --}}
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                <input type="text" wire:model="notes" placeholder="Contoh: Mengajar Matematika Paket C, Ruang Lab..."
                  class="w-full text-xs rounded-xl border-slate-200 bg-slate-50 focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
              </div>
            </div>

          {{-- Modal Footer --}}
          <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
            <button type="button" wire:click="closeModal" class="btn-secondary text-xs">
              Batal
            </button>

            <button type="button" wire:click="saveAttendance" wire:loading.attr="disabled"
              class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-xs font-bold hover:bg-indigo-700 shadow-md shadow-indigo-200 transition disabled:opacity-50">
              <span wire:loading.remove>
                @if($modalMode === 'check_in')
                  Konfirmasi Presensi Masuk
                @else
                  Konfirmasi Presensi Pulang
                @endif
              </span>
              <span wire:loading class="flex items-center gap-1.5">
                <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                Menyimpan...
              </span>
            </button>
          </div>

        </div>
      </div>
    </div>
  @endif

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

<script>
function attendanceModal() {
  return {
    cameraActive: false,
    cameraStream: null,
    cameraError: '',
    photoCaptured: false,
    photoPreview: '',
    gpsStatus: 'loading',
    gpsMessage: 'Mendeteksi titik koordinat GPS...',
    latitude: null,
    longitude: null,
    accuracy: 0,

    initComponent() {
      this.detectLocation();
      this.startCamera();
    },

    detectLocation() {
      this.gpsStatus = 'loading';
      this.gpsMessage = 'Mengakses sensor GPS perangkat...';

      if (!('geolocation' in navigator)) {
        this.gpsStatus = 'error';
        this.gpsMessage = 'Fitur GPS tidak didukung oleh peramban ini.';
        return;
      }

      navigator.geolocation.getCurrentPosition(
        (pos) => {
          this.latitude = pos.coords.latitude;
          this.longitude = pos.coords.longitude;
          this.accuracy = pos.coords.accuracy;
          this.gpsStatus = 'success';
          this.gpsMessage = 'Titik lokasi GPS berhasil diverifikasi.';

          @this.set('latitude', this.latitude);
          @this.set('longitude', this.longitude);
        },
        (err) => {
          this.gpsStatus = 'error';
          if (err.code === 1) {
            this.gpsMessage = 'Izin lokasi ditolak. Harap izinkan akses lokasi pada browser Anda.';
          } else if (err.code === 2) {
            this.gpsMessage = 'Lokasi GPS tidak tersedia saat ini. Silakan coba kembali.';
          } else {
            this.gpsMessage = 'Waktu permintaan lokasi habis (timeout).';
          }
        },
        { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
      );
    },

    async startCamera() {
      this.cameraError = '';
      try {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
          throw new Error('Kamera tidak didukung pada browser ini.');
        }

        const constraints = {
          video: {
            facingMode: 'user',
            width: { ideal: 640 },
            height: { ideal: 480 }
          },
          audio: false
        };

        this.cameraStream = await navigator.mediaDevices.getUserMedia(constraints);
        if (this.$refs.video) {
          this.$refs.video.srcObject = this.cameraStream;
          this.cameraActive = true;
        }
      } catch (err) {
        this.cameraActive = false;
        this.cameraError = 'Tidak dapat mengakses kamera (' + err.message + '). Anda dapat memilih file dari perangkat.';
      }
    },

    takePhoto() {
      const video = this.$refs.video;
      const canvas = this.$refs.canvas;

      if (!video || !canvas) return;

      canvas.width = video.videoWidth || 640;
      canvas.height = video.videoHeight || 480;

      const ctx = canvas.getContext('2d');
      ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

      const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
      this.photoPreview = dataUrl;
      this.photoCaptured = true;

      // Stop camera stream to conserve power
      this.stopCamera();

      // Pass base64 to Livewire
      @this.set('photoData', dataUrl);
    },

    retakePhoto() {
      this.photoCaptured = false;
      this.photoPreview = '';
      @this.set('photoData', null);
      this.startCamera();
    },

    stopCamera() {
      if (this.cameraStream) {
        this.cameraStream.getTracks().forEach(track => track.stop());
        this.cameraStream = null;
      }
      this.cameraActive = false;
    },

    onFileChosen(e) {
      if (e.target.files && e.target.files[0]) {
        const file = e.target.files[0];
        const reader = new FileReader();
        reader.onload = (event) => {
          this.photoPreview = event.target.result;
          this.photoCaptured = true;
          this.stopCamera();
        };
        reader.readAsDataURL(file);
      }
    }
  };
}
</script>
