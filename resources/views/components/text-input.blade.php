@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-[#121212] border border-white/10 text-white focus:border-amber-500 focus:ring-amber-500 rounded-xl shadow-sm']) }}>
