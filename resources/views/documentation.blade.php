<x-app-layout>
    <div class="p-8 max-w-[900px] mx-auto space-y-8">
        
        <!-- Header Card -->
        <div class="bg-white/5 border border-white/10 rounded-2xl p-8">
            <div class="flex items-center gap-4 mb-4">
                <h1 class="text-3xl font-black text-white">Developer Documentation</h1>
                <span class="bg-amber-500/20 text-amber-500 border border-amber-500/30 text-xs font-bold px-3 py-1 rounded-full">FamAPI v2.0</span>
            </div>
            
            <p class="text-slate-400 mb-8 leading-relaxed">Integrate FamAPI automated payment verification into your apps, Telegram bots, and websites with simple HTTP requests.</p>
            
            <div class="bg-[#0a0a0a] border border-amber-500/30 rounded-xl p-4 flex gap-4 mb-8">
                <div class="text-amber-500 shrink-0 mt-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="text-sm text-slate-300">
                    <span class="font-bold text-white">Before you start:</span> Make sure you have connected your FamPay Gmail account in the <a href="{{ route('integrations') }}" class="text-amber-500 hover:underline">Integrations</a> page to generate your live <code class="bg-white/10 px-1.5 py-0.5 rounded text-amber-500">api_key</code>.
                </p>
            </div>
            
            <a href="#" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-400 text-black font-bold py-3 px-6 rounded-xl transition-colors shadow-[0_0_15px_rgba(245,158,11,0.2)]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Download PHP SDK (.zip)
            </a>
        </div>
        
        <!-- AI Prompt Card -->
        <div class="bg-amber-500/10 border border-amber-500/20 rounded-2xl p-6 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div>
                <h3 class="text-lg font-bold text-white mb-1">Building with ChatGPT, Claude, or Cursor?</h3>
                <p class="text-sm text-amber-200/70">Copy the entire API documentation formatted in clean Markdown to feed into your AI assistant.</p>
            </div>
            <button class="shrink-0 bg-white text-black font-bold py-2.5 px-5 rounded-xl hover:bg-slate-200 transition-colors flex items-center gap-2 shadow-[0_0_15px_rgba(255,255,255,0.1)]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                Copy AI Prompt / Full Docs
            </button>
        </div>
        
        <!-- Base URL Card -->
        <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
            <div class="p-8">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-500 flex items-center justify-center font-bold font-mono text-sm border border-amber-500/30">0</div>
                    <h2 class="text-xl font-bold text-white">Base URL & Authentication</h2>
                </div>
                
                <p class="text-slate-400 text-sm mb-6 leading-relaxed">
                    All API requests are made over HTTPS. Authentication uses a simple Bearer token parameter. You can find your API key in the Integrations section of your dashboard.
                </p>
                
                <div class="bg-[#0a0a0a] rounded-xl border border-white/10 overflow-hidden">
                    <div class="flex items-center justify-between px-4 py-2.5 bg-white/5 border-b border-white/5">
                        <span class="text-xs font-mono font-bold text-slate-500 uppercase tracking-widest">Base URL</span>
                        <button class="text-xs font-bold text-slate-400 hover:text-white transition-colors" onclick="navigator.clipboard.writeText('{{ url('/api/v1') }}'); alert('Copied!')">Copy</button>
                    </div>
                    <div class="p-4 font-mono text-sm text-emerald-400">
                        {{ url('/api/v1') }}
                    </div>
                </div>
                
                <div class="mt-6 bg-[#0a0a0a] rounded-xl border border-white/10 overflow-hidden">
                    <div class="flex items-center justify-between px-4 py-2.5 bg-white/5 border-b border-white/5">
                        <span class="text-xs font-mono font-bold text-slate-500 uppercase tracking-widest">Headers</span>
                    </div>
                    <pre class="p-4 font-mono text-sm text-slate-300">Authorization: Bearer FAM_LIVE_sk_YOUR_API_KEY
