<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $title ?? 'Panel Tutor' }} — PKBM Bina Insan Kamil</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @livewireStyles
</head>

<body class="h-full antialiased font-sans text-slate-800 bg-slate-50">
  {{-- Impersonate Alert Banner --}}
  @if(session('impersonating_admin_id'))
    <div class="fixed top-0 left-0 right-0 lg:left-64 z-[45] bg-amber-500 text-white text-center py-2 px-4 text-xs font-semibold flex items-center justify-center gap-3 shadow-sm">
      <span>Mode Debug: Anda masuk sebagai <strong>{{ auth()->user()->name }}</strong></span>
      <a href="/admin/stop-impersonate" class="bg-white text-amber-800 px-2.5 py-1 rounded-md text-[11px] font-bold hover:bg-amber-50 transition">
        &larr; Kembali ke Admin
      </a>
    </div>
    <div class="h-9"></div>
  @endif

  <div x-data="{ sidebarOpen: false }" class="min-h-full">
    {{-- Mobile Sidebar Drawer --}}
    <div x-show="sidebarOpen" x-cloak class="relative z-50 lg:hidden">
      <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm" @click="sidebarOpen = false"></div>
      <div class="fixed inset-0 flex">
        <div x-show="sidebarOpen" 
          x-transition:enter="transform transition ease-in-out duration-300"
          x-transition:enter-start="-translate-x-full" 
          x-transition:enter-end="translate-x-0"
          x-transition:leave="transform transition ease-in-out duration-300" 
          x-transition:leave-start="translate-x-0"
          x-transition:leave-end="-translate-x-full" 
          class="relative mr-16 flex w-full max-w-xs flex-1">
          @include('layouts.teacher-sidebar')
        </div>
      </div>
    </div>

    {{-- Desktop Sidebar --}}
    <div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-64 lg:flex-col shadow-subtle">
      @include('layouts.teacher-sidebar')
    </div>

    {{-- Main Content --}}
    <div class="lg:pl-64 flex flex-col min-h-screen">
      {{-- Top Bar --}}
      <header class="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-slate-200/80 bg-white/90 backdrop-blur-md px-4 sm:px-6 lg:px-8 shadow-subtle">
        <div class="flex items-center gap-3">
          <button type="button" class="-m-2 p-2 text-slate-500 hover:text-slate-700 lg:hidden rounded-lg hover:bg-slate-100" @click="sidebarOpen = true">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
          </button>
          
          <div class="flex items-center gap-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 hidden sm:inline">Tutor</span>
            <span class="text-slate-300 hidden sm:inline">/</span>
            <h1 class="text-base font-bold text-slate-800">{{ $title ?? 'Beranda' }}</h1>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <a href="{{ route('profile') }}" class="flex items-center gap-3 p-1.5 rounded-xl hover:bg-slate-100 transition text-left">
            <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-50 text-indigo-700 font-bold text-xs border border-indigo-200/60">
              {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="hidden sm:block">
              <p class="text-xs font-semibold text-slate-800 leading-tight">{{ Auth::user()->name }}</p>
              <p class="text-[10px] text-slate-400">Tutor Pengajar</p>
            </div>
          </a>

          {{-- Logout Trigger --}}
          <div x-data="{ showLogout: false }" class="relative">
            <button @click="showLogout = true"
              class="rounded-xl p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Keluar">
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
              </svg>
            </button>

            {{-- Logout Modal --}}
            <template x-teleport="body">
              <div x-show="showLogout" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4"
                x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-150"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showLogout = false"></div>
                <div class="relative bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center"
                  x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
                  x-transition:enter-end="opacity-100 scale-100">
                  <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 mx-auto mb-4">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                  </div>
                  <h3 class="text-lg font-bold text-slate-900 mb-1">Keluar dari Aplikasi?</h3>
                  <p class="text-sm text-slate-500 mb-6">Anda harus masuk kembali untuk mengelola materi dan penilaian PKBM Bina Insan Kamil.</p>
                  <div class="flex gap-3">
                    <button @click="showLogout = false" class="btn-secondary flex-1">Batal</button>
                    <form method="POST" action="{{ route('logout') }}" class="flex-1">
                      @csrf
                      <button type="submit" class="btn-danger w-full">Ya, Keluar</button>
                    </form>
                  </div>
                </div>
              </div>
            </template>
          </div>
        </div>
      </header>

      {{-- Page Content --}}
      <main class="flex-1 py-6 px-4 sm:px-6 lg:px-8 max-w-7xl w-full mx-auto">
        @if(session('success'))
          <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200/80 p-4 flex items-center gap-3 text-sm text-emerald-800 shadow-subtle">
            <svg class="h-5 w-5 text-emerald-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="font-medium">{{ session('success') }}</p>
          </div>
        @endif
        @if(session('error'))
          <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200/80 p-4 flex items-center gap-3 text-sm text-rose-800 shadow-subtle">
            <svg class="h-5 w-5 text-rose-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
            </svg>
            <p class="font-medium">{{ session('error') }}</p>
          </div>
        @endif

        {{ $slot }}
      </main>
    </div>
  </div>
  @livewireScripts
</body>

</html>