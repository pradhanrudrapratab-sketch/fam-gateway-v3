<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Fam Gateway') }} — Plans</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body{font-family:Outfit,sans-serif;background:#050505;color:#fff}</style>
</head>
<body class="min-h-screen bg-[#050505]">
<div class="max-w-6xl mx-auto px-6 py-16">
    <div class="text-center max-w-2xl mx-auto">
        <div class="text-3xl font-black tracking-tighter">FAM<span class="text-amber-500">API</span></div>
        <p class="mt-8 text-amber-400 text-sm font-black uppercase tracking-[0.25em]">Simple gateway membership</p>
        <h1 class="mt-3 text-4xl sm:text-6xl font-black tracking-tight">Start free. Upgrade when you need it.</h1>
        <p class="mt-5 text-slate-400 text-lg">Every normal account starts with a 10-day free trial. Continue with Exclusive for ₹299 every 30 days.</p>
    </div>

    <div class="mt-14 grid md:grid-cols-2 gap-6 max-w-4xl mx-auto">
        <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-8">
            <p class="text-sm font-black uppercase tracking-widest text-slate-400">Free Trial</p>
            <div class="mt-5 text-5xl font-black">₹0</div>
            <p class="mt-2 text-slate-400">10 days</p>
            <ul class="mt-8 space-y-3 text-slate-300 text-sm">
                <li>✓ Full gateway access during trial</li>
                <li>✓ Firebase account</li>
                <li>✓ No payment required to start</li>
            </ul>
            <a href="{{ route('register') }}" class="mt-8 block text-center rounded-xl bg-white text-black font-black py-3 hover:bg-slate-200">Start Free Trial</a>
        </div>

        <div class="rounded-3xl border border-amber-500/40 bg-amber-500/[0.06] p-8 shadow-2xl shadow-amber-500/5">
            <div class="flex items-center justify-between gap-4">
                <p class="text-sm font-black uppercase tracking-widest text-amber-400">Exclusive</p>
                <span class="text-[11px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-300">Premium</span>
            </div>
            <div class="mt-5 text-5xl font-black">₹299<span class="text-lg text-slate-400">/30 days</span></div>
            <p class="mt-2 text-slate-400">Monthly premium membership</p>
            <ul class="mt-8 space-y-3 text-slate-300 text-sm">
                <li>✓ Continued gateway access</li>
                <li>✓ Premium membership for 30 days</li>
                <li>✓ Renewal preserves remaining time</li>
            </ul>
            <a href="{{ auth()->check() ? route('subscription') : route('login') }}" class="mt-8 block text-center rounded-xl bg-amber-500 text-black font-black py-3 hover:bg-amber-400">{{ auth()->check() ? 'View Subscription' : 'Login to Continue' }}</a>
        </div>
    </div>

    <div class="text-center mt-10">
        <a href="{{ route('welcome') }}" class="text-sm font-bold text-slate-500 hover:text-white">← Back to home</a>
    </div>
</div>
</body>
</html>
