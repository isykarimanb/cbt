<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PKBM Bina Insan Kamil — Portal Sekolah Kesetaraan & CBT</title>
  <meta name="description"
    content="Pusat Kegiatan Belajar Masyarakat (PKBM) Bina Insan Kamil. Penyelenggara pendidikan kesetaraan Paket A, Paket B, dan Paket C dengan kurikulum modern, modul mandiri, dan ujian CBT terintegrasi.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,500&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    .kk-gradient { background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 50%, #dc2626 100%); }
    .kk-text-gradient { background: linear-gradient(135deg, #2563eb, #dc2626); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    .kk-card-hover { transition: transform .2s ease, box-shadow .2s ease; }
    .kk-card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(37,99,235,.12); }
    @keyframes kk-float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-14px)} }
    .kk-float { animation: kk-float 5s ease-in-out infinite; }
    .kk-float-slow { animation: kk-float 7s ease-in-out infinite; }
    .dot-pattern { background-image: radial-gradient(circle, #2563eb20 1px, transparent 1px); background-size: 24px 24px; }
  </style>
</head>

<body class="antialiased bg-white text-slate-800">

  {{-- ===== NAVBAR ===== --}}
  <nav x-data="{ open: false }" class="fixed top-0 inset-x-0 z-50 bg-white/95 backdrop-blur-xl border-b border-slate-200/80 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20">
        {{-- Logo --}}
        <a href="/" class="flex items-center gap-3">
          <img src="{{ asset('images/logo-pkbm.jpg') }}" alt="Logo PKBM Bina Insan Kamil" class="w-12 h-12 object-contain bg-white rounded-xl p-0.5 shadow-sm border border-slate-200">
          <div>
            <span class="font-black text-slate-900 text-lg sm:text-xl leading-none block">PKBM Bina Insan Kamil</span>
            <span class="block text-[11px] text-red-600 font-extrabold leading-tight tracking-wider uppercase mt-0.5">Cerdas · Berakhlak · Berbudaya</span>
          </div>
        </a>

        {{-- Desktop Nav --}}
        <div class="hidden md:flex items-center gap-8">
          <a href="#program" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition-colors">Program Paket</a>
          <a href="#fitur" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition-colors">Fasilitas Digital</a>
          <a href="#peran" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition-colors">Portal Akses</a>
          <a href="#profil" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition-colors">Tentang Kami</a>
        </div>

        {{-- Auth buttons --}}
        <div class="flex items-center gap-3">
          @auth
            <a href="{{ url('/dashboard') }}"
              class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-blue-500 shadow-sm transition-colors">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2v0" /></svg>
              Dasbor Saya
            </a>
          @else
            <a href="{{ route('login') }}"
              class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-blue-700 to-indigo-700 px-5 py-2.5 text-sm font-bold text-white hover:from-blue-600 hover:to-indigo-600 shadow-md shadow-blue-200 transition-all">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" /></svg>
              Masuk ke Portal
            </a>
          @endauth
        </div>
      </div>
    </div>
  </nav>

  {{-- ===== HERO ===== --}}
  <section class="relative pt-28 pb-16 lg:pt-36 lg:pb-24 overflow-hidden">
    {{-- Dot background --}}
    <div class="absolute inset-0 dot-pattern opacity-40"></div>
    {{-- Decorative blob --}}
    <div class="absolute top-0 right-0 w-[600px] h-[600px] rounded-full bg-gradient-to-br from-blue-100 to-red-100 opacity-60 blur-3xl translate-x-40 -translate-y-20"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="lg:grid lg:grid-cols-2 lg:gap-16 items-center">
        {{-- Left: Text --}}
        <div class="mb-14 lg:mb-0">
          <div class="inline-flex items-center gap-2 rounded-full bg-red-50 border border-red-200 px-4 py-1.5 mb-6">
            <span class="w-2 h-2 rounded-full bg-red-600 animate-pulse"></span>
            <span class="text-xs font-bold text-red-700 uppercase tracking-wider">Sekolah Kesetaraan Berakhlak & Terpercaya</span>
          </div>
          <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-slate-900 leading-tight mb-6">
            Pendidikan Kesetaraan<br>
            <span class="kk-text-gradient">Unggul & Berakhlak</span><br>Untuk Semua
          </h1>
          <p class="text-base sm:text-lg text-slate-600 leading-relaxed mb-8 max-w-xl">
            Selamat datang di portal akademik <strong>PKBM Bina Insan Kamil</strong>. Kami memfasilitasi warga belajar Paket A, Paket B, dan Paket C dengan materi berkualitas, bimbingan tutor berpengalaman, serta evaluasi Computer Based Test (CBT) modern.
          </p>
          <div class="flex flex-wrap items-center gap-4">
            @auth
              <a href="{{ url('/dashboard') }}"
                class="inline-flex items-center gap-2 rounded-2xl kk-gradient px-7 py-3.5 text-base font-bold text-white shadow-lg shadow-blue-200 hover:shadow-blue-300 hover:scale-[1.02] transition-all">
                Buka Dasbor Saya
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
              </a>
            @else
              <a href="{{ route('login') }}"
                class="inline-flex items-center gap-2 rounded-2xl kk-gradient px-8 py-4 text-base font-bold text-white shadow-lg shadow-blue-200 hover:shadow-blue-300 hover:scale-[1.02] transition-all">
                Masuk ke Portal Pembelajaran
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
              </a>
            @endauth
          </div>

          {{-- Motto & Trust indicators --}}
          <div class="flex flex-wrap items-center gap-6 mt-10 pt-6 border-t border-slate-100">
            <div class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-700">
              <span class="w-3 h-3 rounded-full bg-blue-600 inline-block"></span>
              <span>Paket A (Setara SD)</span>
            </div>
            <div class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-700">
              <span class="w-3 h-3 rounded-full bg-indigo-600 inline-block"></span>
              <span>Paket B (Setara SMP)</span>
            </div>
            <div class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-700">
              <span class="w-3 h-3 rounded-full bg-red-600 inline-block"></span>
              <span>Paket C (Setara SMA)</span>
            </div>
          </div>
        </div>

        {{-- Right: Visual Card with Logo --}}
        <div class="relative hidden lg:block">
          <div class="kk-float relative z-10 bg-white rounded-3xl shadow-2xl border border-slate-100 p-7 max-w-md mx-auto">
            <div class="flex items-center justify-between pb-5 border-b border-slate-100 mb-5">
              <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-pkbm.jpg') }}" alt="Logo" class="w-12 h-12 object-contain rounded-xl p-0.5 bg-white border border-slate-200">
                <div>
                  <p class="text-xs font-bold text-red-600 uppercase tracking-wider">PKBM BINA INSAN KAMIL</p>
                  <p class="text-base font-black text-slate-900">Portal Warga Belajar</p>
                </div>
              </div>
              <span class="inline-flex items-center rounded-full bg-emerald-50 text-emerald-700 font-bold px-2.5 py-1 text-xs">Aktif</span>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-5">
              <div class="bg-blue-50/70 rounded-2xl p-3.5 text-center border border-blue-100">
                <p class="text-2xl font-black text-blue-700">Paket C</p>
                <p class="text-xs text-blue-600 font-semibold mt-0.5">Setara SMA</p>
              </div>
              <div class="bg-red-50/70 rounded-2xl p-3.5 text-center border border-red-100">
                <p class="text-2xl font-black text-red-700">CBT</p>
                <p class="text-xs text-red-600 font-semibold mt-0.5">Uji Kesetaraan</p>
              </div>
            </div>

            <div class="space-y-2.5">
              <div class="flex items-center gap-3 bg-slate-50 rounded-xl p-3 border border-slate-100">
                <div class="w-9 h-9 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">MOD</div>
                <div class="flex-1 min-w-0">
                  <p class="text-xs font-bold text-slate-900 truncate">Modul Mandiri & Penugasan</p>
                  <p class="text-[10px] text-slate-500">Materi dapat diunduh kapan saja</p>
                </div>
              </div>
              <div class="flex items-center gap-3 bg-slate-50 rounded-xl p-3 border border-slate-100">
                <div class="w-9 h-9 rounded-lg bg-red-100 text-red-600 flex items-center justify-center font-bold text-xs">CBT</div>
                <div class="flex-1 min-w-0">
                  <p class="text-xs font-bold text-slate-900 truncate">Ujian Modul & Evaluasi HOTS</p>
                  <p class="text-[10px] text-slate-500">Koreksi otomatis & terintegrasi</p>
                </div>
              </div>
            </div>
          </div>

          {{-- Floating badge cards --}}
          <div class="kk-float-slow absolute -top-4 -right-4 bg-white rounded-2xl shadow-xl border border-slate-100 px-4 py-3 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            </div>
            <div>
              <p class="text-xs font-black text-slate-900">Ijazah Resmi Nasional</p>
              <p class="text-[10px] text-slate-500">Kemendikbudristek RI</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ===== PROGRAM PENDIDIKAN KESETARAAN ===== --}}
  <section id="program" class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-14">
        <span class="inline-flex items-center rounded-full bg-blue-100 px-4 py-1 text-xs font-extrabold text-blue-700 uppercase tracking-wider mb-3">Jenjang Pendidikan</span>
        <h2 class="text-3xl sm:text-4xl font-black text-slate-900 mb-4">Pendidikan Kesetaraan PKBM</h2>
        <p class="text-slate-600 max-w-2xl mx-auto">Kami menyediakan jenjang pembelajaran non-formal yang diakui pemerintah dengan hak ijazah setara sekolah formal.</p>
      </div>

      <div class="grid md:grid-cols-3 gap-8">
        {{-- Paket A --}}
        <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm kk-card-hover flex flex-col justify-between">
          <div>
            <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center font-black text-lg mb-6">A</div>
            <h3 class="text-xl font-black text-slate-900 mb-2">Paket A (Setara SD)</h3>
            <p class="text-sm text-slate-600 leading-relaxed mb-6">Fokus pada literasi dasar, numerasi aplikatif, dan pembentukan akhlak mulia bagi warga belajar usia produktif maupun dewasa.</p>
            <ul class="space-y-2.5 text-xs text-slate-700 font-medium">
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Membaca, Menulis, dan Berhitung</li>
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Pendidikan Agama & Budi Pekerti</li>
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Pembelajaran Fleksibel & Ramah</li>
            </ul>
          </div>
        </div>

        {{-- Paket B --}}
        <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm kk-card-hover flex flex-col justify-between">
          <div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-black text-lg mb-6">B</div>
            <h3 class="text-xl font-black text-slate-900 mb-2">Paket B (Setara SMP)</h3>
            <p class="text-sm text-slate-600 leading-relaxed mb-6">Penguatan logika analitis, wawasan sains terapan, serta kemampuan komunikasi bahasa dan kemandirian belajar.</p>
            <ul class="space-y-2.5 text-xs text-slate-700 font-medium">
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Matematika Terapan & IPA Terpadu</li>
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Bahasa Indonesia & Bahasa Inggris</li>
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Keterampilan Vokasional Dasar</li>
            </ul>
          </div>
        </div>

        {{-- Paket C --}}
        <div class="bg-white rounded-3xl p-8 border-2 border-red-500 shadow-md kk-card-hover flex flex-col justify-between relative">
          <div class="absolute -top-3.5 right-6 bg-red-600 text-white text-[10px] font-extrabold uppercase px-3 py-1 rounded-full shadow-sm">Unggulan</div>
          <div>
            <div class="w-12 h-12 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center font-black text-lg mb-6">C</div>
            <h3 class="text-xl font-black text-slate-900 mb-2">Paket C (Setara SMA)</h3>
            <p class="text-sm text-slate-600 leading-relaxed mb-6">Persiapan matang untuk melanjutkan ke jenjang perguruan tinggi negeri/swasta atau peningkatan karir dan profesionalisme kerja.</p>
            <ul class="space-y-2.5 text-xs text-slate-700 font-medium">
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Pilihan Peminatan MIPA & IPS</li>
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Simulasi Tryout & Ujian CBT Komprehensif</li>
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Siap Masuk PTN / Dunia Kerja</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ===== FITUR PLATFORM ===== --}}
  <section id="fitur" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-14">
        <span class="inline-flex items-center rounded-full bg-red-100 px-4 py-1 text-xs font-extrabold text-red-700 uppercase tracking-wider mb-3">Teknologi Terpadu</span>
        <h2 class="text-3xl sm:text-4xl font-black text-slate-900 mb-4">Kemudahan Belajar di Mana Saja</h2>
        <p class="text-slate-600 max-w-xl mx-auto">Platform PKBM Bina Insan Kamil dirancang responsif, ringan, dan mudah digunakan dari ponsel cerdas maupun laptop.</p>
      </div>

      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @php
          $features = [
            ['icon'=>'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z', 'bg'=>'bg-blue-100', 'tc'=>'text-blue-600', 'title'=>'CBT Uji Modul & Kesetaraan', 'desc'=>'Pengerjaan ujian modul dan tryout secara online dengan timer akurat, acak soal, serta penilaian otomatis.'],
            ['icon'=>'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'bg'=>'bg-red-100', 'tc'=>'text-red-600', 'title'=>'Repositori Modul Pembelajaran', 'desc'=>'Modul pembelajaran mandiri dalam format PDF, video tutorial, serta audio penjelasan yang dapat diakses kapan pun.'],
            ['icon'=>'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z', 'bg'=>'bg-emerald-100', 'tc'=>'text-emerald-600', 'title'=>'Penugasan Terbimbing', 'desc'=>'Pengumpulan berkas tugas dan laporan proyek vokasional disertai ruang dialog langsung bersama tutor pengampu.'],
            ['icon'=>'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z', 'bg'=>'bg-indigo-100', 'tc'=>'text-indigo-600', 'title'=>'Transkrip Capaian Nilai', 'desc'=>'Rekapitulasi nilai ujian dan tugas secara transparan untuk memantau kelayakan kelulusan dan persiapan ijazah.'],
            ['icon'=>'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z', 'bg'=>'bg-amber-100', 'tc'=>'text-amber-600', 'title'=>'Warta & Informasi PKBM', 'desc'=>'Pengumuman resmi terkait jadwal tatap muka tutorial, gladi bersih ujian nasional, dan kegiatan ekstrakurikuler.'],
            ['icon'=>'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z', 'bg'=>'bg-teal-100', 'tc'=>'text-teal-600', 'title'=>'Pengawasan Anti-Kecurangan', 'desc'=>'Sistem deteksi perpindahan tab browser untuk menjaga integritas dan objektivitas asesmen warga belajar.'],
          ];
        @endphp

        @foreach($features as $f)
          <div class="kk-card-hover bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6">
            <div class="w-12 h-12 rounded-2xl {{ $f['bg'] }} flex items-center justify-center mb-4">
              <svg class="w-6 h-6 {{ $f['tc'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $f['icon'] }}" />
              </svg>
            </div>
            <h3 class="font-black text-slate-900 text-base mb-2">{{ $f['title'] }}</h3>
            <p class="text-sm text-slate-600 leading-relaxed">{{ $f['desc'] }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ===== PERAN PENGGUNA ===== --}}
  <section id="peran" class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-14">
        <span class="inline-flex items-center rounded-full bg-blue-100 px-4 py-1 text-xs font-extrabold text-blue-700 uppercase tracking-wider mb-3">Portal Akses</span>
        <h2 class="text-3xl sm:text-4xl font-black text-slate-900 mb-4">Satu Ekosistem Untuk Seluruh Civitas</h2>
        <p class="text-slate-600 max-w-xl mx-auto">Setiap peran mendapatkan akses dasbor yang dirancang spesifik untuk kelancaran kegiatan belajar mengajar.</p>
      </div>

      <div class="grid md:grid-cols-3 gap-8">
        {{-- Admin --}}
        <div class="rounded-3xl overflow-hidden border border-slate-200 shadow-md bg-white kk-card-hover">
          <div class="bg-gradient-to-br from-slate-900 to-blue-950 p-7 text-white">
            <h3 class="text-lg font-black mb-1">Pengelola / Admin PKBM</h3>
            <p class="text-slate-300 text-xs">Manajemen data kelembagaan, tutor, warga belajar, dan pelaporan Dapodik Kesetaraan.</p>
          </div>
          <div class="p-6">
            <ul class="space-y-3 text-xs font-semibold text-slate-700">
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Manajemen Rombongan Belajar Paket A/B/C</li>
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Pengaturan Kurikulum & Akun Pengguna</li>
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Publikasi Warta & Agenda Ujian</li>
            </ul>
          </div>
        </div>

        {{-- Tutor --}}
        <div class="rounded-3xl overflow-hidden border-2 border-blue-500 shadow-lg bg-white kk-card-hover">
          <div class="bg-gradient-to-br from-blue-700 to-indigo-900 p-7 text-white">
            <h3 class="text-lg font-black mb-1">Tutor / Pendidik</h3>
            <p class="text-blue-100 text-xs">Penyusunan modul ajar, bank soal asesmen, evaluasi penugasan, dan bimbingan belajar.</p>
          </div>
          <div class="p-6">
            <ul class="space-y-3 text-xs font-semibold text-slate-700">
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Unggah Modul Multi-Format (PDF, Video, Teks)</li>
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Perancangan Ujian CBT & Penilaian Esai</li>
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Monitoring Progres Warga Belajar</li>
            </ul>
          </div>
        </div>

        {{-- Warga Belajar --}}
        <div class="rounded-3xl overflow-hidden border border-slate-200 shadow-md bg-white kk-card-hover">
          <div class="bg-gradient-to-br from-red-600 to-rose-900 p-7 text-white">
            <h3 class="text-lg font-black mb-1">Warga Belajar (Siswa)</h3>
            <p class="text-red-100 text-xs">Belajar mandiri kapan saja, mengikuti ujian modul CBT, dan berinteraksi aktif dalam tugas.</p>
          </div>
          <div class="p-6">
            <ul class="space-y-3 text-xs font-semibold text-slate-700">
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Akses Modul & Materi Pembelajaran</li>
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Mengikuti Ujian Modul & Tryout Berbasis Komputer</li>
              <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Pengumpulan Tugas & Pemantauan Nilai</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ===== CTA & FOOTER ===== --}}
  <section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
      <div class="bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 rounded-3xl shadow-2xl p-10 sm:p-14 text-white relative overflow-hidden">
        <div class="w-20 h-20 rounded-3xl bg-white p-1.5 mx-auto mb-6 shadow-xl">
          <img src="{{ asset('images/logo-pkbm.jpg') }}" alt="Logo" class="w-full h-full object-contain">
        </div>
        <h2 class="text-2xl sm:text-4xl font-black mb-3">PKBM Bina Insan Kamil</h2>
        <p class="text-red-400 font-extrabold uppercase tracking-widest text-xs sm:text-sm mb-6">Cerdas — Berakhlak — Berbudaya</p>
        <p class="text-slate-300 text-sm sm:text-base max-w-lg mx-auto mb-8">
          Wujudkan masa depan cemerlang melalui pendidikan kesetaraan berkualitas. Masuk ke portal pembelajaran untuk melanjutkan belajar Anda.
        </p>
        <div>
          <a href="{{ route('login') }}"
            class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-blue-600 to-red-600 px-8 py-4 text-base font-bold text-white shadow-lg shadow-blue-900/50 hover:scale-[1.02] transition-all">
            Masuk ke Portal PKBM
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
          </a>
        </div>
      </div>
    </div>
  </section>

  {{-- Footer --}}
  <footer class="bg-slate-950 text-slate-400 py-10 border-t border-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <img src="{{ asset('images/logo-pkbm.jpg') }}" alt="Logo" class="w-8 h-8 object-contain rounded-lg bg-white p-0.5">
        <div>
          <span class="font-bold text-white text-sm block">PKBM Bina Insan Kamil</span>
          <span class="text-[10px] text-red-400 font-semibold block">Cerdas · Berakhlak · Berbudaya</span>
        </div>
      </div>
      <p class="text-xs text-slate-500">© {{ date('Y') }} PKBM Bina Insan Kamil. Hak Cipta Dilindungi.</p>
    </div>
  </footer>

</body>
</html>