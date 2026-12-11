<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Masuk' }} — PKBM Bina Insan Kamil</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full antialiased font-sans text-slate-800">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Left Panel — PKBM Bina Insan Kamil Branding --}}
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-indigo-950 via-slate-900 to-blue-950 relative overflow-hidden text-white flex-col justify-between p-12 lg:p-16">
            {{-- Decorative Ambient Glows --}}
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-red-600/15 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 right-0 w-[30rem] h-[30rem] bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>

            {{-- Header / Logo --}}
            <div class="relative z-10">
                <a href="/" class="inline-flex items-center gap-3.5 group">
                    <img src="{{ asset('images/logo-pkbm.jpg') }}" alt="Logo PKBM Bina Insan Kamil" class="w-12 h-12 rounded-2xl object-contain bg-white p-1 shadow-lg border border-white/20">
                    <div>
                        <span class="text-xl font-black tracking-tight text-white block">PKBM Bina Insan Kamil</span>
                        <span class="block text-[11px] text-blue-200 uppercase tracking-widest font-bold">Sekolah Kesetaraan Paket A · B · C</span>
                    </div>
                </a>
            </div>

            {{-- Center Content & Illustration --}}
            <div class="relative z-10 my-auto py-8">
                <div class="inline-flex items-center gap-2 rounded-full bg-red-500/20 border border-red-400/30 px-3.5 py-1 text-xs font-bold text-red-200 mb-6">
                    <span class="flex h-2 w-2 rounded-full bg-red-400 animate-ping"></span>
                    <span>Cerdas — Berakhlak — Berbudaya</span>
                </div>

                <h1 class="text-3xl xl:text-4xl font-extrabold leading-tight text-white mb-4">
                    Pendidikan Kesetaraan Berkualitas,<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-200 via-white to-red-200">Merajut Masa Depan Mulia.</span>
                </h1>

                <p class="text-slate-300 text-sm xl:text-base max-w-md leading-relaxed mb-8">
                    Sistem pembelajaran digital dan evaluasi Computer Based Test (CBT) terpadu PKBM Bina Insan Kamil untuk menunjang pembelajaran mandiri, fleksibel, dan bermartabat.
                </p>

                {{-- Feature Badges --}}
                <div class="grid grid-cols-2 gap-3 max-w-md">
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/10 backdrop-blur-sm">
                        <div class="w-8 h-8 rounded-lg bg-blue-500/20 flex items-center justify-center text-blue-300">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="text-xs font-semibold text-slate-200">Ujian Modul & CBT</span>
                    </div>
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/10 backdrop-blur-sm">
                        <div class="w-8 h-8 rounded-lg bg-red-500/20 flex items-center justify-center text-red-300">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <span class="text-xs font-semibold text-slate-200">Modul Belajar Mandiri</span>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="relative z-10 text-xs text-slate-400 flex items-center justify-between border-t border-white/10 pt-4">
                <span>&copy; {{ date('Y') }} PKBM Bina Insan Kamil. Hak Cipta Dilindungi.</span>
                <span class="text-red-400 font-semibold">Cerdas · Berakhlak · Berbudaya</span>
            </div>
        </div>

        {{-- Right Panel — Form --}}
        <div class="flex-1 flex flex-col justify-center items-center p-6 sm:p-12 lg:p-16 bg-white min-h-screen lg:min-h-0">
            <div class="w-full max-w-md">
                {{-- Mobile Brand Header --}}
                <div class="lg:hidden flex items-center justify-center gap-2.5 mb-8">
                    <x-application-logo :showText="true" />
                </div>

                {{ $slot }}
            </div>
        </div>
    </div>
</body>

</html>