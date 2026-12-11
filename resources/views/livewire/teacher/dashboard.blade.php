<div>
  {{-- Hero Greeting --}}
  <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h2 class="text-2xl font-bold tracking-tight text-slate-900">Selamat datang, {{ auth()->user()->name }}</h2>
      <p class="text-sm text-slate-500 mt-1">Kelola kelas, bagikan materi, dan evaluasi hasil belajar siswa Anda hari ini.</p>
    </div>
    <div class="flex items-center gap-2">
      <a href="{{ route('teacher.exams.index') }}" class="btn-primary text-xs">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Jadwalkan Ujian CBT
      </a>
    </div>
  </div>

  {{-- Attendance Status Banner --}}
  <div class="mb-6 p-4 rounded-2xl border transition-all shadow-xs {{ $todayAttendance ? 'bg-white border-slate-200/80' : 'bg-gradient-to-r from-amber-50 to-orange-50 border-amber-200' }}">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="flex items-center gap-3.5">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $todayAttendance ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-500 text-white shadow-xs' }}">
          @if($todayAttendance)
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          @else
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          @endif
        </div>
        <div>
          <div class="flex items-center gap-2">
            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Presensi Hari Ini</h3>
            @if($todayAttendance)
              @if($todayAttendance->check_out_time)
                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-800">
                  Selesai Pulang
                </span>
              @else
                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-100 text-blue-800">
                  Sudah Masuk
                </span>
              @endif
            @else
              <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-200/80 text-amber-900 animate-pulse">
                Belum Presensi
              </span>
            @endif
          </div>
          <p class="text-xs text-slate-600 mt-0.5">
            @if($todayAttendance)
              Masuk pukul <strong>{{ substr($todayAttendance->check_in_time, 0, 5) }} WIB</strong>
              @if($todayAttendance->check_out_time)
                · Pulang pukul <strong>{{ substr($todayAttendance->check_out_time, 0, 5) }} WIB</strong>
              @else
                · <span class="text-slate-400">Belum presensi pulang</span>
              @endif
            @else
              Lakukan pencatatan kehadiran mengajar menggunakan foto wajah selfie dan koordinat GPS.
            @endif
          </p>
        </div>
      </div>

      <div class="shrink-0">
        <a href="{{ route('teacher.attendance.index') }}"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition shadow-xs {{ $todayAttendance ? 'bg-slate-100 text-slate-700 hover:bg-slate-200' : 'bg-indigo-600 text-white hover:bg-indigo-700' }}">
          <span>{{ $todayAttendance ? 'Lihat / Pulang' : 'Presensi Sekarang' }}</span>
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        </a>
      </div>
    </div>
  </div>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <x-stat-card 
      title="Kelas Diampu" 
      :value="$taughtClasses" 
      color="indigo"
      description="Rombel aktif">
      <x-slot:icon>
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
        </svg>
      </x-slot:icon>
    </x-stat-card>

    <x-stat-card 
      title="Total Siswa" 
      :value="$totalStudents" 
      color="emerald"
      description="Peserta didik">
      <x-slot:icon>
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
        </svg>
      </x-slot:icon>
    </x-stat-card>

    <x-stat-card 
      title="Tugas Perlu Dinilai" 
      :value="$pendingGrading" 
      color="amber"
      description="Menunggu koreksi">
      <x-slot:icon>
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
        </svg>
      </x-slot:icon>
    </x-stat-card>

    <x-stat-card 
      title="Ujian Aktif" 
      :value="$activeExams" 
      color="slate"
      description="Jadwal CBT berjalan">
      <x-slot:icon>
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
        </svg>
      </x-slot:icon>
    </x-stat-card>
  </div>

  {{-- Two Main Columns --}}
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Ujian Mendatang / Aktif --}}
    <div class="card overflow-hidden">
      <div class="card-header">
        <div>
          <h3 class="text-sm font-bold text-slate-900">Jadwal Ujian CBT</h3>
          <p class="text-xs text-slate-500">Ujian yang Anda jadwalkan untuk siswa</p>
        </div>
        <a href="{{ route('teacher.exams.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Lihat Semua &rarr;</a>
      </div>
      <div class="divide-y divide-slate-100">
        @forelse($upcomingExams as $exam)
          <div class="p-4 flex items-center justify-between hover:bg-slate-50/50 transition">
            <div class="min-w-0 flex-1 mr-4">
              <div class="flex items-center gap-2 mb-1">
                <h4 class="text-sm font-bold text-slate-900 truncate">{{ $exam->title }}</h4>
                <x-status-badge :status="$exam->status" />
              </div>
              <p class="text-xs text-slate-500">
                {{ $exam->subject?->name }} &bull; Durasi: {{ $exam->duration_minutes }} menit &bull; KKM: {{ $exam->passing_score }}
              </p>
            </div>
            <div class="flex items-center gap-2">
              <a href="{{ route('teacher.exams.monitor', $exam->id) }}" 
                class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 px-2.5 py-1 rounded-lg transition"
                title="Monitor Ujian Real-time">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Monitor
              </a>
            </div>
          </div>
        @empty
          <div class="p-8">
            <x-empty-state 
              title="Belum ada ujian" 
              description="Buat ujian CBT untuk menguji pemahaman siswa.">
              <a href="{{ route('teacher.exams.index') }}" class="btn-primary mt-2 text-xs">
                + Buat Ujian Baru
              </a>
            </x-empty-state>
          </div>
        @endforelse
      </div>
    </div>

    {{-- Pengumpulan Tugas Terbaru --}}
    <div class="card overflow-hidden">
      <div class="card-header">
        <div>
          <h3 class="text-sm font-bold text-slate-900">Pengumpulan Tugas Siswa</h3>
          <p class="text-xs text-slate-500">Berkas tugas yang dikumpulkan dan perlu dinilai</p>
        </div>
        <a href="{{ route('teacher.assignments.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Lihat Semua &rarr;</a>
      </div>
      <div class="divide-y divide-slate-100">
        @forelse($recentSubmissions as $submission)
          <div class="p-4 flex items-center justify-between hover:bg-slate-50/50 transition">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-700 flex items-center justify-center font-bold text-xs">
                {{ strtoupper(substr($submission->student?->user?->name ?? 'S', 0, 1)) }}
              </div>
              <div>
                <p class="text-sm font-semibold text-slate-900">{{ $submission->student?->user?->name ?? 'Siswa' }}</p>
                <p class="text-xs text-slate-500">
                  {{ $submission->assignment?->title ?? 'Tugas' }} &bull; {{ $submission->submitted_at?->diffForHumans() }}
                </p>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <x-status-badge :status="$submission->status" />
              <a href="{{ route('teacher.assignments.submissions', $submission->assignment_id) }}" 
                class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 bg-indigo-50 px-2 py-1 rounded-lg">
                Nilai
              </a>
            </div>
          </div>
        @empty
          <div class="p-8">
            <x-empty-state 
              title="Belum ada pengumpulan tugas" 
              description="Saat siswa mengunggah tugas mereka, daftar pengumpulan akan muncul di sini." />
          </div>
        @endforelse
      </div>
    </div>
  </div>
</div>