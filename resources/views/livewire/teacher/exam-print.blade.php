<div>
  {{-- Header & Tab Selector (Hidden during printing) --}}
  <div class="sm:flex sm:items-center sm:justify-between mb-6 no-print bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs">
    <div>
      <a href="{{ route('teacher.exams.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-indigo-600 transition mb-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        <span>Kembali ke Daftar Ujian</span>
      </a>
      <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Cetak Dokumen & Administrasi Ujian</h1>
      <p class="text-xs sm:text-sm text-slate-500 mt-0.5">{{ $exam->title }} · {{ $exam->subject?->name }} · Kelas {{ $exam->classroom?->name }}</p>
    </div>

    <div class="flex items-center gap-2 mt-4 sm:mt-0 flex-wrap">
      <div class="bg-slate-100 p-1.5 rounded-2xl flex items-center gap-1 border border-slate-200">
        <button wire:click="$set('printType', 'kartu')"
          class="rounded-xl px-3.5 py-2 text-xs font-bold transition {{ $printType === 'kartu' ? 'bg-white text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
          Kartu Peserta
        </button>
        <button wire:click="$set('printType', 'hadir')"
          class="rounded-xl px-3.5 py-2 text-xs font-bold transition {{ $printType === 'hadir' ? 'bg-white text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
          Daftar Hadir
        </button>
        <button wire:click="$set('printType', 'berita')"
          class="rounded-xl px-3.5 py-2 text-xs font-bold transition {{ $printType === 'berita' ? 'bg-white text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
          Berita Acara
        </button>
      </div>

      <button onclick="window.print()"
        class="inline-flex items-center gap-2 rounded-2xl bg-indigo-600 px-5 py-3 text-xs font-bold text-white hover:bg-indigo-500 shadow-md shadow-indigo-200 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
        <span>Cetak Dokumen</span>
      </button>
    </div>
  </div>

  <style>
    @media print {
      .no-print {
        display: none !important;
      }
      body {
        background: white !important;
      }
      .print-area {
        box-shadow: none !important;
        border: none !important;
        padding: 0 !important;
      }
      .page-break {
        page-break-after: always;
      }
    }
  </style>

  <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-8 sm:p-10 print-area" id="printArea">
    {{-- ===== 1. KARTU UJIAN ===== --}}
    @if($printType === 'kartu')
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($students as $s)
          <div class="border-2 border-slate-800 rounded-2xl p-5 break-inside-avoid">
            {{-- Kop Kartu --}}
            <div class="text-center border-b-2 border-slate-800 pb-3 mb-4">
              <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">PKBM BINA INSAN KAMIL — Pendidikan Kesetaraan</p>
              <h3 class="text-base font-black text-slate-900 mt-0.5">KARTU PESERTA UJIAN DIGITAL</h3>
            </div>

            <div class="flex items-start gap-4">
              {{-- Student Info --}}
              <div class="flex-1 space-y-1.5 text-xs text-slate-800">
                <div class="flex"><span class="w-24 font-bold text-slate-500">Nama Siswa</span><span class="font-bold">: {{ $s->user->name }}</span></div>
                <div class="flex"><span class="w-24 font-bold text-slate-500">NIS / NISN</span><span>: {{ $s->nis }} / {{ $s->nisn ?? '-' }}</span></div>
                <div class="flex"><span class="w-24 font-bold text-slate-500">Kelas</span><span>: {{ $exam->classroom?->name }}</span></div>
                <div class="flex"><span class="w-24 font-bold text-slate-500">Mata Pelajaran</span><span>: {{ $exam->subject?->name }}</span></div>
                <div class="flex"><span class="w-24 font-bold text-slate-500">Tipe Ujian</span><span>: {{ strtoupper($exam->type) }}</span></div>
                <div class="flex"><span class="w-24 font-bold text-slate-500">Waktu Mulai</span><span>: {{ $exam->start_at->translatedFormat('d M Y, H:i') }}</span></div>
                <div class="flex"><span class="w-24 font-bold text-slate-500">Durasi</span><span>: {{ $exam->duration_minutes }} Menit</span></div>
              </div>

              {{-- Photo Placeholder --}}
              <div class="flex-shrink-0 w-24 h-32 border-2 border-dashed border-slate-400 rounded-xl flex flex-col items-center justify-center text-center p-2 bg-slate-50">
                <span class="text-base text-slate-400 mb-1">📷</span>
                <span class="text-[10px] font-bold text-slate-400">Pasfoto 3x4</span>
              </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-300 text-[10px] text-slate-500 flex justify-between items-center">
              <span>Harap dibawa saat evaluasi berlangsung</span>
              <span class="font-bold">Panitia Ujian</span>
            </div>
          </div>
        @endforeach
      </div>

    {{-- ===== 2. DAFTAR HADIR ===== --}}
    @elseif($printType === 'hadir')
      <div class="text-center mb-6 pb-4 border-b-2 border-slate-900">
        <p class="text-xs font-black uppercase tracking-widest text-slate-500">PKBM BINA INSAN KAMIL — Pendidikan Kesetaraan</p>
        <h2 class="text-lg font-black text-slate-900">DAFTAR HADIR PESERTA EVALUASI DIGITAL</h2>
        <p class="text-xs text-slate-700 mt-1">
          Ujian: <strong>{{ $exam->title }}</strong> · Mata Pelajaran: <strong>{{ $exam->subject?->name }}</strong> · Kelas: <strong>{{ $exam->classroom?->name }}</strong>
        </p>
        <p class="text-xs text-slate-500 mt-0.5">Waktu: {{ $exam->start_at->translatedFormat('l, d F Y — H:i') }} WIB</p>
      </div>

      <table class="w-full border-collapse border border-slate-900 text-xs">
        <thead>
          <tr class="bg-slate-100 text-slate-900 font-bold">
            <th class="border border-slate-900 px-3 py-2.5 w-10 text-center">No</th>
            <th class="border border-slate-900 px-4 py-2.5 text-left">Nama Siswa</th>
            <th class="border border-slate-900 px-3 py-2.5 w-28 text-center">NIS</th>
            <th class="border border-slate-900 px-3 py-2.5 w-20 text-center">Jenis Kelamin</th>
            <th class="border border-slate-900 px-4 py-2.5 w-36 text-center">Tanda Tangan</th>
            <th class="border border-slate-900 px-3 py-2.5 w-32 text-center">Keterangan</th>
          </tr>
        </thead>
        <tbody>
          @foreach($students as $i => $s)
            <tr>
              <td class="border border-slate-900 px-3 py-3 text-center">{{ $i + 1 }}</td>
              <td class="border border-slate-900 px-4 py-3 font-semibold text-slate-900">{{ $s->user->name }}</td>
              <td class="border border-slate-900 px-3 py-3 text-center font-mono">{{ $s->nis }}</td>
              <td class="border border-slate-900 px-3 py-3 text-center">{{ $s->gender === 'P' ? 'Perempuan' : 'Laki-laki' }}</td>
              <td class="border border-slate-900 px-4 py-3 text-slate-400 text-left">{{ $i + 1 }}. ............</td>
              <td class="border border-slate-900 px-3 py-3"></td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <div class="mt-10 flex justify-end">
        <div class="text-center text-xs text-slate-800">
          <p>Kota Pendidikan, {{ now()->translatedFormat('d F Y') }}</p>
          <p class="font-bold mt-1">Pengawas Ujian,</p>
          <div class="h-16"></div>
          <p class="border-b border-slate-900 w-44 mx-auto font-bold">{{ auth()->user()->name }}</p>
          <p class="mt-0.5 text-[11px] text-slate-500">NIP: {{ auth()->user()->teacher?->nip ?? '........................' }}</p>
        </div>
      </div>

    {{-- ===== 3. BERITA ACARA ===== --}}
    @elseif($printType === 'berita')
      <div class="text-center mb-6 pb-4 border-b-2 border-slate-900">
        <p class="text-xs font-black uppercase tracking-widest text-slate-500">PKBM BINA INSAN KAMIL — Pendidikan Kesetaraan</p>
        <h2 class="text-lg font-black text-slate-900">BERITA ACARA PELAKSANAAN UJIAN CBT</h2>
        <p class="text-xs text-slate-600 mt-1">Tahun Ajaran Aktif</p>
      </div>

      <div class="space-y-4 text-xs text-slate-800 leading-relaxed">
        <p>Pada hari ini, <strong>{{ $exam->start_at->locale('id')->translatedFormat('l, d F Y') }}</strong>, telah diselenggarakan Ujian Computer Based Test (CBT) dengan data pelaksanaan sebagai berikut:</p>

        <table class="w-full text-xs">
          <tr class="border-b border-slate-200">
            <td class="w-44 py-2 font-bold text-slate-600">Judul Ujian</td>
            <td class="font-bold text-slate-900">: {{ $exam->title }}</td>
          </tr>
          <tr class="border-b border-slate-200">
            <td class="w-44 py-2 font-bold text-slate-600">Tipe Ujian</td>
            <td>: {{ strtoupper($exam->type) }}</td>
          </tr>
          <tr class="border-b border-slate-200">
            <td class="w-44 py-2 font-bold text-slate-600">Mata Pelajaran</td>
            <td>: {{ $exam->subject?->name }}</td>
          </tr>
          <tr class="border-b border-slate-200">
            <td class="w-44 py-2 font-bold text-slate-600">Rombongan Belajar (Kelas)</td>
            <td>: {{ $exam->classroom?->name }}</td>
          </tr>
          <tr class="border-b border-slate-200">
            <td class="w-44 py-2 font-bold text-slate-600">Jumlah Siswa Terdaftar</td>
            <td>: {{ $students->count() }} Orang</td>
          </tr>
          <tr class="border-b border-slate-200">
            <td class="w-44 py-2 font-bold text-slate-600">Jumlah Butir Soal</td>
            <td>: {{ $exam->questions()->count() }} Butir</td>
          </tr>
          <tr class="border-b border-slate-200">
            <td class="w-44 py-2 font-bold text-slate-600">Alokasi Waktu</td>
            <td>: {{ $exam->duration_minutes }} Menit</td>
          </tr>
          <tr class="border-b border-slate-200">
            <td class="w-44 py-2 font-bold text-slate-600">Waktu Akses</td>
            <td>: {{ $exam->start_at->format('H:i') }} WIB s.d. {{ $exam->end_at->format('H:i') }} WIB</td>
          </tr>
          <tr class="border-b border-slate-200">
            <td class="w-44 py-2 font-bold text-slate-600">Standar KKM</td>
            <td>: {{ $exam->passing_score }}</td>
          </tr>
        </table>

        <div class="pt-3">
          <p class="font-bold mb-1">Catatan Kejadian Selama Ujian:</p>
          <div class="border border-slate-300 rounded-xl p-4 min-h-[90px] text-slate-400 italic">
            Ujian berlangsung secara tertib dan lancar melalui portal CBT PKBM Bina Insan Kamil tanpa kendala teknis yang signifikan.
          </div>
        </div>

        <p class="pt-2">Demikian berita acara ini dibuat dengan sesungguhnya untuk dapat dipergunakan sebagaimana mestinya.</p>
      </div>

      <div class="mt-10 grid grid-cols-2 gap-8 text-xs text-center text-slate-800">
        <div>
          <p>Tutor Pengampu,</p>
          <div class="h-16"></div>
          <p class="border-b border-slate-900 w-44 mx-auto font-bold">{{ $exam->teacher?->user?->name ?? 'Tutor Pengampu' }}</p>
          <p class="mt-0.5 text-[11px] text-slate-500">NIP: {{ $exam->teacher?->nip ?? '........................' }}</p>
        </div>
        <div>
          <p>Pengawas Ujian,</p>
          <div class="h-16"></div>
          <p class="border-b border-slate-900 w-44 mx-auto font-bold">{{ auth()->user()->name }}</p>
          <p class="mt-0.5 text-[11px] text-slate-500">NIP: {{ auth()->user()->teacher?->nip ?? '........................' }}</p>
        </div>
      </div>
    @endif
  </div>
</div>