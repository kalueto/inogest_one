@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-white border-slate-200 text-slate-900 focus:border-accent focus:ring-accent/10 focus:ring-4 rounded-xl shadow-sm block w-full px-4 py-3 transition-all placeholder-slate-400']) }}>
