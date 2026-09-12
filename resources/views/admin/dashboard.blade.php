@extends('admin.layout')

@section('content')
<div class="mb-10 animate-[fadeIn_0.5s_ease]">
    <h1 class="text-4xl font-extrabold text-white flex items-center gap-3 tracking-tight">Admin Dashboard</h1>
    <p class="text-gray-400 mt-2 text-base">Overview of platform statistics and recent activities.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="glass-card p-6 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300 hover:shadow-[0_10px_40px_-10px_rgba(239,68,68,0.2)] hover:border-red-500/30 animate-[fadeIn_0.5s_ease_backwards]">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-500/10 rounded-full blur-2xl group-hover:bg-red-500/20 group-hover:scale-110 transition-all duration-500"></div>
        <div class="text-xs font-bold uppercase text-gray-400 tracking-widest flex justify-between items-center group-hover:text-red-400 transition-colors">
            Total Users
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        </div>
        <div class="text-4xl font-black text-white mt-4 tracking-tight">{{ number_format($stats['total_users']) }}</div>
    </div>

    <div class="glass-card p-6 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300 hover:shadow-[0_10px_40px_-10px_rgba(239,68,68,0.2)] hover:border-red-500/30 animate-[fadeIn_0.5s_ease_backwards]" style="animation-delay: 0.1s">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-500/10 rounded-full blur-2xl group-hover:bg-red-500/20 group-hover:scale-110 transition-all duration-500"></div>
        <div class="text-xs font-bold uppercase text-gray-400 tracking-widest flex justify-between items-center group-hover:text-red-400 transition-colors">
            Active APIs
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        </div>
        <div class="text-4xl font-black text-white mt-4 tracking-tight">{{ number_format($stats['active_apis']) }}</div>
    </div>

    <div class="glass-card p-6 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300 hover:shadow-[0_10px_40px_-10px_rgba(59,130,246,0.2)] hover:border-blue-500/30 animate-[fadeIn_0.5s_ease_backwards]" style="animation-delay: 0.15s">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 group-hover:scale-110 transition-all duration-500"></div>
        <div class="text-xs font-bold uppercase text-gray-400 tracking-widest flex justify-between items-center group-hover:text-blue-400 transition-colors">
            Total Transactions
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
        </div>
        <div class="text-4xl font-black text-white mt-4 tracking-tight">{{ number_format($stats['total_transactions']) }}</div>
    </div>

    <div class="glass-card p-6 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300 hover:shadow-[0_10px_40px_-10px_rgba(245,158,11,0.3)] hover:border-amber-500/40 animate-[fadeIn_0.5s_ease_backwards] bg-amber-500/5" style="animation-delay: 0.2s">
        <div class="absolute -right-4 -top-4 w-32 h-32 bg-amber-500/10 rounded-full blur-3xl group-hover:bg-amber-500/20 group-hover:scale-110 transition-all duration-500"></div>
        <div class="text-xs font-black uppercase text-amber-500 tracking-widest flex justify-between items-center">
            Total Revenue
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
        </div>
        <div class="text-4xl font-black text-amber-400 mt-4 tracking-tight drop-shadow-[0_0_10px_rgba(245,158,11,0.3)]">₹{{ number_format($stats['total_revenue'], 2) }}</div>
    </div>
</div>

<div class="glass-card overflow-hidden animate-[fadeIn_0.5s_ease_backwards]" style="animation-delay: 0.3s">
    <div class="p-6 border-b border-white/10">
        <h2 class="text-xl font-bold text-white flex items-center gap-2">Recent Transactions</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-white/10">
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Date</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">User</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Amount</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($recentOrders as $order)
                <tr class="hover:bg-white/[0.02] transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-400">{{ $order->created_at->format('M d, Y H:i') }}</td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-white">{{ $order->user->name ?? 'Unknown' }}</div>
                        <div class="text-xs text-gray-500">{{ $order->user->email ?? '' }}</div>
                    </td>
                    <td class="px-6 py-4 font-black text-amber-500">₹{{ number_format($order->amount / 100, 2) }}</td>
                    <td class="px-6 py-4">
                        @if($order->status == 'success')
                            <span class="bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 text-xs font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">Success</span>
                        @elseif($order->status == 'failed')
                            <span class="bg-red-500/15 text-red-400 border border-red-500/30 text-xs font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">Failed</span>
                        @else
                            <span class="bg-amber-500/15 text-amber-400 border border-amber-500/30 text-xs font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">Pending</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-gray-500">No recent transactions found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
