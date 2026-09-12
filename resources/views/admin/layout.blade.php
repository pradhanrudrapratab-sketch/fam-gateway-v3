<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin — Fam API</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet"/>
    <style>
        body { 
            background: #0f172a; 
            color: #f8fafc; 
            font-family: 'Outfit', sans-serif;
        }
        .font-mono { font-family: 'Space Mono', monospace; }
        .bg-mesh {
            background-image: 
                radial-gradient(at 0% 0%, rgba(239, 68, 68, 0.08) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(30, 64, 175, 0.1) 0px, transparent 50%);
            background-attachment: fixed;
        }
        
        .sidebar {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255,255,255,0.08);
        }

        .nav-link {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .nav-link:hover { 
            color: #ffffff; 
            background: rgba(255, 255, 255, 0.05);
        }
        
        .nav-link.active { 
            color: #ef4444; 
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }
        
        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 1.5rem; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-card:hover { 
            border-color: rgba(239, 68, 68, 0.2); 
            transform: translateY(-2px); 
            box-shadow: 0 10px 40px -10px rgba(239,68,68,0.2); 
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #555; }

        /* Toast Animation */
        .toast-enter { transform: translateX(120%); opacity: 0; }
        .toast-show { transform: translateX(0); opacity: 1; }
    </style>
</head>
<body class="flex h-screen overflow-hidden antialiased selection:bg-red-500/30 selection:text-white bg-mesh">

    <!-- Sidebar -->
    <aside class="sidebar w-64 flex flex-col shrink-0 z-50 shadow-2xl relative">
        <div class="h-20 flex items-center px-6 border-b border-white/5 gap-3">
            <div class="w-10 h-10 rounded-xl bg-slate-800 text-red-500 font-mono font-bold text-lg flex items-center justify-center shadow-[0_0_15px_rgba(239,68,68,0.2)] border border-red-500/20">A</div>
            <div>
                <div class="font-extrabold text-lg leading-tight text-white tracking-tight">Super Admin</div>
                <div class="text-[10px] text-red-500 uppercase tracking-widest font-bold">Control Panel</div>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto px-4 py-6 space-y-8">
            <div>
                <div class="px-3 text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Overview</div>
                <div class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 font-semibold text-sm border border-transparent {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-5 h-5"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('admin.users') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 font-semibold text-sm border border-transparent {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-5 h-5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        Users
                    </a>
                    <a href="{{ route('admin.transactions') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 font-semibold text-sm border border-transparent {{ request()->routeIs('admin.transactions') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-5 h-5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        Transactions
                    </a>
                    <a href="{{ route('admin.redirect-analytics') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 font-semibold text-sm border border-transparent {{ request()->routeIs('admin.redirect-analytics') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-5 h-5"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path><path d="M3 6v12"></path></svg>
                        Redirect Analytics
                    </a>
                </div>
            </div>

            <div>
                <div class="px-3 text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">System</div>
                <div class="space-y-1">
                    <a href="{{ route('admin.landing-page') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 font-semibold text-sm border border-transparent {{ request()->routeIs('admin.landing-page*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-5 h-5"><rect x="3" y="4" width="18" height="16" rx="2"></rect><path d="M3 8h18M8 4v4M16 4v4"></path></svg>
                        Landing Page CMS
                    </a>
                    <a href="{{ route('admin.health') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 font-semibold text-sm border border-transparent {{ request()->routeIs('admin.health') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-5 h-5"><path d="M22 12h-4l-3 9L9 3l-3 9H2"></path></svg>
                        System Health
                    </a>
                </div>
            </div>

            <div>
                <div class="px-3 text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Personal Workspace</div>
                <div class="space-y-1">
                    <a href="{{ route('payment-links') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 font-semibold text-sm border border-transparent">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-5 h-5"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
                        Payment Links
                    </a>
                    <a href="{{ route('integrations') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 font-semibold text-sm border border-transparent">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-5 h-5"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
                        API Integrations
                    </a>
                    <a href="{{ route('webhooks') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 font-semibold text-sm border border-transparent">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-5 h-5"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                        Webhooks
                    </a>
                    <a href="{{ route('profile.edit') }}" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 font-semibold text-sm border border-transparent">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-5 h-5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        Profile Settings
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-auto p-4 border-t border-white/5 bg-slate-900/50">
            <div class="flex items-center gap-3 mb-4 px-2">
                @if(auth()->user()->avatar)
                    <img src="{{ auth()->user()->avatar }}" class="w-9 h-9 rounded-full object-cover border border-white/10 shrink-0" alt="Avatar">
                @else
                    <div class="w-9 h-9 rounded-full bg-slate-800 border border-white/10 text-red-500 font-bold flex items-center justify-center shrink-0">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                @endif
                <div class="flex-1 overflow-hidden">
                    <div class="font-bold text-sm text-white truncate">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</div>
                </div>
            </div>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full px-3 py-2.5 rounded-xl text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-all font-semibold text-sm border border-transparent hover:border-red-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto p-8 md:p-12 relative z-10">
        @yield('content')
    </main>

    <!-- Toast -->
    @if(session('success') || session('error'))
    <div id="toast" class="toast-enter fixed top-6 right-6 z-[1000] bg-slate-800/95 backdrop-blur-xl border border-white/10 border-l-4 {{ session('error') ? 'border-l-red-500' : 'border-l-emerald-500' }} rounded-xl py-4 px-6 shadow-2xl flex items-center gap-3 transition-all duration-500">
        <div class="text-xl">{{ session('error') ? '⚠️' : '✨' }}</div>
        <div class="font-bold text-white text-sm">{{ session('success') ?? session('error') }}</div>
    </div>
    <script>
        setTimeout(() => {
            const toast = document.getElementById('toast');
            toast.classList.remove('toast-enter');
            toast.classList.add('toast-show');
            setTimeout(() => {
                toast.classList.remove('toast-show');
                toast.classList.add('toast-enter');
            }, 4000);
        }, 100);
    </script>
    @endif

</body>
</html>
