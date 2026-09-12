<x-app-layout>
    <div x-data="{ showModal: false }" class="p-8 max-w-[1200px] mx-auto space-y-8">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-white">Payment Links</h1>
                <p class="text-[15px] text-slate-400 mt-1 font-medium">Create and manage links to collect payments without coding.</p>
            </div>
            <button @click="showModal = true" class="bg-amber-500 text-black text-sm font-black px-4 py-2 rounded-lg hover:bg-amber-400 transition-all shadow-[0_0_15px_rgba(245,158,11,0.2)]">
                + Create Link
            </button>
        </div>

        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-3 rounded-xl mb-4 font-bold">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-rose-500/10 border border-rose-500/20 text-rose-400 px-4 py-3 rounded-xl mb-4 font-bold">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if($links->isEmpty())
            <div class="bg-white/5 rounded-2xl p-6 border border-white/10 min-h-[400px] flex flex-col items-center justify-center text-center">
                <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mb-4 text-slate-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                </div>
                <p class="text-lg font-bold text-slate-400">No payment links created.</p>
                <p class="text-sm text-slate-500 mt-1 font-medium">Create your first payment link to start collecting payments.</p>
            </div>
        @else
            <div class="bg-[#0a0a0a] border border-white/10 rounded-2xl overflow-hidden">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-white/5 border-b border-white/10 text-xs uppercase font-bold text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Link Details</th>
                            <th class="px-6 py-4">Amount</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Created At</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach($links as $link)
                        <tr class="hover:bg-white/[0.02] transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-mono text-emerald-400 font-bold mb-1">{{ url('/pay/' . $link->slug) }}</div>
                                <div class="text-xs text-slate-500 truncate max-w-[200px]">{{ $link->redirect_url ?? 'No redirect URL' }}</div>
                            </td>
                            <td class="px-6 py-4 font-bold text-white">₹{{ number_format($link->amount / 100, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="{{ $link->status === 'active' ? 'bg-emerald-500/20 text-emerald-500 border-emerald-500/30' : 'bg-slate-500/20 text-slate-400 border-slate-500/30' }} border text-xs font-bold px-3 py-1 rounded-full">
                                    {{ ucfirst($link->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-500 font-medium">{{ $link->created_at->format('M d, Y h:i A') }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" onclick="navigator.clipboard.writeText('{{ url('/pay/' . $link->slug) }}'); this.textContent='Copied!'" class="text-slate-400 hover:text-white bg-white/5 hover:bg-white/10 px-3 py-1.5 rounded-lg font-bold text-xs transition-colors">Copy</button>
                                    <form method="POST" action="{{ route('payment-links.toggle', $link) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="{{ $link->status === 'active' ? 'text-amber-500 bg-amber-500/10 hover:bg-amber-500/20' : 'text-emerald-500 bg-emerald-500/10 hover:bg-emerald-500/20' }} px-3 py-1.5 rounded-lg font-bold text-xs transition-colors">{{ $link->status === 'active' ? 'Disable' : 'Enable' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('payment-links.destroy', $link) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-500 hover:text-rose-400 bg-rose-500/10 hover:bg-rose-500/20 px-3 py-1.5 rounded-lg font-bold text-xs transition-colors">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- Modal -->
        <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0" style="display: none;">
            <div x-show="showModal" class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" @click="showModal = false"></div>
            
            <div class="relative bg-[#0a0a0a] border border-white/10 rounded-2xl shadow-2xl w-full max-w-lg p-8 transform transition-all">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-white">Create Payment Link</h3>
                    <button @click="showModal = false" class="text-slate-500 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('payment-links.store') }}">
                    @csrf
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-300 mb-2">Amount (₹)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-500 font-bold">₹</span>
                                <input type="number" name="amount" required min="1" step="0.01" placeholder="e.g. 150" class="w-full bg-white/5 border border-white/10 text-white rounded-xl pl-10 pr-4 py-3 focus:ring-amber-500 focus:border-amber-500 outline-none">
                            </div>
                            <p class="text-xs text-slate-500 mt-2 font-medium">Enter amount in Rupees (e.g. 150 for ₹150)</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-slate-300 mb-2">Redirect URL (Optional)</label>
                            <input type="url" name="redirect_url" placeholder="https://yoursite.com/success" class="w-full bg-white/5 border border-white/10 text-white rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500 outline-none">
                            <p class="text-xs text-slate-500 mt-2 font-medium">Customer will be redirected here after successful payment.</p>
                        </div>
                        
                        <div class="pt-4 border-t border-white/10 flex gap-3">
                            <button type="button" @click="showModal = false" class="flex-1 bg-white/5 text-white font-bold py-3 px-4 rounded-xl hover:bg-white/10 transition-colors">Cancel</button>
                            <button type="submit" class="flex-1 bg-amber-500 text-black font-bold py-3 px-4 rounded-xl hover:bg-amber-400 transition-colors shadow-[0_0_15px_rgba(245,158,11,0.2)]">Create Link</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
