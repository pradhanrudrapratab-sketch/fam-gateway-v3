<x-app-layout>
    <div class="p-8 max-w-[1200px] mx-auto space-y-8">
        
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-white">Transactions</h1>
                <p class="text-[15px] text-slate-400 mt-1 font-medium">View, search, and manage your payment history.</p>
            </div>
            
            <button onclick="window.print()" class="bg-amber-500 text-black text-sm font-black px-4 py-2 rounded-lg hover:bg-amber-400 hover:-translate-y-0.5 transition-all shadow-[0_0_15px_rgba(245,158,11,0.2)]">
                Export Data
            </button>
        </div>

        <!-- 3 Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Success -->
            <div class="glass-panel rounded-2xl p-6 flex flex-col justify-between h-[140px] relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 transition-all"></div>
                <div class="flex items-start justify-between relative z-10">
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-widest">Success</div>
                    <div class="w-10 h-10 rounded-xl bg-blue-500 text-white flex items-center justify-center shadow-[0_0_20px_rgba(59,130,246,0.3)]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="text-[2rem] font-black text-white leading-none relative z-10">{{ number_format($successCount) }}</div>
            </div>

            <!-- Failed -->
            <div class="glass-panel rounded-2xl p-6 flex flex-col justify-between h-[140px] relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-500/10 rounded-full blur-2xl group-hover:bg-red-500/20 transition-all"></div>
                <div class="flex items-start justify-between relative z-10">
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-widest">Failed</div>
                    <div class="w-10 h-10 rounded-xl bg-red-500 text-white flex items-center justify-center shadow-[0_0_20px_rgba(239,68,68,0.3)]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="text-[2rem] font-black text-white leading-none relative z-10">{{ number_format($failedCount) }}</div>
            </div>

            <!-- Filtered Revenue -->
            <div class="glass-panel rounded-2xl p-6 flex flex-col justify-between h-[140px] relative overflow-hidden group border border-emerald-500/20 bg-emerald-500/5">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-500/20 rounded-full blur-3xl group-hover:bg-emerald-500/30 transition-all"></div>
                <div class="flex items-start justify-between relative z-10">
                    <div class="text-xs font-bold text-emerald-500/80 uppercase tracking-widest">Total Revenue</div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center shadow-[0_0_20px_rgba(16,185,129,0.3)]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </div>
                </div>
                <div class="text-[2rem] font-black text-emerald-400 leading-none relative z-10">₹{{ number_format($revenue / 100, 2) }}</div>
            </div>
        </div>

        <!-- Filter & Table Panel -->
        <div class="glass-panel rounded-2xl shadow-2xl flex flex-col overflow-hidden">
            <!-- Filter Tabs -->
            <div class="p-6 border-b border-white/5 overflow-x-auto scrollbar-hide">
                <div class="flex gap-2 min-w-max">
                    <a href="{{ route('transactions') }}" class="px-4 py-2 {{ !request('filter') ? 'bg-amber-500 text-black' : 'bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white' }} font-bold text-sm rounded-xl transition-colors border border-transparent">All Time</a>
                    <a href="{{ route('transactions', ['filter' => 'today']) }}" class="px-4 py-2 {{ request('filter') == 'today' ? 'bg-amber-500 text-black' : 'bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white' }} font-bold text-sm rounded-xl transition-colors border border-transparent">Today</a>
                    <a href="{{ route('transactions', ['filter' => 'yesterday']) }}" class="px-4 py-2 {{ request('filter') == 'yesterday' ? 'bg-amber-500 text-black' : 'bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white' }} font-bold text-sm rounded-xl transition-colors border border-transparent">Yesterday</a>
                    <a href="{{ route('transactions', ['filter' => 'last7']) }}" class="px-4 py-2 {{ request('filter') == 'last7' ? 'bg-amber-500 text-black' : 'bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white' }} font-bold text-sm rounded-xl transition-colors border border-transparent">Last 7 Days</a>
                    <a href="{{ route('transactions', ['filter' => 'month']) }}" class="px-4 py-2 {{ request('filter') == 'month' ? 'bg-amber-500 text-black' : 'bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white' }} font-bold text-sm rounded-xl transition-colors border border-transparent">1 Month</a>
                </div>
            </div>

            <!-- Search & Controls -->
            <form method="GET" action="{{ route('transactions') }}" class="p-6 border-b border-white/5 flex flex-col sm:flex-row items-center justify-between gap-4">
                @if(request('filter'))
                    <input type="hidden" name="filter" value="{{ request('filter') }}">
                @endif
                <div class="relative w-full sm:max-w-md flex gap-3">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" class="bg-[#0a0a0a] border border-white/10 text-white rounded-xl pl-10 pr-4 py-2.5 w-full focus:ring-amber-500 focus:border-amber-500 text-sm placeholder-slate-500" placeholder="Search Order ID, UTR, Name...">
                    </div>
                    <button type="submit" class="bg-white/10 hover:bg-white/20 text-white px-4 rounded-xl font-bold transition-colors">Search</button>
                    @if(request('search'))
                        <a href="{{ route('transactions', ['filter' => request('filter')]) }}" class="bg-rose-500/20 text-rose-500 hover:bg-rose-500/30 px-4 py-2.5 rounded-xl font-bold transition-colors flex items-center">Clear</a>
                    @endif
                </div>
            </form>

            @if($transactions->isEmpty())
                <!-- Empty State Area -->
                <div class="flex flex-col items-center justify-center py-24 text-center">
                    <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mb-4 text-slate-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-1">No transactions found</h3>
                    <p class="text-sm text-slate-400 font-medium max-w-sm mx-auto">No payments match your current search and filters. Try adjusting your criteria.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="bg-white/5 border-b border-white/10 text-xs uppercase font-bold text-slate-400">
                            <tr>
                                <th class="px-6 py-4">Transaction Details</th>
                                <th class="px-6 py-4">Amount</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Customer Info</th>
                                <th class="px-6 py-4">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach($transactions as $txn)
                            <tr class="hover:bg-white/[0.02] transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-mono text-white font-bold mb-1">{{ $txn->order_id }}</div>
                                    <div class="text-xs text-slate-500 font-mono">UTR: {{ $txn->utr ?? 'N/A' }}</div>
                                </td>
                                <td class="px-6 py-4 font-black text-white">₹{{ number_format($txn->amount / 100, 2) }}</td>
                                <td class="px-6 py-4">
                                    @if($txn->status == 'success')
                                        <span class="bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 text-xs font-bold px-3 py-1 rounded-full flex items-center w-max gap-1.5">
                                            <div class="w-1.5 h-1.5 rounded-full bg-emerald-400"></div> Success
                                        </span>
                                    @elseif($txn->status == 'failed')
                                        <span class="bg-rose-500/20 text-rose-400 border border-rose-500/30 text-xs font-bold px-3 py-1 rounded-full flex items-center w-max gap-1.5">
                                            <div class="w-1.5 h-1.5 rounded-full bg-rose-400"></div> Failed
                                        </span>
                                    @else
                                        <span class="bg-amber-500/20 text-amber-500 border border-amber-500/30 text-xs font-bold px-3 py-1 rounded-full flex items-center w-max gap-1.5">
                                            <div class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></div> Pending
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-white font-bold">{{ $txn->sender_name ?? 'Unknown' }}</div>
                                    <div class="text-xs text-slate-500">{{ $txn->payment_time ? \Carbon\Carbon::parse($txn->payment_time)->format('M d, h:i A') : '-' }}</div>
                                </td>
                                <td class="px-6 py-4 text-slate-500 font-medium">{{ $txn->created_at->format('M d, Y') }}<br><span class="text-xs">{{ $txn->created_at->format('h:i A') }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if($transactions->hasPages())
                    <div class="p-6 border-t border-white/5">
                        {{ $transactions->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
