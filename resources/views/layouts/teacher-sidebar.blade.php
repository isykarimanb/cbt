@php
  $currentRoute = request()->route()?->getName() ?? '';
@endphp

<div class="flex grow flex-col overflow-y-auto bg-slate-900 text-slate-300 border-r border-slate-800">
  {{-- Logo --}}
  <div class="flex h-16 items-center gap-3 px-5 border-b border-slate-800/80 bg-slate-950/40">
    <img src="{{ asset('images/logo-pkbm.jpg') }}" alt="Logo PKBM" class="w-9 h-9 rounded-xl object-contain bg-white p-0.5 shadow-sm">
    <div class="min-w-0">
      <span class="text-sm font-black text-white tracking-tight block truncate">Bina Insan Kamil</span>
      <span class="block text-[10px] text-indigo-400 font-bold uppercase tracking-wider">Portal Tutor / Pendidik</span>
    </div>
  </div>

  {{-- Navigation --}}
  <nav class="flex-1 px-3.5 py-5 space-y-6">
    {{-- Dashboard --}}
    <div>
      <a href="{{ route('teacher.dashboard') }}"
        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition-all duration-150
        {{ $currentRoute === 'teacher.dashboard' ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
        <svg class="w-5 h-5 text-indigo-400 {{ $currentRoute === 'teacher.dashboard' ? 'text-white' : '' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
        </svg>
        Beranda
      </a>
    </div>

    {{-- KEHADIRAN --}}
    <div>
      <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-400">Kehadiran</p>
      <div class="space-y-1">
        <a href="{{ route('teacher.attendance.index') }}"
          class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-all duration-150
          {{ str_starts_with($currentRoute, 'teacher.attendance') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
          <svg class="w-5 h-5 {{ str_starts_with($currentRoute, 'teacher.attendance') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" />
          </svg>
          Presensi Mandiri
        </a>
      </div>
    </div>

    {{-- PEMBELAJARAN --}}
    <div>
      <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-400">Pembelajaran</p>
      <div class="space-y-1">
        <a href="{{ route('teacher.materials.index') }}"
          class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-all duration-150
          {{ str_starts_with($currentRoute, 'teacher.materials') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
          <svg class="w-5 h-5 {{ str_starts_with($currentRoute, 'teacher.materials') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
          </svg>
          Materi Belajar
        </a>
        <a href="{{ route('teacher.assignments.index') }}"
          class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-all duration-150
          {{ str_starts_with($currentRoute, 'teacher.assignments') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
          <svg class="w-5 h-5 {{ str_starts_with($currentRoute, 'teacher.assignments') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
          </svg>
          Tugas Siswa
        </a>
      </div>
    </div>

    {{-- EVALUASI --}}
    <div>
      <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-400">Evaluasi & CBT</p>
      <div class="space-y-1">
        <a href="{{ route('teacher.exams.index') }}"
          class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-all duration-150
          {{ str_starts_with($currentRoute, 'teacher.exams') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
          <svg class="w-5 h-5 {{ str_starts_with($currentRoute, 'teacher.exams') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
          </svg>
          Ujian CBT
        </a>
        <a href="{{ route('teacher.questions.index') }}"
          class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-all duration-150
          {{ str_starts_with($currentRoute, 'teacher.questions') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
          <svg class="w-5 h-5 {{ str_starts_with($currentRoute, 'teacher.questions') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
          </svg>
          Bank Soal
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
        <p class="text-xs text-slate-400 truncate">Tutor Pengajar</p>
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