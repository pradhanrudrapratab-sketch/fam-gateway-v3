<x-app-layout>
    <div class="p-8 max-w-[1200px] mx-auto space-y-8">
        <div>
            <h1 class="text-2xl font-black text-white">API Keys</h1>
            <p class="text-[15px] text-slate-400 mt-1 font-medium">Manage your authentication keys for API requests and integrations.</p>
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
        
        <!-- Cards Grid Container -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
            <!-- API Key Card -->
            <div class="bg-white/5 border border-white/10 rounded-2xl p-6 flex flex-col h-full">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 rounded-lg bg-amber-500/10 text-amber-500 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                </div>
                <h2 class="text-lg font-bold text-white">Your API Key</h2>
            </div>
            <p class="text-slate-400 text-sm mb-6">Any of your active keys below can be used to authenticate with our servers.</p>

            @if(!$apiUser)
                <div class="bg-rose-500/10 border border-rose-500/20 rounded-xl p-4 mb-6 flex flex-col sm:flex-row sm:items-center gap-2">
                    <span class="text-rose-500 font-bold text-sm">Action Required:</span>
                    <span class="text-rose-400 text-sm">You must <a href="{{ route('integrations') }}" class="underline hover:text-rose-300">connect your FamPay Gmail App Password</a> before you can view or use your API keys.</span>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                    <div class="flex-1 bg-[#0a0a0a] border border-white/10 rounded-xl px-4 py-3 font-mono text-sm text-slate-500 blur-sm select-none">
                        FAM_LIVE_sk_XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <button disabled class="px-4 py-3 bg-white/5 text-slate-500 border border-white/10 rounded-xl text-sm font-bold flex items-center gap-2 cursor-not-allowed">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            Copy
                        </button>
                    </div>
                </div>
            @else
                <div x-data="{ showKey: false }" class="mt-4">
                    <!-- The Golden Card -->
                    <div class="relative w-full max-w-md aspect-[1.586/1] rounded-2xl p-6 shadow-[0_15px_40px_-10px_rgba(217,119,6,0.4)] overflow-hidden flex flex-col justify-between" style="background: linear-gradient(135deg, #b45309 0%, #f59e0b 50%, #fde047 100%); border: 1px solid rgba(253, 230, 138, 0.3);">
                        
                        <!-- Shine effect overlay -->
                        <div class="absolute inset-0 opacity-60 transform -skew-x-12 translate-x-1/3" style="background: linear-gradient(to top right, transparent, rgba(255,255,255,0.3), transparent);"></div>
                        <div class="absolute inset-0" style="background: radial-gradient(circle at top right, rgba(255,255,255,0.3), transparent 60%);"></div>

                        <!-- Top Icons -->
                        <div class="flex justify-between items-start relative z-10">
                            <!-- Chip Icon -->
                            <div style="width: 44px; height: 32px; background: rgba(253, 230, 138, 0.5); border: 1px solid rgba(253, 230, 138, 0.6); border-radius: 6px; box-shadow: inset 0 1px 2px rgba(0,0,0,0.1); position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                <div style="position: absolute; width: 100%; height: 1px; background: rgba(120, 53, 15, 0.2); top: 50%; transform: translateY(-50%);"></div>
                                <div style="position: absolute; height: 100%; width: 1px; background: rgba(120, 53, 15, 0.2); left: 33%;"></div>
                                <div style="position: absolute; height: 100%; width: 1px; background: rgba(120, 53, 15, 0.2); right: 33%;"></div>
                                <div style="width: 28px; height: 16px; border: 1px solid rgba(120, 53, 15, 0.2); border-radius: 2px; position: relative; z-index: 10;"></div>
                            </div>
                            <!-- Contactless Icon -->
                            <svg class="w-6 h-6 rotate-90" style="color: rgba(120, 53, 15, 0.4);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round">
                                <path d="M8 8a9 9 0 018 0M6 12a13 13 0 0112 0M4 16a17 17 0 0116 0" />
                            </svg>
                        </div>

                        <!-- Middle Key -->
                        <div class="relative z-10 -mt-2">
                            <div class="font-mono text-xl sm:text-2xl tracking-[0.15em] font-medium drop-shadow-sm flex items-center" style="color: rgba(69, 26, 3, 0.8);" x-show="!showKey">
                                •••• •••• •••• •••• <span class="ml-3 font-bold">{{ $apiUser->api_key_last4 ?? '••••' }}</span>
                            </div>
                            <div class="font-mono text-xs sm:text-sm tracking-widest font-bold drop-shadow-sm break-all leading-relaxed" style="color: rgba(69, 26, 3, 0.9); display: none;" x-show="showKey">
                                @if(session('new_api_key'))
                                    <span id="api-key-value">{{ session('new_api_key') }}</span>
                                @else
                                    <span>Full key is hidden after creation. Rotate the key to receive a new one.</span>
                                @endif
                            </div>
                        </div>

                        <!-- Bottom Details -->
                        <div class="flex justify-between items-end relative z-10 mb-1">
                            <div>
                                <div class="text-[9px] uppercase tracking-widest font-black mb-1" style="color: rgba(69, 26, 3, 0.6);">Card Holder</div>
                                <div class="text-xs sm:text-sm font-bold tracking-widest uppercase drop-shadow-sm" style="color: rgba(69, 26, 3, 0.9);">{{ Auth::user()->email }}</div>
                            </div>
                            <div class="text-left hidden sm:block">
                                <div class="text-[9px] uppercase tracking-widest font-black mb-1" style="color: rgba(69, 26, 3, 0.6);">Plan</div>
                                <div class="text-xs sm:text-sm font-bold tracking-widest uppercase drop-shadow-sm" style="color: rgba(69, 26, 3, 0.9);">FREE</div>
                            </div>
                            <div class="text-right">
                                <div class="text-xl sm:text-2xl font-black italic tracking-tighter drop-shadow-sm" style="color: rgba(69, 26, 3, 0.9);">FamPay</div>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons Container -->
                    <div class="flex items-center gap-3 mt-6 flex-wrap">
                        <button @click="showKey = !showKey" class="px-5 py-2.5 bg-white/5 hover:bg-white/10 text-white border border-white/10 rounded-full text-sm font-bold transition-all shadow-sm">
                            <span x-text="showKey ? 'Hide Key' : 'Show Key'"></span>
                        </button>

                        <button onclick="const el=document.getElementById('api-key-value'); if(!el){alert('Generate or rotate the key first.');return;} navigator.clipboard.writeText(el.innerText); alert('API Key Copied!')" class="px-5 py-2.5 bg-white/5 hover:bg-white/10 text-white border border-white/10 rounded-full text-sm font-bold transition-all shadow-sm">
                            Copy Key
                        </button>

                        <form method="POST" action="{{ route('api-keys.revoke') }}" onsubmit="return confirm('WARNING: This will instantly invalidate your current API key. All existing integrations using this key will break. Are you sure you want to generate a new key?');" class="inline">
                            @csrf
                            <button type="submit" class="px-5 py-2.5 bg-rose-500/5 hover:bg-rose-500 hover:text-white text-rose-500 border border-rose-500/20 rounded-full text-sm font-bold transition-all shadow-sm">
                                Revoke & Regenerate Key
                            </button>
                        </form>
                    </div>

                    <div class="mt-6 text-sm text-slate-400 font-medium">
                        Full endpoint reference with this key already filled in: <a href="{{ route('documentation') }}" class="text-amber-500 underline hover:text-amber-400 font-bold">API Docs &rarr;</a>
                    </div>
                </div>
            @endif
        </div>

            <!-- Quick Integration Card -->
            <div class="bg-white/5 border border-white/10 rounded-2xl p-6 flex flex-col h-full">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-500 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                </div>
                <h2 class="text-lg font-bold text-white">Quick Integration</h2>
            </div>
            <p class="text-slate-400 text-sm mb-6">Use your API key to generate secure checkout links from your backend.</p>

            <div class="relative bg-[#0a0a0a] rounded-xl border border-white/10 overflow-hidden group">
                <div class="flex items-center justify-between px-4 py-2 bg-white/5 border-b border-white/5">
                    <div class="flex gap-2">
                        <div class="w-3 h-3 rounded-full bg-rose-500/80"></div>
                        <div class="w-3 h-3 rounded-full bg-amber-500/80"></div>
                        <div class="w-3 h-3 rounded-full bg-emerald-500/80"></div>
                    </div>
                    <div class="text-xs font-mono text-slate-500">PHP (cURL)</div>
                    <button onclick="navigator.clipboard.writeText(document.getElementById('code-block').innerText); alert('Code Copied!')" class="text-slate-400 hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    </button>
                </div>
                <pre id="code-block" class="p-6 overflow-x-auto text-sm font-mono text-slate-300 leading-relaxed">
