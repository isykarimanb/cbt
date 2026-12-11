<div>
  {{-- Hero Section --}}
  <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h2 class="text-2xl font-bold tracking-tight text-slate-900">Ringkasan Sistem</h2>
      <p class="text-sm text-slate-500 mt-1">Pantau seluruh aktivitas institusi, tutor, dan warga belajar PKBM Bina Insan Kamil.</p>
    </div>
    <div class="flex items-center gap-2">
      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
        Sistem Berjalan Normal
      </span>
    </div>
  </div>

  {{-- 4 Stat Cards --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <x-stat-card 
      title="Total Tutor" 
      :value="$totalTeachers" 
      color="indigo"
      description="Tenaga pengajar aktif">
      <x-slot:icon>
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
        </svg>
      </x-slot:icon>
    </x-stat-card>

    <x-stat-card 
      title="Total Siswa" 
      :value="$totalStudents" 
      color="emerald"
      description="Peserta didik terdaftar">
      <x-slot:icon>
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
        </svg>
      </x-slot:icon>
    </x-stat-card>

    <x-stat-card 
      title="Total Kelas" 
      :value="$totalClassrooms" 
      color="amber"
      description="Rombongan belajar">
      <x-slot:icon>
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
        </svg>
      </x-slot:icon>
    </x-stat-card>

    <x-stat-card 
      title="Mata Pelajaran" 
      :value="$totalSubjects" 
      color="slate"
      description="Kurikulum aktif">
      <x-slot:icon>
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
        </svg>
      </x-slot:icon>
    </x-stat-card>
  </div>

  {{-- Sections Grid --}}
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Left: Aktivitas Ujian & Pengguna Baru (2 columns) --}}
    <div class="lg:col-span-2 space-y-6">
      {{-- Ujian Berlangsung / Aktivitas --}}
      <div class="card overflow-hidden">
        <div class="card-header">
          <div>
            <h3 class="text-sm font-bold text-slate-900">Ujian Sedang Berlangsung</h3>
            <p class="text-xs text-slate-500">Siswa yang saat ini aktif mengerjakan evaluasi</p>
          </div>
          <span class="badge-primary">{{ count($activeExams) }} Sesi Aktif</span>
        </div>
        <div class="divide-y divide-slate-100">
          @forelse($activeExams as $attempt)
            <div class="p-4 flex items-center justify-between hover:bg-slate-50/50 transition">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center font-bold text-xs">
                  {{ strtoupper(substr($attempt->student?->user?->name ?? 'S', 0, 1)) }}
                </div>
                <div>
                  <p class="text-sm font-semibold text-slate-900">{{ $attempt->student?->user?->name ?? 'Siswa' }}</p>
                  <p class="text-xs text-slate-500">{{ $attempt->examination?->title ?? 'Ujian' }} &bull; Mulai {{ $attempt->started_at?->diffForHumans() }}</p>
                </div>
              </div>
              <x-status-badge status="in_progress" />
            </div>
          @empty
            <div class="p-8">
              <x-empty-state 
                title="Tidak ada ujian aktif saat ini" 
                description="Saat siswa memulai ujian CBT, sesi pengerjaan akan tampil di sini secara real-time." />
            </div>
          @endforelse
        </div>
      </div>

      {{-- Pengguna Terbaru --}}
      <div class="card overflow-hidden">
        <div class="card-header">
          <div>
            <h3 class="text-sm font-bold text-slate-900">Pengguna Baru Terdaftar</h3>
            <p class="text-xs text-slate-500">Akun yang baru saja ditambahkan ke sistem</p>
          </div>
          <a href="{{ route('admin.students.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Lihat Semua &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100">
          @forelse($recentUsers as $user)
            <div class="p-4 flex items-center justify-between hover:bg-slate-50/50 transition">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-xs">
                  {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                  <p class="text-sm font-semibold text-slate-900">{{ $user->name }}</p>
                  <p class="text-xs text-slate-500">{{ $user->email }} &bull; {{ $user->created_at->translatedFormat('d M Y') }}</p>
                </div>
              </div>
              <div class="flex items-center gap-2">
                @if($user->hasRole('admin'))
                  <span class="badge-neutral">Admin</span>
                @elseif($user->hasRole('tutor'))
                  <span class="badge-primary">Tutor</span>
                @else
                  <span class="badge-success">Siswa</span>
                @endif
              </div>
            </div>
          @empty
            <div class="p-8">
              <x-empty-state title="Belum ada pengguna" description="Data pengguna baru akan tercatat di sini." />
            </div>
          @endforelse
        </div>
      </div>
    </div>

    {{-- Right: Pengumuman & Kesehatan Sistem (1 column) --}}
    <div class="space-y-6">
      {{-- Pengumuman Terbaru --}}
      <div class="card overflow-hidden">
        <div class="card-header">
          <div>
            <h3 class="text-sm font-bold text-slate-900">Pengumuman Sekolah</h3>
            <p class="text-xs text-slate-500">Pemberitahuan aktif untuk warga sekolah</p>
          </div>
          <a href="{{ route('admin.announcements.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Kelola</a>
        </div>
        <div class="divide-y divide-slate-100">
          @forelse($recentAnnouncements as $announcement)
            <div class="p-4 hover:bg-slate-50/50 transition">
              <div class="flex items-center justify-between gap-2 mb-1">
                <h4 class="text-sm font-semibold text-slate-900 line-clamp-1">{{ $announcement->title }}</h4>
                <span class="text-[10px] text-slate-400 whitespace-nowrap">{{ $announcement->created_at->diffForHumans() }}</span>
              </div>
              <p class="text-xs text-slate-500 line-clamp-2">{{ Str::limit(strip_tags($announcement->content), 90) }}</p>
            </div>
          @empty
            <div class="p-6">
              <x-empty-state title="Belum ada pengumuman" description="Buat pengumuman pertama untuk siswa dan tutor." />
            </div>
          @endforelse
        </div>
      </div>

      {{-- Kesehatan Sistem --}}
      <div class="card p-5 bg-gradient-to-br from-slate-900 to-slate-950 text-white border-0 shadow-lg">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-800">
          <div class="flex items-center gap-2">
            <span class="flex h-2.5 w-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-300">Kesehatan Sistem</h3>
          </div>
          <span class="text-[11px] font-mono text-indigo-300">Online</span>
        </div>
        <div class="space-y-3 text-xs">
          <div class="flex justify-between items-center py-1">
            <span class="text-slate-400">Framework</span>
            <span class="font-medium text-slate-200">Laravel {{ app()->version() }}</span>
          </div>
          <div class="flex justify-between items-center py-1">
            <span class="text-slate-400">Runtime PHP</span>
            <span class="font-medium text-slate-200">PHP {{ PHP_VERSION }}</span>
          </div>
          <div class="flex justify-between items-center py-1">
            <span class="text-slate-400">Basis Data</span>
            <span class="font-medium text-slate-200">MariaDB / MySQL</span>
          </div>
          <div class="flex justify-between items-center py-1">
            <span class="text-slate-400">Zona Waktu</span>
            <span class="font-medium text-slate-200">{{ config('app.timezone') }}</span>
          </div>
          <div class="flex justify-between items-center py-1">
            <span class="text-slate-400">Lokalisasi</span>
            <span class="font-medium text-emerald-400 font-semibold">Bahasa Indonesia (id)</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>