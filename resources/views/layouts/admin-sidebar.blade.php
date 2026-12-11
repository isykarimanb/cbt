@php
  $currentRoute = request()->route()?->getName() ?? '';
@endphp

<div class="flex grow flex-col overflow-y-auto bg-slate-900 text-slate-300 border-r border-slate-800">
  {{-- Logo --}}
  <div class="flex h-16 items-center gap-3 px-5 border-b border-slate-800/80 bg-slate-950/40">
    <img src="{{ asset('images/logo-pkbm.jpg') }}" alt="Logo PKBM" class="w-9 h-9 rounded-xl object-contain bg-white p-0.5 shadow-sm">
    <div class="min-w-0">
      <span class="text-sm font-black text-white tracking-tight block truncate">Bina Insan Kamil</span>
      <span class="block text-[10px] text-indigo-400 font-bold uppercase tracking-wider">Admin Kesetaraan</span>
    </div>
  </div>

  {{-- Navigation --}}
  <nav class="flex-1 px-3.5 py-5 space-y-6">
    {{-- Dashboard --}}
    <div>
      <a href="{{ route('admin.dashboard') }}"
        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition-all duration-150
        {{ $currentRoute === 'admin.dashboard' ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
        <svg class="w-5 h-5 text-indigo-400 {{ $currentRoute === 'admin.dashboard' ? 'text-white' : '' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
        </svg>
        Dasbor
      </a>
    </div>

    {{-- PENGGUNA --}}
    <div>
      <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-400">Pengguna</p>
      <div class="space-y-1">
        <a href="{{ route('admin.teachers.index') }}"
          class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-all duration-150
          {{ str_starts_with($currentRoute, 'admin.teachers') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
          <svg class="w-5 h-5 {{ str_starts_with($currentRoute, 'admin.teachers') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
          </svg>
          Tutor
        </a>
        <a href="{{ route('admin.students.index') }}"
          class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-all duration-150
          {{ str_starts_with($currentRoute, 'admin.students') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
          <svg class="w-5 h-5 {{ str_starts_with($currentRoute, 'admin.students') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
          </svg>
          Siswa
        </a>
      </div>
    </div>

    {{-- AKADEMIK --}}
    <div>
      <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-400">Akademik</p>
      <div class="space-y-1">
        <a href="{{ route('admin.classrooms.index') }}"
          class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-all duration-150
          {{ str_starts_with($currentRoute, 'admin.classrooms') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
          <svg class="w-5 h-5 {{ str_starts_with($currentRoute, 'admin.classrooms') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
          </svg>
          Kelas
        </a>
        <a href="{{ route('admin.subjects.index') }}"
          class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-all duration-150
          {{ str_starts_with($currentRoute, 'admin.subjects') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
          <svg class="w-5 h-5 {{ str_starts_with($currentRoute, 'admin.subjects') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
          </svg>
          Mata Pelajaran
        </a>
        <a href="{{ route('admin.attendances.index') }}"
          class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-all duration-150
          {{ str_starts_with($currentRoute, 'admin.attendances') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
          <svg class="w-5 h-5 {{ str_starts_with($currentRoute, 'admin.attendances') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" />
          </svg>
          Presensi Tutor
        </a>
      </div>
    </div>

    {{-- INFORMASI --}}
    <div>
      <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-400">Informasi</p>
      <div class="space-y-1">
        <a href="{{ route('admin.announcements.index') }}"
          class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-all duration-150
          {{ str_starts_with($currentRoute, 'admin.announcements') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
          <svg class="w-5 h-5 {{ str_starts_with($currentRoute, 'admin.announcements') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 001.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 010 3.46" />
          </svg>
          Pengumuman
        </a>
      </div>
    </div>
  </nav>

  {{-- User Profile Footer --}}
  <div class="p-4 border-t border-slate-800 bg-slate-950/30">
    <div class="flex items-center gap-3">
      <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-indigo-500/20 text-indigo-300 text-xs font-bold border border-indigo-500/30">
        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
      </div>
      <div class="flex-1 min-w-0">
        <p class="text-sm font-semibold text-white truncate leading-tight">{{ Auth::user()->name }}</p>
        <p class="text-xs text-slate-400 truncate">Administrator</p>
      </div>
      <a href="{{ route('profile') }}" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition" title="Profil">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
      </a>
    </div>
  </div>
</div>