<nav x-data="{ open: false }" class="bg-black/80 backdrop-blur-xl border-b border-white/10 sticky top-0 z-50 transition-all">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-1 group">
                        <span class="text-2xl font-black tracking-tighter text-white">
                            FAM<em class="text-amber-500 not-italic">API</em>
                        </span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden sm:flex space-x-8 items-center h-full">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('dashboard') ? 'border-amber-500 text-white' : 'border-transparent text-slate-400 hover:border-white/30 hover:text-white' }} text-sm font-bold transition duration-150 ease-in-out h-full">
                        {{ __('Dashboard') }}
                    </a>
                    <a href="#" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-slate-400 hover:border-white/30 hover:text-white text-sm font-bold transition duration-150 ease-in-out h-full">
                        Transactions
                    </a>
                    <a href="#" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-slate-400 hover:border-white/30 hover:text-white text-sm font-bold transition duration-150 ease-in-out h-full">
                        API Keys
                    </a>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="relative" x-data="{ dropdownOpen: false }" @click.away="dropdownOpen = false">
                    <button @click="dropdownOpen = !dropdownOpen" class="inline-flex items-center px-4 py-2 border border-white/10 rounded-full text-sm font-bold text-white bg-[#1a1a1a] hover:bg-[#252525] focus:outline-none transition-all gap-2">
                        <div class="w-6 h-6 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center text-black font-black text-xs">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div>{{ Auth::user()->name }}</div>

                        <svg class="fill-current h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div x-show="dropdownOpen" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-48 rounded-xl shadow-2xl bg-[#1a1a1a] border border-white/10 py-1 z-50"
                         style="display: none;">
                        
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-300 hover:bg-white/5 hover:text-white font-medium transition-colors">
                            {{ __('Profile') }}
                        </a>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 hover:text-red-300 font-medium transition-colors">
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-white hover:bg-white/5 focus:outline-none focus:bg-white/5 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#0a0a0a] border-b border-white/10">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="block ps-3 pe-4 py-2 border-l-4 {{ request()->routeIs('dashboard') ? 'border-amber-500 text-white bg-amber-500/10' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }} text-base font-bold transition duration-150 ease-in-out">
                {{ __('Dashboard') }}
            </a>
            <a href="#" class="block ps-3 pe-4 py-2 border-l-4 border-transparent text-slate-400 hover:bg-white/5 hover:text-white text-base font-bold transition duration-150 ease-in-out">
                Transactions
            </a>
        </div>

        <!-- Developer Links — keep these at the end of every burger menu -->
        <div class="px-4 py-4 border-t border-white/10">
            <div class="text-[10px] font-black text-slate-600 uppercase tracking-widest mb-3">Developer</div>
            <div class="space-y-1">
                <a href="https://mrkanha.likesyou.org" target="_blank" rel="noopener noreferrer" class="block px-3 py-2 text-sm font-semibold text-slate-400 hover:text-white hover:bg-white/5 rounded-lg">Developer Portfolio</a>
                <a href="https://instagram.com/mrkrishna.in" target="_blank" rel="noopener noreferrer" class="block px-3 py-2 text-sm font-semibold text-slate-400 hover:text-white hover:bg-white/5 rounded-lg">Developer Social Media · @mrkrishna.in</a>
            </div>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-white/10">
            <div class="px-4">
                <div class="font-bold text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-slate-400">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <a href="{{ route('profile.edit') }}" class="block ps-3 pe-4 py-2 text-base font-medium text-slate-400 hover:text-white hover:bg-white/5 transition duration-150 ease-in-out">
                    {{ __('Profile') }}
                </a>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left ps-3 pe-4 py-2 text-base font-medium text-red-400 hover:text-red-300 hover:bg-red-500/10 transition duration-150 ease-in-out">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
