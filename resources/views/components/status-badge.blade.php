@props([
    'status' => '',
    'label' => null,
])

@php
    $normalized = strtolower(trim((string)$status));
    
    $map = [
        // Active / Inactive
        'active' => ['class' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'label' => 'Aktif'],
        'aktif' => ['class' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'label' => 'Aktif'],
        'inactive' => ['class' => 'bg-slate-100 text-slate-600 border-slate-200', 'label' => 'Tidak Aktif'],
        'tidak aktif' => ['class' => 'bg-slate-100 text-slate-600 border-slate-200', 'label' => 'Tidak Aktif'],
        
        // Draft / Published / Closed
        'draft' => ['class' => 'bg-slate-100 text-slate-700 border-slate-200', 'label' => 'Draf'],
        'draf' => ['class' => 'bg-slate-100 text-slate-700 border-slate-200', 'label' => 'Draf'],
        'published' => ['class' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'label' => 'Diterbitkan'],
        'diterbitkan' => ['class' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'label' => 'Diterbitkan'],
        'open' => ['class' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'label' => 'Aktif'],
        'closed' => ['class' => 'bg-rose-50 text-rose-700 border-rose-200/70', 'label' => 'Ditutup'],
        'ditutup' => ['class' => 'bg-rose-50 text-rose-700 border-rose-200/70', 'label' => 'Ditutup'],
        
        // Exam / Attempt statuses
        'in_progress' => ['class' => 'bg-indigo-50 text-indigo-700 border-indigo-200/70', 'label' => 'Sedang Berlangsung'],
        'sedang berlangsung' => ['class' => 'bg-indigo-50 text-indigo-700 border-indigo-200/70', 'label' => 'Sedang Berlangsung'],
        'completed' => ['class' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'label' => 'Selesai'],
        'selesai' => ['class' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'label' => 'Selesai'],
        'needs_grading' => ['class' => 'bg-amber-50 text-amber-700 border-amber-200/70', 'label' => 'Perlu Dinilai'],
        'perlu dinilai' => ['class' => 'bg-amber-50 text-amber-700 border-amber-200/70', 'label' => 'Perlu Dinilai'],
        
        // Submission statuses
        'submitted' => ['class' => 'bg-indigo-50 text-indigo-700 border-indigo-200/70', 'label' => 'Dikumpulkan'],
        'dikumpulkan' => ['class' => 'bg-indigo-50 text-indigo-700 border-indigo-200/70', 'label' => 'Dikumpulkan'],
        'late' => ['class' => 'bg-rose-50 text-rose-700 border-rose-200/70', 'label' => 'Terlambat'],
        'terlambat' => ['class' => 'bg-rose-50 text-rose-700 border-rose-200/70', 'label' => 'Terlambat'],
        'pending' => ['class' => 'bg-amber-50 text-amber-700 border-amber-200/70', 'label' => 'Menunggu'],
        'menunggu' => ['class' => 'bg-amber-50 text-amber-700 border-amber-200/70', 'label' => 'Menunggu'],
        'graded' => ['class' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'label' => 'Sudah Dinilai'],
        'sudah dinilai' => ['class' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'label' => 'Sudah Dinilai'],
        'ungraded' => ['class' => 'bg-slate-100 text-slate-700 border-slate-200', 'label' => 'Belum Dinilai'],
        'belum dinilai' => ['class' => 'bg-slate-100 text-slate-700 border-slate-200', 'label' => 'Belum Dinilai'],
        
        // Pass / Fail
        'passed' => ['class' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'label' => 'Lulus'],
        'lulus' => ['class' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'label' => 'Lulus'],
        'failed' => ['class' => 'bg-rose-50 text-rose-700 border-rose-200/70', 'label' => 'Belum Lulus'],
        'belum lulus' => ['class' => 'bg-rose-50 text-rose-700 border-rose-200/70', 'label' => 'Belum Lulus'],

        // Question difficulty
        'easy' => ['class' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'label' => 'Mudah'],
        'mudah' => ['class' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'label' => 'Mudah'],
        'medium' => ['class' => 'bg-amber-50 text-amber-700 border-amber-200/70', 'label' => 'Sedang'],
        'sedang' => ['class' => 'bg-amber-50 text-amber-700 border-amber-200/70', 'label' => 'Sedang'],
        'hard' => ['class' => 'bg-rose-50 text-rose-700 border-rose-200/70', 'label' => 'Sulit'],
        'sulit' => ['class' => 'bg-rose-50 text-rose-700 border-rose-200/70', 'label' => 'Sulit'],
    ];

    $matched = $map[$normalized] ?? [
        'class' => 'bg-slate-100 text-slate-700 border-slate-200',
        'label' => ucfirst($status)
    ];

    $displayLabel = $label ?? $matched['label'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border ' . $matched['class']]) }}>
    {{ $displayLabel }}
</span>

