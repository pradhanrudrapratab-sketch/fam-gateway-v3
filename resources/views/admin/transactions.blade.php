@extends('admin.layout')

@section('content')
<div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4 animate-[fadeIn_0.5s_ease]">
    <div>
        <h1 class="text-4xl font-extrabold text-white flex items-center gap-3 tracking-tight">Global Transactions</h1>
        <p class="text-gray-400 mt-2 text-base">View all platform transactions across all users.</p>
    </div>
    
    <form action="{{ route('admin.transactions') }}" method="GET" class="relative">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search Order ID, UTR, Email..." class="bg-slate-800/50 border border-white/10 text-white text-sm rounded-xl pl-10 pr-4 py-2.5 focus:border-red-500/50 focus:ring-1 focus:ring-red-500/50 transition-all w-full md:w-64 outline-none">
    </form>
</div>

<div class="glass-card overflow-hidden animate-[fadeIn_0.5s_ease_backwards]" style="animation-delay: 0.1s">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-white/10 bg-white/[0.02]">
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Transaction Details</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">User Details</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Amount</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Status</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($transactions as $txn)
                <tr class="hover:bg-white/[0.02] transition-colors group">
                    <td class="px-6 py-4">
                        <div class="font-mono text-white font-bold mb-1">{{ $txn->order_id }}</div>
                        <div class="text-xs text-slate-500 font-mono flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                            UTR: {{ $txn->utr ?? 'N/A' }}
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-white text-sm">{{ $txn->user->name ?? 'Unknown' }}</div>
                        <div class="text-xs text-gray-500">{{ $txn->user->email ?? 'N/A' }}</div>
                    </td>
                    <td class="px-6 py-4 font-black text-white text-base">₹{{ number_format($txn->amount / 100, 2) }}</td>
                    <td class="px-6 py-4">
                        @if($txn->status == 'success')
                            <span class="bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 text-[11px] uppercase tracking-wider font-bold px-2.5 py-1 rounded-md">Success</span>
                        @elseif($txn->status == 'failed')
                            <span class="bg-red-500/15 text-red-400 border border-red-500/30 text-[11px] uppercase tracking-wider font-bold px-2.5 py-1 rounded-md">Failed</span>
                        @else
                            <span class="bg-amber-500/15 text-amber-400 border border-amber-500/30 text-[11px] uppercase tracking-wider font-bold px-2.5 py-1 rounded-md">Pending</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-400">{{ $txn->created_at->format('M d, Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">No transactions found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
    <div class="p-4 border-t border-white/10 bg-black/20">
        {{ $transactions->links() }}
    </div>
    @endif
</div>
@endsection
