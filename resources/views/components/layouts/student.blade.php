<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $title ?? 'Portal Warga Belajar' }} — PKBM Bina Insan Kamil</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @livewireStyles
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
  </style>
</head>

<body class="h-full antialiased flex flex-col selection:bg-indigo-500 selection:text-white">
  {{-- Impersonate Banner --}}
  @if(session('impersonating_admin_id'))
    <div class="fixed top-0 inset-x-0 z-[60] bg-amber-500 text-white text-center py-2 px-4 text-xs font-semibold flex items-center justify-center gap-3 shadow-sm">
      <span>⚠ Mode Akses Cepat: Anda sedang login sebagai <strong>{{ auth()->user()->name }}</strong> (Siswa)</span>
      <a href="/admin/stop-impersonate"
        class="inline-flex items-center gap-1 bg-white text-amber-800 px-3 py-0.5 rounded-full text-xs font-bold hover:bg-amber-50 transition shadow-sm">
        ← Kembali ke Admin
      </a>
    </div>
    <div class="h-9"></div>
  @endif

  {{-- ===== DESKTOP & MOBILE TOP HEADER ===== --}}
  <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        {{-- Brand & Portal Badge --}}
        <div class="flex items-center gap-6">
          <a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 group">
            <img src="{{ asset('images/logo-pkbm.jpg') }}" alt="Logo PKBM" class="w-10 h-10 rounded-xl object-contain bg-white p-0.5 border border-slate-200 shadow-sm group-hover:scale-105 transition-transform">
            <div>
              <div class="flex items-center gap-1.5">
                <span class="font-black text-slate-900 text-base tracking-tight">Bina Insan Kamil</span>
                <span class="inline-flex items-center rounded-md bg-indigo-50 px-1.5 py-0.5 text-[10px] font-bold text-indigo-700 ring-1 ring-inset ring-indigo-700/10">Warga Belajar</span>
              </div>
              <p class="text-[11px] text-slate-400 font-medium hidden sm:block leading-none">Sekolah Kesetaraan Paket A · B · C</p>
            </div>
          </a>

          {{-- Desktop Navigation Links --}}
          @php $r = request()->route()?->getName() ?? ''; @endphp
          <nav class="hidden md:flex items-center gap-1 ml-4">
            <a href="{{ route('student.dashboard') }}"
              class="px-3.5 py-2 rounded-xl text-xs font-bold transition-colors {{ $r === 'student.dashboard' ? 'bg-indigo-50 text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
              Beranda
            </a>
            <a href="{{ route('student.materials') }}"
              class="px-3.5 py-2 rounded-xl text-xs font-bold transition-colors {{ str_starts_with($r, 'student.material') ? 'bg-indigo-50 text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
              Materi
            </a>
            <a href="{{ route('student.exams') }}"
              class="px-3.5 py-2 rounded-xl text-xs font-bold transition-colors {{ str_starts_with($r, 'student.exam') ? 'bg-indigo-50 text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
              Ujian CBT
            </a>
            <a href="{{ route('student.assignments') }}"
              class="px-3.5 py-2 rounded-xl text-xs font-bold transition-colors {{ str_starts_with($r, 'student.assignment') ? 'bg-indigo-50 text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
              Tugas
            </a>
            <a href="{{ route('student.grades') }}"
              class="px-3.5 py-2 rounded-xl text-xs font-bold transition-colors {{ str_starts_with($r, 'student.grade') ? 'bg-indigo-50 text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
              Nilai & Rapor
            </a>
          </nav>
        </div>

        {{-- Right Side Profile & Logout --}}
        <div class="flex items-center gap-3" x-data="{ showLogout: false }">
          <div class="flex items-center gap-2.5 bg-slate-50 border border-slate-200/80 rounded-2xl px-3 py-1.5">
            <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-600 flex items-center justify-center text-white text-xs font-bold shadow-xs">
              {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            <div class="text-left hidden sm:block">
              <p class="text-xs font-bold text-slate-800 leading-tight">{{ Auth::user()->name }}</p>
              <p class="text-[10px] text-slate-400 font-medium">Warga Belajar</p>
            </div>
          </div>

          <button @click="showLogout = true" title="Keluar Akun"
            class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-500 hover:text-rose-600 flex items-center justify-center transition-colors border border-transparent hover:border-rose-100">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
            </svg>
          </button>

          {{-- Logout Modal --}}
          <template x-teleport="body">
            <div x-show="showLogout" x-cloak
              class="fixed inset-0 z-[100] flex items-center justify-center p-4"
              x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0"
              x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-150"
              x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
              <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showLogout = false"></div>
              <div class="relative bg-white rounded-3xl shadow-2xl max-w-sm w-full p-6 text-center border border-slate-100"
                x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100">
                <div class="w-14 h-14 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center mx-auto mb-4 text-rose-500">
                  <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                  </svg>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-1">Keluar dari Portal Belajar?</h3>
                <p class="text-xs text-slate-500 mb-6 leading-relaxed">Sesi belajar Anda akan diakhiri. Anda perlu login kembali untuk mengakses materi dan ujian PKBM Bina Insan Kamil.</p>
                <div class="flex gap-2.5">
                  <button @click="showLogout = false"
                    class="flex-1 rounded-xl bg-slate-100 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-200 transition">Batal</button>
                  <form method="POST" action="{{ route('logout') }}" class="flex-1">@csrf
                    <button type="submit"
                      class="w-full rounded-xl bg-rose-600 py-2.5 text-xs font-bold text-white hover:bg-rose-500 shadow-md shadow-rose-200 transition">Ya, Keluar</button>
                  </form>
                </div>
              </div>
            </div>
          </template>
        </div>
      </div>
    </div>
  </header>

  {{-- ===== FLASH MESSAGES ===== --}}
  @if(session('success') || session('error'))
    <div class="max-w-6xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-4">
      @if(session('success'))
        <div class="flex items-center gap-3 rounded-2xl bg-emerald-50 border border-emerald-200/80 p-3.5 text-xs font-semibold text-emerald-800 shadow-xs">
          <div class="w-6 h-6 rounded-lg bg-emerald-500 text-white flex items-center justify-center flex-shrink-0">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
          </div>
          <span>{{ session('success') }}</span>
        </div>
      @endif
      @if(session('error'))
        <div class="flex items-center gap-3 rounded-2xl bg-rose-50 border border-rose-200/80 p-3.5 text-xs font-semibold text-rose-800 shadow-xs">
          <div class="w-6 h-6 rounded-lg bg-rose-500 text-white flex items-center justify-center flex-shrink-0">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" /></svg>
          </div>
          <span>{{ session('error') }}</span>
        </div>
      @endif
    </div>
  @endif

  {{-- ===== MAIN CONTENT CONTAINER ===== --}}
  <main class="flex-1 max-w-6xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 pb-28 md:pb-12">
    {{ $slot }}
  </main>

  {{-- ===== MOBILE BOTTOM NAVIGATION BAR (Visible only on mobile screens) ===== --}}
  <nav class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white/95 backdrop-blur-lg border-t border-slate-200/80 shadow-lg">
    <div class="max-w-md mx-auto flex items-center justify-around py-2 px-1">
      <a href="{{ route('student.dashboard') }}"
        class="flex flex-col items-center gap-1 px-3 py-1 rounded-xl transition {{ $r === 'student.dashboard' ? 'text-indigo-600 font-bold' : 'text-slate-400 hover:text-slate-600' }}">
        <svg class="h-5 w-5" fill="{{ $r === 'student.dashboard' ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
        </svg>
        <span class="text-[10px] tracking-tight leading-none">Beranda</span>
      </a>

      <a href="{{ route('student.materials') }}"
        class="flex flex-col items-center gap-1 px-3 py-1 rounded-xl transition {{ str_starts_with($r, 'student.material') ? 'text-indigo-600 font-bold' : 'text-slate-400 hover:text-slate-600' }}">
        <svg class="h-5 w-5" fill="{{ str_starts_with($r, 'student.material') ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
        </svg>
        <span class="text-[10px] tracking-tight leading-none">Materi</span>
      </a>

      {{-- Center Floating CBT Button --}}
      <a href="{{ route('student.exams') }}"
        class="flex flex-col items-center -mt-5 group">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-indigo-600 to-violet-600 text-white flex items-center justify-center shadow-lg shadow-indigo-200 group-hover:scale-105 transition-transform">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
          </svg>
        </div>
        <span class="text-[10px] font-bold text-indigo-600 mt-1 leading-none">Ujian CBT</span>
      </a>

      <a href="{{ route('student.assignments') }}"
        class="flex flex-col items-center gap-1 px-3 py-1 rounded-xl transition {{ str_starts_with($r, 'student.assignment') ? 'text-indigo-600 font-bold' : 'text-slate-400 hover:text-slate-600' }}">
        <svg class="h-5 w-5" fill="{{ str_starts_with($r, 'student.assignment') ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
        </svg>
        <span class="text-[10px] tracking-tight leading-none">Tugas</span>
      </a>

      <a href="{{ route('student.grades') }}"
        class="flex flex-col items-center gap-1 px-3 py-1 rounded-xl transition {{ str_starts_with($r, 'student.grade') ? 'text-indigo-600 font-bold' : 'text-slate-400 hover:text-slate-600' }}">
        <svg class="h-5 w-5" fill="{{ str_starts_with($r, 'student.grade') ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
        </svg>
        <span class="text-[10px] tracking-tight leading-none">Nilai</span>
      </a>
    </div>
  </nav>

  @livewireScripts
</body>

</html>