Content-Type: application/json</pre>
                </div>
            </div>
        </div>

        <!-- Create Order Card -->
        <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
            <div class="p-8">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-500 flex items-center justify-center font-bold font-mono text-sm border border-amber-500/30">1</div>
                    <h2 class="text-xl font-bold text-white">Create a Payment Order</h2>
                </div>
                
                <p class="text-slate-400 text-sm mb-6 leading-relaxed">
                    Generate a unique UPI QR code and payment link for your customer. The amount must be specified in Paise (e.g., 1000 = ₹10.00).
                </p>
                
                <div class="bg-[#0a0a0a] rounded-xl border border-white/10 overflow-hidden mb-6">
                    <div class="flex items-center justify-between px-4 py-2.5 bg-white/5 border-b border-white/5">
                        <div class="flex gap-2 items-center">
                            <span class="bg-emerald-500/20 text-emerald-500 font-bold px-2 py-0.5 rounded text-xs">POST</span>
                            <span class="text-xs font-mono font-bold text-slate-300">/orders</span>
                        </div>
                    </div>
                </div>

                <h3 class="text-sm font-bold text-white mb-3">Request Body</h3>
                <div class="bg-[#0a0a0a] rounded-xl border border-white/10 overflow-hidden mb-6">
                    <pre class="p-4 font-mono text-sm text-slate-300"><span class="text-blue-400">{</span>
  <span class="text-emerald-400">"amount"</span><span class="text-blue-400">:</span> <span class="text-amber-400">15000</span><span class="text-slate-500">, // 150 Rupees</span>
  <span class="text-emerald-400">"receipt"</span><span class="text-blue-400">:</span> <span class="text-emerald-400">"ORDER_1234"</span><span class="text-slate-500">, // Optional</span>
  <span class="text-emerald-400">"redirect_url"</span><span class="text-blue-400">:</span> <span class="text-emerald-400">"https://yoursite.com/success"</span>
<span class="text-blue-400">}</span></pre>
                </div>

                <h3 class="text-sm font-bold text-white mb-3">PHP cURL Example</h3>
                <div class="bg-[#0a0a0a] rounded-xl border border-white/10 overflow-hidden mb-6">
                    <pre class="p-4 font-mono text-sm text-slate-300"><span class="text-purple-400">&lt;?php</span>
<span class="text-purple-400">$curl</span> = <span class="text-blue-400">curl_init</span>();
<span class="text-blue-400">curl_setopt_array</span>(<span class="text-purple-400">$curl</span>, [
  CURLOPT_URL =&gt; <span class="text-emerald-400">"{{ url('/api/v1/orders') }}"</span>,
  CURLOPT_RETURNTRANSFER =&gt; <span class="text-blue-400">true</span>,
  CURLOPT_POST =&gt; <span class="text-blue-400">true</span>,
  CURLOPT_SSL_VERIFYPEER =&gt; <span class="text-blue-400">false</span>, <span class="text-slate-500">// Prevent local SSL errors</span>
  CURLOPT_POSTFIELDS =&gt; <span class="text-blue-400">json_encode</span>([
    <span class="text-emerald-400">"amount"</span> =&gt; <span class="text-amber-400">15000</span>, <span class="text-slate-500">// 150 Rupees in paise</span>
    <span class="text-emerald-400">"redirect_url"</span> =&gt; <span class="text-emerald-400">"https://yoursite.com/success"</span>
  ]),
  CURLOPT_HTTPHEADER =&gt; [
    <span class="text-emerald-400">"Authorization: Bearer FAM_LIVE_sk_YOUR_API_KEY"</span>,
    <span class="text-emerald-400">"Content-Type: application/json"</span>
  ],
]);

<span class="text-purple-400">$response</span> = <span class="text-blue-400">curl_exec</span>(<span class="text-purple-400">$curl</span>);
<span class="text-purple-400">$err</span> = <span class="text-blue-400">curl_error</span>(<span class="text-purple-400">$curl</span>);

