<x-app-layout>
    <div class="p-8 max-w-[1200px] mx-auto space-y-8">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-white">Integrations & IMAP Config</h1>
                <p class="text-[15px] text-slate-400 mt-1 font-medium">Manage your secret keys and connect your Gmail account to verify payments.</p>
            </div>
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
        
        @if($errors->any())
            <div class="bg-rose-500/10 border border-rose-500/20 text-rose-400 px-4 py-3 rounded-xl mb-4 font-bold">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('new_api_key'))
            <div class="bg-amber-500/10 border border-amber-500/30 text-amber-200 px-4 py-4 rounded-xl mb-4">
                <div class="font-black mb-1">Copy your new API key now</div>
                <p class="text-sm text-amber-100/80 mb-3">For security, the full bearer key is shown only once.</p>
                <div class="flex gap-2 items-center">
                    <code id="new-api-key" class="flex-1 font-mono text-xs sm:text-sm break-all bg-black/30 p-3 rounded-lg">{{ session('new_api_key') }}</code>
                    <button type="button" class="px-4 py-2 rounded-lg bg-amber-500 text-black font-black text-sm" onclick="navigator.clipboard.writeText(document.getElementById('new-api-key').innerText); alert('API key copied!')">Copy</button>
                </div>
            </div>
        @endif

        @if($apiUser)
            <!-- Active Configuration -->
            <div class="glass-panel rounded-2xl p-6 shadow-2xl">
                <h3 class="text-lg font-bold text-white mb-4">Active Gmail Integration</h3>
                
                <div class="space-y-4">
                    <div class="bg-[#0a0a0a] border border-white/5 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <div class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Live Secret Key</div>
                            <div class="font-mono text-amber-500 text-sm break-all">FAM_LIVE_sk_••••••••••••••••••••••••••••{{ $apiUser->api_key_last4 ?? '••••' }}</div>
                        </div>
                    </div>

                    <div class="bg-[#0a0a0a] border border-white/5 rounded-xl p-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <div class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Connected Gmail</div>
                            <div class="text-white text-sm font-medium">{{ $apiUser->gmail_user }}</div>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">FamPay UPI ID</div>
                            <div class="text-white text-sm font-medium">{{ $apiUser->fampay_upi ?? 'Not set (using fallback)' }}</div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('integrations.destroy') }}" onsubmit="return confirm('Are you sure you want to delete this configuration? Your payment gateway will stop working immediately.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full mt-4 bg-rose-500/10 text-rose-500 border border-rose-500/20 px-4 py-3 rounded-xl font-bold hover:bg-rose-500 hover:text-white transition-all">
                            Delete Configuration & Disconnect
                        </button>
                    </form>
                </div>
            </div>
        @else
            <!-- Setup Form -->
            <div class="glass-panel rounded-2xl p-8 shadow-2xl max-w-2xl">
                <h3 class="text-xl font-bold text-white mb-6">Configure IMAP Sync</h3>
                <p class="text-slate-400 text-sm mb-6">To automatically verify payments, you must connect the Gmail account where you receive FamPay transaction receipts. You need to generate an <a href="https://myaccount.google.com/apppasswords" target="_blank" class="text-amber-500 underline">App Password</a> in your Google Account settings.</p>
                
                <form method="POST" action="{{ route('integrations.store') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-slate-300 mb-2">Gmail Address</label>
                        <input type="email" name="gmail_user" class="bg-[#0a0a0a] border border-white/10 text-white rounded-xl px-4 py-3 w-full focus:ring-amber-500 focus:border-amber-500" placeholder="your-fampay-email@gmail.com" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-300 mb-2">Google App Password (16 characters)</label>
                        <input type="password" name="gmail_pass" class="bg-[#0a0a0a] border border-white/10 text-white rounded-xl px-4 py-3 w-full focus:ring-amber-500 focus:border-amber-500" placeholder="abcd efgh ijkl mnop" required>
                        <p class="text-xs text-slate-500 mt-2">Do not use your regular Gmail password. Generate a specific "App Password".</p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-300 mb-2">Your FamPay UPI ID (Optional)</label>
                        <input type="text" name="fampay_upi" class="bg-[#0a0a0a] border border-white/10 text-white rounded-xl px-4 py-3 w-full focus:ring-amber-500 focus:border-amber-500" placeholder="username@fam">
                    </div>

                    <button type="submit" class="w-full bg-amber-500 text-black px-4 py-3 rounded-xl font-black text-sm uppercase tracking-widest hover:bg-amber-400 transition-all shadow-[0_0_15px_rgba(245,158,11,0.2)] mt-4">
                        Connect & Generate API Key
                    </button>
                </form>
            </div>
        @endif
    </div>
</x-app-layout>
