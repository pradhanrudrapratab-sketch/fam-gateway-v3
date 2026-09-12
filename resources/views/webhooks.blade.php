<x-app-layout>
    <div class="p-8 max-w-[900px] mx-auto space-y-8">
        <div>
            <h1 class="text-2xl font-black text-white">Webhooks</h1>
            <p class="text-[15px] text-slate-400 mt-1 font-medium">Receive real-time HTTP notifications for payment events.</p>
        </div>

        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-3 rounded-xl mb-4 font-bold">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-rose-500/10 border border-rose-500/20 text-rose-400 px-4 py-3 rounded-xl mb-4 font-bold">
                {{ session('error') }}
            </div>
        @endif


        @if(session('new_webhook_secret'))
            <div class="bg-amber-500/10 border border-amber-500/30 text-amber-200 px-4 py-4 rounded-xl mb-4">
                <div class="font-black mb-1">Copy your webhook signing secret now</div>
                <p class="text-sm text-amber-100/80 mb-3">It is encrypted at rest and the full value is shown only once.</p>
                <div class="flex gap-2 items-center">
                    <code id="new-webhook-secret" class="flex-1 font-mono text-xs sm:text-sm break-all bg-black/30 p-3 rounded-lg">{{ session('new_webhook_secret') }}</code>
                    <button type="button" class="px-4 py-2 rounded-lg bg-amber-500 text-black font-black text-sm" onclick="navigator.clipboard.writeText(document.getElementById('new-webhook-secret').innerText); alert('Signing secret copied!')">Copy</button>
                </div>
            </div>
        @endif

        <!-- Webhook Settings Card -->
        <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
            <div class="p-8">
                <div class="flex items-center gap-3 mb-4">
                    <div class="text-indigo-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </div>
                    <h2 class="text-lg font-bold text-white">Webhook Settings</h2>
                </div>
                
                <p class="text-slate-400 text-sm mb-6 leading-relaxed">When a payment succeeds, FamAPI will send a signed HTTP POST to your server. Use this to fulfill orders automatically — even if the customer closes their browser.</p>

                @if($webhooks->isNotEmpty())
                    <div class="mb-6 space-y-3">
                        <label class="block text-sm font-bold text-slate-300">Active Endpoints</label>
                        @foreach($webhooks as $webhook)
                            <div class="flex items-center justify-between bg-[#0a0a0a] border border-white/5 rounded-xl p-3">
                                <div class="flex items-center gap-3 truncate">
                                    <span class="w-2 h-2 rounded-full {{ $webhook->is_active ? 'bg-emerald-500' : 'bg-slate-500' }}"></span>
                                    <span class="text-white text-sm font-medium truncate">{{ $webhook->url }}</span>
                                </div>
                                <div class="flex items-center gap-2 ml-4 shrink-0">
                                    <span class="text-slate-500 text-xs font-mono">Signing secret stored securely</span>
                                    <form method="POST" action="{{ route('webhooks.destroy', $webhook) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-500 hover:text-rose-400 transition-colors text-xs font-bold bg-rose-500/10 hover:bg-rose-500/20 px-3 py-1.5 rounded-lg">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('webhooks.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-slate-300 mb-2">Webhook Endpoint URL (optional)</label>
                        <input type="url" name="url" placeholder="https://yoursite.com/api/fampay-webhook" class="w-full bg-[#0a0a0a] border border-white/10 text-white rounded-xl px-4 py-3 focus:ring-amber-500 focus:border-amber-500" required>
                    </div>
                    
                    <p class="text-slate-400 text-sm mb-6">FamAPI will POST a signed JSON payload to this URL on every successful payment.</p>

                    <button type="submit" class="w-full bg-[#0a0a0a] border border-white/10 text-white font-bold rounded-xl px-4 py-3 hover:bg-white/5 transition-colors flex items-center justify-center gap-2 mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                        Save Webhook URL
                    </button>
                    
                    <a href="{{ route('documentation') }}" class="w-full bg-[#0a0a0a] border border-white/10 text-slate-300 font-bold rounded-xl px-4 py-3 hover:bg-white/5 transition-colors flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        View Webhook Documentation & Examples
                    </a>
                </form>
            </div>
        </div>

        <!-- Recent Logs Card -->
        <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
            <div class="p-8 border-b border-white/5">
                <div class="flex items-center gap-3">
                    <div class="text-blue-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                    </div>
                    <h2 class="text-lg font-bold text-white">Recent Webhook Logs</h2>
                </div>
                <p class="text-slate-400 text-sm mt-2">History of webhook requests sent to your server.</p>
            </div>
            
            <div class="p-0">
                @if($logs->isEmpty())
                    <div class="flex flex-col items-center justify-center py-16">
                        <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center text-slate-500 mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <h3 class="text-white font-bold text-lg">No logs yet</h3>
                        <p class="text-slate-400 text-sm mt-1">Webhook delivery attempts will appear here.</p>
                    </div>
                @else
                    <div class="divide-y divide-white/5">
                        @foreach($logs as $log)
                        <div class="p-6 hover:bg-white/[0.02] transition-colors cursor-pointer" onclick="alert('Payload: \n' + JSON.stringify({{ $log->payload }}, null, 2))">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-3">
                                    <span class="text-xs font-bold px-3 py-1 rounded-full {{ $log->response_code >= 200 && $log->response_code < 300 ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' }}">
                                        {{ $log->response_code ?: 'ERROR' }}
                                    </span>
                                    <span class="text-sm text-white font-mono">{{ $log->order_id }}</span>
                                </div>
                                <span class="text-xs text-slate-500 font-medium">{{ $log->created_at->format('M d, Y h:i A') }}</span>
                            </div>
                            <div class="text-sm text-slate-400 truncate">
                                {{ $log->webhook->url }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
