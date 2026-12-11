<div class="space-y-6">
  {{-- ===== HERO WELCOME BANNER ===== --}}
  <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-900 via-indigo-800 to-violet-900 p-6 sm:p-8 text-white shadow-xl shadow-indigo-950/10 border border-indigo-700/30">
    <div class="absolute -right-10 -top-10 w-64 h-64 rounded-full bg-violet-500/20 blur-3xl pointer-events-none"></div>
    <div class="absolute -left-10 -bottom-10 w-48 h-48 rounded-full bg-indigo-500/20 blur-2xl pointer-events-none"></div>

    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
      <div>
        <div class="flex items-center gap-2 mb-2">
          <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 backdrop-blur-md px-3 py-1 text-xs font-semibold text-indigo-200 border border-white/15">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            Tahun Ajaran Aktif
          </span>
          @if($student?->classroom)
            <span class="inline-flex items-center rounded-full bg-indigo-500/30 px-3 py-1 text-xs font-bold text-indigo-100 border border-indigo-400/20">
              Kelas {{ $student->classroom->name }}
            </span>
          @endif
        </div>
        <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
          Semangat Belajar, {{ Auth::user()->name }}! 👋
        </h1>
        <p class="text-indigo-200 text-xs sm:text-sm mt-1.5 max-w-xl leading-relaxed">
          Pantau materi terbaru, selesaikan tugas sebelum tenggat, dan persiapkan ujian CBT Anda hari ini.
        </p>
      </div>

      {{-- Quick Student Metadata Card --}}
      <div class="flex items-center gap-3 bg-white/10 backdrop-blur-md rounded-2xl p-3 sm:p-4 border border-white/15 self-start md:self-auto flex-shrink-0">
        <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-indigo-500 to-violet-400 flex items-center justify-center text-white font-bold text-sm shadow-inner">
          {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
        </div>
        <div class="text-left">
          <p class="text-[10px] text-indigo-200 font-semibold uppercase tracking-wider">Nomor Induk Siswa</p>
          <p class="text-sm font-black text-white tracking-wide font-mono">{{ $student?->nis ?? 'NIS-'.auth()->id() }}</p>
          <p class="text-[11px] text-indigo-300">{{ $student?->classroom?->name ?? 'Belum ada kelas' }}</p>
        </div>
      </div>
    </div>
  </div>

  {{-- ===== QUICK SHORTCUTS GRID ===== --}}
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
    <a href="{{ route('student.materials') }}"
      class="group bg-white rounded-2xl p-4 border border-slate-200/70 shadow-xs hover:shadow-md hover:border-indigo-300 hover:-translate-y-0.5 transition-all">
      <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
        </svg>
      </div>
      <p class="text-xs font-semibold text-slate-400 leading-none">Modul & Bacaan</p>
      <p class="text-sm font-bold text-slate-800 mt-1">Materi</p>
    </a>

    <a href="{{ route('student.exams') }}"
      class="group bg-white rounded-2xl p-4 border border-slate-200/70 shadow-xs hover:shadow-md hover:border-indigo-300 hover:-translate-y-0.5 transition-all">
      <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
        </svg>
      </div>
      <p class="text-xs font-semibold text-slate-400 leading-none">Evaluasi Mandiri</p>
      <p class="text-sm font-bold text-slate-800 mt-1">Ujian CBT</p>
    </a>

    <a href="{{ route('student.assignments') }}"
      class="group bg-white rounded-2xl p-4 border border-slate-200/70 shadow-xs hover:shadow-md hover:border-indigo-300 hover:-translate-y-0.5 transition-all">
      <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
        </svg>
      </div>
      <p class="text-xs font-semibold text-slate-400 leading-none">Penugasan Kelas</p>
      <p class="text-sm font-bold text-slate-800 mt-1">Tugas</p>
    </a>

    <a href="{{ route('student.grades') }}"
      class="group bg-white rounded-2xl p-4 border border-slate-200/70 shadow-xs hover:shadow-md hover:border-indigo-300 hover:-translate-y-0.5 transition-all">
      <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
        </svg>
      </div>
      <p class="text-xs font-semibold text-slate-400 leading-none">Transkrip Nilai</p>
      <p class="text-sm font-bold text-slate-800 mt-1">Nilai & Rapor</p>
    </a>
  </div>

  {{-- ===== TWO-COLUMN MAIN CONTENT ===== --}}
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- LEFT COLUMN: Exams & Assignments (2 Cols on desktop) --}}
    <div class="lg:col-span-2 space-y-6">

      {{-- Section 1: Upcoming Exams --}}
      <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between mb-4">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
              <h2 class="text-base font-bold text-slate-900 leading-tight">Ujian CBT Mendatang</h2>
              <p class="text-[11px] text-slate-400">Jadwal evaluasi resmi untuk kelas Anda</p>
            </div>
          </div>
          <a href="{{ route('student.exams') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 hover:underline">
            Semua Ujian →
          </a>
        </div>

        @if($upcomingExams->count())
          <div class="space-y-3">
            @foreach($upcomingExams as $exam)
              @php
                $isActive = $exam->start_at->isPast() && $exam->end_at->isFuture();
              @endphp
              <div class="group relative rounded-2xl border p-4 transition-all {{ $isActive ? 'bg-indigo-50/40 border-indigo-200 shadow-xs' : 'bg-slate-50/70 border-slate-200/80 hover:bg-white hover:shadow-xs' }}">
                <div class="flex items-start justify-between gap-3">
                  <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                      <span class="inline-flex items-center rounded-md bg-indigo-100/80 px-2 py-0.5 text-[10px] font-bold text-indigo-700 uppercase">
                        {{ strtoupper($exam->type) }}
                      </span>
                      @if($isActive)
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700">
                          <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                          Sedang Dibuka
                        </span>
                      @endif
                      <span class="text-xs font-bold text-slate-500">{{ $exam->subject?->name }}</span>
                    </div>

                    <h3 class="font-bold text-slate-900 text-sm leading-snug group-hover:text-indigo-600 transition-colors">
                      {{ $exam->title }}
                    </h3>

                    <div class="flex items-center gap-4 mt-2 text-xs text-slate-500 flex-wrap">
                      <span class="flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        {{ $exam->start_at->translatedFormat('d M Y, H:i') }}
                      </span>
                      <span class="flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        {{ $exam->duration_minutes }} Menit
                      </span>
                    </div>
                  </div>

                  <div class="flex-shrink-0">
                    @if($isActive)
                      <a href="{{ route('student.exam.start', $exam->id) }}"
                        class="inline-flex items-center gap-1 rounded-xl bg-indigo-600 px-3.5 py-2 text-xs font-bold text-white hover:bg-indigo-500 shadow-sm shadow-indigo-200 transition">
                        <span>Mulai</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                      </a>
                    @else
                      <span class="inline-flex items-center rounded-xl bg-slate-200/80 px-3 py-1.5 text-[11px] font-semibold text-slate-600">
                        Terjadwal
                      </span>
                    @endif
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @else
          <div class="rounded-2xl bg-slate-50/70 border border-dashed border-slate-200 p-8 text-center">
            <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center mx-auto mb-2 text-slate-400">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <p class="text-xs font-bold text-slate-700">Tidak ada ujian yang dijadwalkan</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Semua ujian Anda sudah selesai atau belum dimulai.</p>
          </div>
        @endif
      </div>

      {{-- Section 2: Active Assignments --}}
      <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between mb-4">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
            </div>
            <div>
              <h2 class="text-base font-bold text-slate-900 leading-tight">Tugas Yang Harus Dikerjakan</h2>
              <p class="text-[11px] text-slate-400">Kumpulkan tugas tepat waktu untuk nilai optimal</p>
            </div>
          </div>
          <a href="{{ route('student.assignments') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 hover:underline">
            Semua Tugas →
          </a>
        </div>

        @if($activeAssignments->count())
          <div class="space-y-3">
            @foreach($activeAssignments as $a)
              @php
                $isUrgent = $a->due_date->diffInHours(now()) <= 24 && !$a->due_date->isPast();
              @endphp
              <div class="flex items-center justify-between p-4 rounded-2xl border transition-all {{ $isUrgent ? 'bg-rose-50/30 border-rose-200' : 'bg-slate-50/70 border-slate-200/80 hover:bg-white hover:shadow-xs' }}">
                <div class="flex-1 min-w-0 pr-4">
                  <div class="flex items-center gap-2 mb-1">
                    <span class="inline-flex items-center rounded-md bg-slate-200/80 px-2 py-0.5 text-[10px] font-bold text-slate-700">
                      {{ $a->subject?->name }}
                    </span>
                    @if($isUrgent)
                      <span class="inline-flex items-center gap-1 rounded-md bg-rose-100 px-2 py-0.5 text-[10px] font-bold text-rose-700">
                        ⚡ Segera Berakhir
                      </span>
                    @endif
                  </div>
                  <h3 class="font-bold text-slate-900 text-sm truncate">{{ $a->title }}</h3>
                  <p class="text-xs text-slate-500 mt-1 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span>Tenggat: <strong class="{{ $isUrgent ? 'text-rose-600' : 'text-slate-700' }}">{{ $a->due_date->translatedFormat('d M Y, H:i') }}</strong></span>
                  </p>
                </div>
                <a href="{{ route('student.assignments') }}"
                  class="flex-shrink-0 inline-flex items-center gap-1 rounded-xl bg-slate-900 hover:bg-indigo-600 px-3 py-2 text-xs font-bold text-white transition-colors">
                  <span>Kerjakan</span>
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </a>
              </div>
            @endforeach
          </div>
        @else
          <div class="rounded-2xl bg-slate-50/70 border border-dashed border-slate-200 p-8 text-center">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            </div>
            <p class="text-xs font-bold text-slate-700">Bagus! Semua tugas sudah tuntas 🎉</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Tidak ada tanggungan tugas aktif saat ini.</p>
          </div>
        @endif
      </div>
    </div>

    {{-- RIGHT COLUMN: Noticeboard & Study Tips (1 Col on desktop) --}}
    <div class="space-y-6">

      {{-- Announcement Noticeboard --}}
      <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between mb-4">
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>
            </div>
            <div>
              <h2 class="text-base font-bold text-slate-900 leading-tight">Pengumuman Sekolah</h2>
              <p class="text-[11px] text-slate-400">Pemberitahuan terkini</p>
            </div>
          </div>
        </div>

        @if($announcements->count())
          <div class="space-y-3">
            @foreach($announcements as $ann)
              <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                <div class="flex items-center justify-between gap-2 mb-1">
                  <span class="inline-flex items-center rounded-md bg-violet-100 px-2 py-0.5 text-[10px] font-bold text-violet-700">
                    Informasi
                  </span>
                  <span class="text-[10px] font-medium text-slate-400">{{ $ann->published_at?->diffForHumans() }}</span>
                </div>
                <h3 class="font-bold text-slate-800 text-xs leading-snug">{{ $ann->title }}</h3>
                <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                  {{ Str::limit(strip_tags($ann->content), 120) }}
                </p>
              </div>
            @endforeach
          </div>
        @else
          <div class="rounded-2xl bg-slate-50/70 border border-dashed border-slate-200 p-6 text-center">
            <p class="text-xs font-bold text-slate-600">Belum ada pengumuman baru</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Informasi dari sekolah akan ditampilkan di sini.</p>
          </div>
        @endif
      </div>

      {{-- Study Motivation & Quick Tips Card --}}
      <div class="rounded-3xl bg-gradient-to-br from-violet-600 to-indigo-700 p-5 sm:p-6 text-white shadow-md shadow-violet-200">
        <div class="flex items-center gap-2 mb-3">
          <span class="text-xl">💡</span>
          <h3 class="text-sm font-black tracking-wide">Tips Ujian Sukses</h3>
        </div>
        <ul class="space-y-2 text-xs text-indigo-100 leading-relaxed">
          <li class="flex items-start gap-2">
            <span class="text-emerald-300 font-bold">✓</span>
            <span>Pastikan koneksi internet stabil sebelum menekan tombol <strong>Mulai Ujian</strong>.</span>
          </li>
          <li class="flex items-start gap-2">
            <span class="text-emerald-300 font-bold">✓</span>
            <span>Gunakan laptop atau tablet untuk kenyamanan membaca soal teks panjang.</span>
          </li>
          <li class="flex items-start gap-2">
            <span class="text-emerald-300 font-bold">✓</span>
            <span>Jangan menutup tab ujian untuk mencegah sistem mencatat pelanggaran.</span>
          </li>
        </ul>
      </div>

    </div>
  </div>
</div>