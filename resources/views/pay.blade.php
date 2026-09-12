<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex,nofollow">
    <title>Pay ₹{{ $amountRupees }} - FamAPI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white min-h-screen flex items-center justify-center p-4 antialiased selection:bg-amber-500 selection:text-black">
    <div class="fixed inset-0 z-[-1] overflow-hidden">
        <div class="absolute inset-0 bg-[#0a0a0a]"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-gradient-radial from-amber-500/10 via-amber-500/5 to-transparent rounded-full blur-[100px]"></div>
    </div>

    <main class="glass-panel w-full max-w-md rounded-3xl p-8 shadow-2xl relative overflow-hidden" id="payment-card" aria-live="polite">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-amber-500 via-amber-400 to-amber-600"></div>

        <div class="text-center mb-8">
            <p class="text-xs uppercase tracking-[0.2em] text-slate-500 font-bold mb-2">Secure UPI Payment</p>
            <h1 class="text-3xl font-black text-white">₹{{ $amountRupees }}</h1>
            <p class="text-slate-400 mt-1 font-medium">Paying to FamPay Merchant</p>
        </div>

        @if($order->status === 'success')
            <div class="flex flex-col items-center justify-center py-8">
                <div class="w-20 h-20 bg-emerald-500/20 rounded-full flex items-center justify-center text-emerald-500 mb-6 border border-emerald-500/30">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-white mb-2">Payment Successful</h2>
                <p class="text-slate-400 font-medium text-center mb-6">Your payment of ₹{{ $amountRupees }} has been verified.</p>
                <div class="w-full bg-[#121212] rounded-xl p-4 border border-white/5 space-y-2 text-sm">
                    <div class="flex justify-between gap-4"><span class="text-slate-500">Order ID</span><span class="text-white font-mono text-right">{{ $order->order_id }}</span></div>
                    <div class="flex justify-between gap-4"><span class="text-slate-500">UTR</span><span class="text-white font-mono text-right">{{ $order->utr }}</span></div>
                </div>
                @if($order->redirect_url)
                    <a id="continue-button" href="{{ route('payment.redirect', $order->public_token) }}" class="mt-8 block w-full text-center bg-amber-500 text-black py-3 rounded-xl font-bold hover:bg-amber-400 transition-colors">Continue</a>
                    <p class="text-xs text-slate-500 mt-3 text-center">Redirecting in <span id="redirect-countdown">3</span>s…</p>
                @endif
            </div>
        @elseif(in_array($order->status, ['expired', 'failed'], true))
            <div class="flex flex-col items-center justify-center py-8">
                <div class="w-20 h-20 bg-red-500/20 rounded-full flex items-center justify-center text-red-500 mb-6 border border-red-500/30">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-white mb-2">Payment Expired</h2>
                <p class="text-slate-400 font-medium text-center">This payment session has expired. Please start a new payment if the merchant provides a fresh link.</p>
            </div>
        @else
            <div id="pending-state">
                <div class="bg-white p-4 rounded-2xl mb-6 shadow-inner mx-auto w-max relative">
                    <img src="{{ $qrUrl }}" alt="UPI QR code for ₹{{ $amountRupees }}" class="w-56 h-56 rounded-xl object-contain" loading="eager">
                </div>

                <div class="text-center mb-8">
                    <p class="text-sm font-semibold text-amber-500 mb-2">Scan this QR code with any UPI app</p>
                    <p class="text-xs text-slate-500">Pay the exact amount shown above.</p>
                </div>

                <div class="flex items-center justify-center gap-2 text-sm text-slate-400 mb-6">
                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse" aria-hidden="true"></span>
                    <span id="payment-status">Waiting for payment confirmation…</span>
                </div>

                <div class="text-center text-xs text-slate-500 font-medium">
                    Session: <span class="font-mono text-slate-400">{{ substr($order->public_token, 0, 14) }}…</span>
                </div>

                <div class="mt-4 bg-[#121212] border border-white/5 rounded-xl p-3 text-center">
                    <p class="text-xs text-slate-400" id="timer">Expires in 10:00</p>
                </div>
            </div>
        @endif
    </main>

    @if($order->status === 'success' && $order->redirect_url)
    <script>
        (() => {
            const target = document.getElementById('continue-button')?.href;
            const counter = document.getElementById('redirect-countdown');
            if (!target || !counter) return;
            let seconds = 3;
            const interval = setInterval(() => {
                seconds -= 1;
                counter.textContent = String(seconds);
                if (seconds <= 0) {
                    clearInterval(interval);
                    window.location.assign(target);
                }
            }, 1000);
        })();
    </script>
    @endif

    @if($order->status === 'pending')
    <script>
        (() => {
            const expiresAt = new Date(@json($order->expires_at->toIso8601String())).getTime();
            const timer = document.getElementById('timer');
            const status = document.getElementById('payment-status');
            let consecutiveErrors = 0;

            const formatRemaining = (distance) => {
                const totalSeconds = Math.max(0, Math.floor(distance / 1000));
                const minutes = Math.floor(totalSeconds / 60);
                const seconds = totalSeconds % 60;
                return `${minutes}:${seconds.toString().padStart(2, '0')}`;
            };

            const timerInterval = setInterval(() => {
                const distance = expiresAt - Date.now();
                if (distance <= 0) {
                    clearInterval(timerInterval);
                    timer.textContent = 'Payment session expired';
                    window.location.reload();
                    return;
                }
                timer.textContent = `Expires in ${formatRemaining(distance)}`;
            }, 1000);

            const poll = async () => {
                try {
                    const response = await fetch(@json(url('/api/v1/public/orders/' . $order->public_token . '/status')), {
                        headers: { 'Accept': 'application/json' },
                        cache: 'no-store',
                    });
                    if (!response.ok) throw new Error(`HTTP ${response.status}`);
                    const data = await response.json();
                    consecutiveErrors = 0;

                    if (data.status === 'success') {
                        clearInterval(pollInterval);
                        clearInterval(timerInterval);
                        status.textContent = 'Payment confirmed ✓';
                        window.location.reload();
                    } else if (data.status === 'expired' || data.status === 'failed') {
                        clearInterval(pollInterval);
                        clearInterval(timerInterval);
                        window.location.reload();
                    }
                } catch (error) {
                    consecutiveErrors += 1;
                    if (consecutiveErrors >= 10) {
                        clearInterval(pollInterval);
                        status.textContent = 'Connection lost. Refresh to check payment status.';
                    }
                }
            };

            const pollInterval = setInterval(poll, 3000);
            poll();
        })();
    </script>
    @endif
</body>
</html>