<span class="text-blue-400">if</span> (<span class="text-purple-400">$err</span>) {
  <span class="text-blue-400">echo</span> <span class="text-emerald-400">"cURL Error #:"</span> . <span class="text-purple-400">$err</span>;
} <span class="text-blue-400">else</span> {
  <span class="text-blue-400">echo</span> <span class="text-purple-400">$response</span>; <span class="text-slate-500">// Prints the JSON response</span>
}
<span class="text-purple-400">?&gt;</span></pre>
                </div>

                <h3 class="text-sm font-bold text-white mb-3">Response</h3>
                <div class="bg-[#0a0a0a] rounded-xl border border-white/10 overflow-hidden">
                    <pre class="p-4 font-mono text-sm text-slate-300"><span class="text-blue-400">{</span>
  <span class="text-emerald-400">"id"</span><span class="text-blue-400">:</span> <span class="text-emerald-400">"FAMPAY202408170530ABCD"</span>,
  <span class="text-emerald-400">"amount"</span><span class="text-blue-400">:</span> <span class="text-amber-400">15000</span>,
  <span class="text-emerald-400">"status"</span><span class="text-blue-400">:</span> <span class="text-emerald-400">"created"</span>,
  <span class="text-emerald-400">"payment_url"</span><span class="text-blue-400">:</span> <span class="text-emerald-400">"https://example.com/pay/pay_..."</span>,
  <span class="text-emerald-400">"payment_link"</span><span class="text-blue-400">:</span> <span class="text-emerald-400">"upi://pay?pa=..."</span>,
  <span class="text-emerald-400">"expires_at"</span><span class="text-blue-400">:</span> <span class="text-emerald-400">"2026-09-13T12:00:00+00:00"</span>,
  <span class="text-emerald-400">"qr_url"</span><span class="text-blue-400">:</span> <span class="text-emerald-400">"https://quickchart.io/qr?..."</span>
<span class="text-blue-400">}</span></pre>
                </div>
            </div>
        </div>

        <!-- Verify Order Card -->
        <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
            <div class="p-8">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-500 flex items-center justify-center font-bold font-mono text-sm border border-amber-500/30">2</div>
                    <h2 class="text-xl font-bold text-white">Verify Payment</h2>
                </div>
                
                <p class="text-slate-400 text-sm mb-6 leading-relaxed">
                    Poll this endpoint to check if an order was paid. This will trigger our IMAP engine to scan your connected Gmail for matching UPI receipts. (Rate limited to once per 10 seconds).
                </p>
                
                <div class="bg-[#0a0a0a] rounded-xl border border-white/10 overflow-hidden mb-6">
                    <div class="flex items-center justify-between px-4 py-2.5 bg-white/5 border-b border-white/5">
                        <div class="flex gap-2 items-center">
                            <span class="bg-blue-500/20 text-blue-500 font-bold px-2 py-0.5 rounded text-xs">GET</span>
                            <span class="text-xs font-mono font-bold text-slate-300">/verify/{order_id} (Bearer API key required)</span>
                        </div>
                    </div>
                </div>

                <h3 class="text-sm font-bold text-white mb-3">Response (Pending)</h3>
                <div class="bg-[#0a0a0a] rounded-xl border border-white/10 overflow-hidden mb-6">
                    <pre class="p-4 font-mono text-sm text-slate-300"><span class="text-blue-400">{</span>
  <span class="text-emerald-400">"status"</span><span class="text-blue-400">:</span> <span class="text-emerald-400">"pending"</span>,
  <span class="text-emerald-400">"message"</span><span class="text-blue-400">:</span> <span class="text-emerald-400">"Waiting for payment..."</span>
<span class="text-blue-400">}</span></pre>
                </div>

                <h3 class="text-sm font-bold text-white mb-3">Response (Success)</h3>
                <div class="bg-[#0a0a0a] rounded-xl border border-white/10 overflow-hidden">
                    <pre class="p-4 font-mono text-sm text-slate-300"><span class="text-blue-400">{</span>
  <span class="text-emerald-400">"status"</span><span class="text-blue-400">:</span> <span class="text-emerald-400">"success"</span>,
  <span class="text-emerald-400">"data"</span><span class="text-blue-400">: {</span>
    <span class="text-emerald-400">"order_id"</span><span class="text-blue-400">:</span> <span class="text-emerald-400">"FAMPAY202408170530ABCD"</span>,
    <span class="text-emerald-400">"transaction_id"</span><span class="text-blue-400">:</span> <span class="text-emerald-400">"FMP123456789"</span>,
    <span class="text-emerald-400">"amount"</span><span class="text-blue-400">:</span> <span class="text-amber-400">150</span>,
    <span class="text-emerald-400">"utr"</span><span class="text-blue-400">:</span> <span class="text-emerald-400">"412345678912"</span>
  <span class="text-blue-400">}</span>
<span class="text-blue-400">}</span></pre>
                </div>
            </div>
        </div>

        <!-- Webhooks Card -->
        <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
            <div class="p-8">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-500 flex items-center justify-center font-bold font-mono text-sm border border-amber-500/30">3</div>
                    <h2 class="text-xl font-bold text-white">Webhooks (Event Notifications)</h2>
                </div>
                
                <p class="text-slate-400 text-sm mb-6 leading-relaxed">
                    Instead of polling, you can receive real-time notifications on your server. Configure your endpoints in the Webhooks tab. FamAPI will send a signed POST request when a payment is verified.
                </p>

                <h3 class="text-sm font-bold text-white mb-3">Verifying Signatures</h3>
                <p class="text-slate-400 text-sm mb-4">Calculate an HMAC SHA-256 hash using the raw request body and your Webhook Secret. Compare it with the <code>X-FamAPI-Signature</code> header.</p>
                <div class="bg-[#0a0a0a] rounded-xl border border-white/10 overflow-hidden mb-6">
                    <pre class="p-4 font-mono text-sm text-slate-300"><span class="text-purple-400">$payload</span> = <span class="text-blue-400">file_get_contents</span>(<span class="text-emerald-400">'php://input'</span>);
<span class="text-purple-400">$signature</span> = <span class="text-blue-400">hash_hmac</span>(<span class="text-emerald-400">'sha256'</span>, <span class="text-purple-400">$payload</span>, <span class="text-emerald-400">'YOUR_WEBHOOK_SECRET'</span>);

<span class="text-blue-400">if</span> (<span class="text-purple-400">$signature</span> === <span class="text-purple-400">$_SERVER</span>[<span class="text-emerald-400">'HTTP_X_FAMAPI_SIGNATURE'</span>]) {
    <span class="text-slate-500">// Valid request</span>
}</pre>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
