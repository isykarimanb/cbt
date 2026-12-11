<div class="space-y-6 max-w-4xl mx-auto">
  {{-- ===== BACK NAVIGATION & BREADCRUMB ===== --}}
  <div class="flex items-center justify-between">
    <a href="{{ route('student.materials') }}"
      class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-indigo-600 bg-white border border-slate-200/80 px-4 py-2 rounded-2xl shadow-xs transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
      <span>Kembali ke Materi</span>
    </a>

    <span class="inline-flex items-center rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-bold text-indigo-700">
      {{ $material->subject?->name ?? 'Mata Pelajaran' }}
    </span>
  </div>

  {{-- ===== MATERIAL TITLE & INFO HEADER ===== --}}
  <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
    <div class="flex items-start gap-4">
      @php
        $typeIcons = [
          'video'    => ['bg' => 'bg-rose-50 text-rose-600 border-rose-100', 'icon' => '🎬', 'name' => 'Video Pembelajaran'],
          'audio'    => ['bg' => 'bg-purple-50 text-purple-600 border-purple-100', 'icon' => '🎵', 'name' => 'Audio Penjelasan'],
          'link'     => ['bg' => 'bg-sky-50 text-sky-600 border-sky-100', 'icon' => '🔗', 'name' => 'Tautan Eksternal'],
          'text'     => ['bg' => 'bg-amber-50 text-amber-600 border-amber-100', 'icon' => '📝', 'name' => 'Artikel & Teks'],
          'document' => ['bg' => 'bg-indigo-50 text-indigo-600 border-indigo-100', 'icon' => '📄', 'name' => 'Dokumen Materi'],
        ];
        $ti = $typeIcons[$material->type] ?? $typeIcons['document'];
      @endphp
      <div class="w-14 h-14 rounded-2xl {{ $ti['bg'] }} border flex items-center justify-center text-2xl flex-shrink-0 shadow-xs">
        {{ $ti['icon'] }}
      </div>

      <div class="flex-1 min-w-0">
        <div class="flex items-center gap-2 mb-1 flex-wrap">
          <span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $ti['bg'] }} border">
            {{ $ti['name'] }}
          </span>
          <span class="text-xs text-slate-400">·</span>
          <span class="text-xs text-slate-500 font-medium">{{ $material->created_at->translatedFormat('l, d F Y') }}</span>
        </div>
        <h1 class="text-xl sm:text-2xl font-black text-slate-900 leading-tight">
          {{ $material->title }}
        </h1>
        <p class="text-xs text-slate-500 mt-2 flex items-center gap-1.5">
          <span>Oleh:</span>
          <strong class="text-slate-800">{{ $material->teacher?->user?->name ?? 'Tutor Pengampu' }}</strong>
          @if($material->classroom)
            <span class="text-slate-300">|</span>
            <span>Khusus Kelas: <strong>{{ $material->classroom->name }}</strong></span>
          @endif
        </p>
      </div>
    </div>

    @if($material->description)
      <div class="mt-6 p-4 rounded-2xl bg-slate-50 border border-slate-200/60">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Ringkasan / Petunjuk Belajar</p>
        <p class="text-sm text-slate-700 leading-relaxed">{{ $material->description }}</p>
      </div>
    @endif
  </div>

  {{-- ===== CONTENT PREVIEW & INTERACTION ===== --}}
  <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
    @if($material->type === 'video' && $youtubeId)
      {{-- YouTube Embed --}}
      <div class="aspect-video w-full bg-slate-950">
        <iframe src="https://www.youtube.com/embed/{{ $youtubeId }}?rel=0" class="w-full h-full" frameborder="0"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
          allowfullscreen></iframe>
      </div>

    @elseif($material->type === 'video' && $material->file_url)
      {{-- External video link --}}
      <div class="p-10 text-center">
        <div class="w-16 h-16 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-3xl mx-auto mb-4 border border-rose-100">
          🎬
        </div>
        <h3 class="text-base font-bold text-slate-900 mb-1">Video Eksternal</h3>
        <p class="text-xs text-slate-500 mb-6 max-w-sm mx-auto">Video pembelajaran ini tersimpan pada layanan video eksternal.</p>
        <a href="{{ $material->file_url }}" target="_blank" rel="noopener"
          class="inline-flex items-center gap-2 rounded-2xl bg-rose-600 px-6 py-3 text-sm font-bold text-white hover:bg-rose-500 shadow-md shadow-rose-200 transition">
          <span>Tonton Video di Tab Baru</span>
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
        </a>
      </div>

    @elseif($material->type === 'document' && $material->file_path)
      @php
        $ext = pathinfo($material->file_path, PATHINFO_EXTENSION);
        $fileUrl = Storage::url($material->file_path);
      @endphp
      @if(strtolower($ext) === 'pdf')
        {{-- PDF Viewer Header --}}
        <div class="p-4 bg-slate-50 border-b border-slate-200/80 flex items-center justify-between">
          <div class="flex items-center gap-2 text-xs font-bold text-slate-700">
            <span class="text-base">📄</span>
            <span>Pratinjau Dokumen PDF</span>
          </div>
          <a href="{{ $fileUrl }}" download
            class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-4 py-2 text-xs font-bold text-white hover:bg-indigo-500 shadow-xs transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
            <span>Unduh File PDF</span>
          </a>
        </div>
        <iframe src="{{ $fileUrl }}#toolbar=1&navpanes=0" class="w-full bg-slate-100" style="height: 650px;" frameborder="0"></iframe>
      @else
        {{-- Other Document Type --}}
        <div class="p-12 text-center">
          <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-3xl mx-auto mb-4 border border-indigo-100">
            📄
          </div>
          <h3 class="text-base font-bold text-slate-900 mb-1">{{ strtoupper($ext) }} Berkas Materi</h3>
          <p class="text-xs text-slate-500 mb-6">{{ $material->title }}.{{ $ext }}</p>
          <a href="{{ $fileUrl }}" download
            class="inline-flex items-center gap-2 rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white hover:bg-indigo-500 shadow-md shadow-indigo-200 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
            <span>Unduh Berkas</span>
          </a>
        </div>
      @endif

    @elseif($material->type === 'text' && $material->content)
      {{-- Rich Text Content --}}
      <div class="p-6 sm:p-10">
        <div class="prose prose-slate max-w-none text-slate-800 leading-relaxed text-sm sm:text-base">
          {!! nl2br(e($material->content)) !!}
        </div>
      </div>

    @elseif($material->type === 'audio')
      {{-- Audio Player --}}
      <div class="p-8 sm:p-12 text-center">
        <div class="w-16 h-16 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-3xl mx-auto mb-4 border border-purple-100">
          🎵
        </div>
        <h3 class="text-base font-bold text-slate-900 mb-1">Putar Rekaman Audio</h3>
        <p class="text-xs text-slate-500 mb-6">Dengarkan materi pembelajaran dari tutor Anda.</p>
        <div class="max-w-md mx-auto p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
          <audio controls class="w-full">
            <source src="{{ $material->file_path ? Storage::url($material->file_path) : $material->file_url }}">
            Browser Anda tidak mendukung pemutar audio ini.
          </audio>
        </div>
      </div>

    @elseif($material->type === 'link' && $material->file_url)
      {{-- External Link --}}
      <div class="p-10 text-center">
        <div class="w-16 h-16 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-3xl mx-auto mb-4 border border-sky-100">
          🔗
        </div>
        <h3 class="text-base font-bold text-slate-900 mb-1">Tautan Sumber Belajar</h3>
        <p class="text-xs text-slate-500 mb-6 max-w-sm mx-auto">Materi ini tersedia di situs web atau referensi luar.</p>
        <a href="{{ $material->file_url }}" target="_blank" rel="noopener"
          class="inline-flex items-center gap-2 rounded-2xl bg-sky-600 px-6 py-3 text-sm font-bold text-white hover:bg-sky-500 shadow-md shadow-sky-200 transition">
          <span>Kunjungi Tautan Materi</span>
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
        </a>
      </div>
    @endif
  </div>
</div>