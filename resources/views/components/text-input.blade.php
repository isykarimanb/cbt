@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 rounded-xl shadow-sm text-sm text-slate-800 transition-all placeholder:text-slate-400 py-2.5 px-3.5 disabled:bg-slate-100 disabled:text-slate-400']) }}>
