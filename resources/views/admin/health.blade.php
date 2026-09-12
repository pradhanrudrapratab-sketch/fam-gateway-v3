@extends('admin.layout')

@section('content')
<div class="mb-10 animate-[fadeIn_0.5s_ease]">
    <h1 class="text-4xl font-extrabold text-white flex items-center gap-3 tracking-tight">System Health</h1>
    <p class="text-gray-400 mt-2 text-base">Monitor background jobs, queue size, and IMAP listeners.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
    <div class="glass-card p-6 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300 hover:shadow-[0_10px_40px_-10px_rgba(59,130,246,0.2)] hover:border-blue-500/30 animate-[fadeIn_0.5s_ease_backwards]">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 group-hover:scale-110 transition-all duration-500"></div>
        <div class="text-xs font-bold uppercase text-gray-400 tracking-widest flex justify-between items-center group-hover:text-blue-400 transition-colors">
            Pending Queue Jobs
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
        </div>
        <div class="text-4xl font-black text-white mt-4 tracking-tight flex items-end gap-2">
            {{ number_format($jobs) }}
            <span class="text-sm font-medium text-slate-500 mb-1">Jobs waiting</span>
        </div>
    </div>

    <div class="glass-card p-6 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300 hover:shadow-[0_10px_40px_-10px_rgba(239,68,68,0.2)] hover:border-red-500/30 animate-[fadeIn_0.5s_ease_backwards]" style="animation-delay: 0.1s">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-500/10 rounded-full blur-2xl group-hover:bg-red-500/20 group-hover:scale-110 transition-all duration-500"></div>
        <div class="text-xs font-bold uppercase text-gray-400 tracking-widest flex justify-between items-center group-hover:text-red-400 transition-colors">
            Failed Jobs
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
        </div>
        <div class="text-4xl font-black {{ $failedJobs > 0 ? 'text-red-500' : 'text-white' }} mt-4 tracking-tight flex items-end gap-2">
            {{ number_format($failedJobs) }}
            <span class="text-sm font-medium text-slate-500 mb-1">Errors</span>
        </div>
    </div>
</div>

<div class="glass-card overflow-hidden p-6 animate-[fadeIn_0.5s_ease_backwards]" style="animation-delay: 0.2s">
    <h2 class="text-xl font-bold text-white mb-6">Service Status</h2>
    
    <div class="space-y-4">
        <!-- Database -->
        <div class="flex items-center justify-between p-4 rounded-xl bg-white/[0.02] border border-white/5">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-lg bg-emerald-500/10 text-emerald-500 flex items-center justify-center border border-emerald-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path></svg>
                </div>
                <div>
                    <div class="font-bold text-white text-sm">Database</div>
                    <div class="text-xs text-slate-500">PostgreSQL Connection</div>
                </div>
            </div>
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-md bg-emerald-500/10 text-emerald-400 text-xs font-bold border border-emerald-500/20 uppercase tracking-widest">
                <div class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-[0_0_5px_#34d399]"></div> Online
            </div>
        </div>

        <!-- IMAP Polling -->
        <div class="flex items-center justify-between p-4 rounded-xl bg-white/[0.02] border border-white/5">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-lg bg-amber-500/10 text-amber-500 flex items-center justify-center border border-amber-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><polyline points="3 7 12 13 21 7"></polyline></svg>
                </div>
                <div>
                    <div class="font-bold text-white text-sm">IMAP Polling (Email Parsing)</div>
                    <div class="text-xs text-slate-500">Checking emails for payment confirmations</div>
                </div>
            </div>
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-md bg-emerald-500/10 text-emerald-400 text-xs font-bold border border-emerald-500/20 uppercase tracking-widest">
                <div class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-[0_0_5px_#34d399]"></div> Active
            </div>
        </div>

        <!-- Webhook Dispatcher -->
        <div class="flex items-center justify-between p-4 rounded-xl bg-white/[0.02] border border-white/5">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-lg bg-blue-500/10 text-blue-500 flex items-center justify-center border border-blue-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <div>
                    <div class="font-bold text-white text-sm">Webhook Dispatcher</div>
                    <div class="text-xs text-slate-500">Sending hooks to merchants</div>
                </div>
            </div>
            @if($jobs > 10)
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-md bg-amber-500/10 text-amber-500 text-xs font-bold border border-amber-500/20 uppercase tracking-widest">
                    <div class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></div> Backlogged
                </div>
            @else
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-md bg-emerald-500/10 text-emerald-400 text-xs font-bold border border-emerald-500/20 uppercase tracking-widest">
                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-[0_0_5px_#34d399]"></div> Active
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
