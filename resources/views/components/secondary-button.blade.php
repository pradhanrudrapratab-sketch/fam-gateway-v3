<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-[#1a1a1a] border border-white/10 rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-white/5 active:bg-white/10 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 focus:ring-offset-[#0a0a0a] transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
