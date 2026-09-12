@extends('admin.layout')

@section('content')
<div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <h1 class="text-4xl font-extrabold text-white tracking-tight">Redirect Analytics</h1>
        <p class="text-gray-400 mt-2">Track payment-link traffic, checkout starts, successful payments and merchant redirects.</p>
    </div>
    <form method="GET" action="{{ route('admin.redirect-analytics') }}" class="flex items-center gap-2">
        <select name="days" class="bg-slate-800/60 border border-white/10 text-white text-sm rounded-xl px-4 py-2.5 outline-none">
            @foreach([7 => 'Last 7 days', 30 => 'Last 30 days', 90 => 'Last 90 days', 365 => 'Last 365 days'] as $value => $label)
                <option value="{{ $value }}" @selected($days === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="bg-red-500 hover:bg-red-600 text-white font-bold px-5 py-2.5 rounded-xl">Apply</button>
    </form>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-5 mb-10">
    @foreach([
        ['Views', $views],
        ['Checkouts', $checkouts],
        ['Successful', $successes],
        ['Redirects', $redirects],
        ['Conversion', $conversionRate . '%'],
    ] as [$label, $value])
    <div class="glass-card p-6">
        <div class="text-xs font-bold uppercase tracking-widest text-gray-500">{{ $label }}</div>
        <div class="text-3xl font-black text-white mt-3">{{ is_numeric($value) ? number_format($value) : $value }}</div>
    </div>
    @endforeach
</div>

<div class="glass-card overflow-hidden mb-8">
    <div class="p-6 border-b border-white/10">
        <h2 class="text-xl font-bold text-white">Top Payment Links</h2>
        <p class="text-sm text-gray-500 mt-1">Ranked by public link visits in the selected period.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-white/10 bg-white/[0.02]">
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Link</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Merchant</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Views</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Checkouts</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Success</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Redirects</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($topLinks as $link)
                <tr class="hover:bg-white/[0.02]">
                    <td class="px-6 py-4">
                        <div class="font-mono text-sm text-white">{{ $link->slug }}</div>
                        <div class="text-xs text-gray-500">₹{{ number_format((float) $link->amount, 2) }} · {{ ucfirst($link->status) }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-white">{{ $link->user->name ?? 'Unknown' }}</div>
                        <div class="text-xs text-gray-500">{{ $link->user->email ?? '' }}</div>
                    </td>
                    <td class="px-6 py-4 font-black text-white">{{ number_format($link->views_count) }}</td>
                    <td class="px-6 py-4 text-gray-300">{{ number_format($link->checkout_count) }}</td>
                    <td class="px-6 py-4 text-emerald-400 font-bold">{{ number_format($link->success_count) }}</td>
                    <td class="px-6 py-4 text-amber-400 font-bold">{{ number_format($link->redirect_count) }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-10 text-center text-gray-500">No payment-link analytics yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="glass-card overflow-hidden">
    <div class="p-6 border-b border-white/10">
        <h2 class="text-xl font-bold text-white">Recent Redirects</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-white/10 bg-white/[0.02]">
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Time</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Merchant</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Link</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Order</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($recentRedirects as $event)
                <tr class="hover:bg-white/[0.02]">
                    <td class="px-6 py-4 text-sm text-gray-400">{{ $event->created_at->format('M d, Y H:i:s') }}</td>
                    <td class="px-6 py-4 text-white font-bold">{{ $event->user->name ?? 'Unknown' }}</td>
                    <td class="px-6 py-4 font-mono text-xs text-gray-300">{{ $event->paymentLink->slug ?? 'Deleted link' }}</td>
                    <td class="px-6 py-4 font-mono text-xs text-gray-500">{{ $event->order->order_id ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-10 text-center text-gray-500">No redirects recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