<span class="text-purple-400">$curl</span> = <span class="text-blue-400">curl_init</span>();
<span class="text-blue-400">curl_setopt_array</span>(<span class="text-purple-400">$curl</span>, [
  CURLOPT_URL => <span class="text-emerald-400">"{{ url('/api/v1/orders') }}"</span>,
  CURLOPT_RETURNTRANSFER => <span class="text-amber-500">true</span>,
  CURLOPT_POST => <span class="text-amber-500">true</span>,
  CURLOPT_POSTFIELDS => <span class="text-blue-400">json_encode</span>([
    <span class="text-emerald-400">"amount"</span> => <span class="text-amber-400">50000</span>, <span class="text-slate-500">// 500 Rupees (in paise)</span>
    <span class="text-emerald-400">"redirect_url"</span> => <span class="text-emerald-400">"https://your-website.com/success"</span>
  ]),
  CURLOPT_HTTPHEADER => [
    <span class="text-emerald-400">"Authorization: Bearer YOUR_API_KEY"</span>,
    <span class="text-emerald-400">"Content-Type: application/json"</span>
  ],
]);

<span class="text-purple-400">$response</span> = <span class="text-blue-400">curl_exec</span>(<span class="text-purple-400">$curl</span>);
<span class="text-purple-400">$err</span> = <span class="text-blue-400">curl_error</span>(<span class="text-purple-400">$curl</span>);
<span class="text-blue-400">curl_close</span>(<span class="text-purple-400">$curl</span>);
</pre>
            </div>
            </div>
        </div>
    </div>
</x-app-layout>
