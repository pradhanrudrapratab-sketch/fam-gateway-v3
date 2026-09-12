<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-black text-xl text-white">Subscription</h2>
                <p class="text-sm text-slate-500 mt-1">Manage your Fam Gateway membership.</p>
            </div>
            <a href="{{ route('plans') }}" class="text-sm font-bold text-amber-400 hover:text-amber-300">View Plans</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if(session('membership_locked'))
                <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 px-5 py-4 text-amber-200 font-semibold">
                    Your trial or premium membership has expired. Upgrade to restore gateway access.
                </div>
            @endif
            @if(session('success'))
                <div class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-5 py-4 text-emerald-200 font-semibold">{{ session('success') }}</div>
            @elseif(session('error'))
                <div class="rounded-2xl border border-rose-500/30 bg-rose-500/10 px-5 py-4 text-rose-200 font-semibold">{{ session('error') }}</div>
            @endif

            @php($status = $membership->status($user))
            @php($days = $membership->daysRemaining($user))
            @php($expiry = $membership->expiry($user))
            @php($payment = $latestPayment)
            @php($paymentIsPending = $payment && $payment->isPending())
            @php($upiUrl = null)
            @if($paymentIsPending && $subscriptionConfigured)
                @php($upiUrl = app(\App\Services\Subscription\SubscriptionPaymentService::class)->upiUrl($payment))
            @endif

            <div class="rounded-3xl border border-white/10 bg-[#111]/80 backdrop-blur-xl p-8 shadow-2xl">
                @if($user->is_admin)
                    <div class="flex items-start justify-between gap-6">
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.2em] text-amber-400">Admin Access</p>
                            <h1 class="mt-3 text-3xl font-black">Premium bypass enabled</h1>
                            <p class="mt-3 text-slate-400">Administrators are exempt from the membership requirement.</p>
                        </div>
                        <div class="rounded-2xl bg-amber-500/10 border border-amber-500/20 px-4 py-3 text-amber-300 font-black">ADMIN</div>
                    </div>
                @else
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-8">
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.2em] {{ $status->value === 'active' ? 'text-emerald-400' : ($status->value === 'trial' ? 'text-amber-400' : 'text-rose-400') }}">
                                {{ $status->label() }}
                            </p>
                            <h1 class="mt-3 text-3xl sm:text-4xl font-black">
                                @if(in_array($status->value, ['trial', 'active'], true))
                                    {{ $days }} {{ $days === 1 ? 'day' : 'days' }} remaining
                                @else
                                    Gateway access is locked
                                @endif
                            </h1>
                            <p class="mt-3 text-slate-400">
                                @if($expiry)
                                    Expires {{ $expiry->timezone(config('app.timezone'))->format('d M Y, h:i A') }}
                                @else
                                    No active membership.
                                @endif
                            </p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/[0.03] px-5 py-4 min-w-[180px]">
                            <div class="text-xs uppercase tracking-widest font-black text-slate-500">Plan</div>
                            <div class="mt-1 text-xl font-black">{{ $status->value === 'trial' ? 'Free Trial' : ($status->value === 'active' ? 'Exclusive' : 'Locked') }}</div>
                            <div class="text-sm text-slate-500 mt-1">₹299 / 30 days</div>
                        </div>
                    </div>

                    <div class="mt-10 rounded-2xl border border-amber-500/20 bg-amber-500/[0.05] p-6">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
                            <div>
                                <div class="text-xs font-black uppercase tracking-widest text-amber-400">Exclusive Plan</div>
                                <div class="mt-2 text-3xl font-black">₹299 <span class="text-base text-slate-500">/ 30 days</span></div>
                                <p class="mt-2 text-sm text-slate-400">Pay by UPI. Fam Gateway verifies the payment through the administrator's Gmail payment mailbox.</p>
                            </div>
                            @if($paymentIsPending && $upiUrl)
                                <a href="{{ $upiUrl }}" class="shrink-0 rounded-xl bg-amber-500 px-5 py-3 text-center font-black text-black hover:bg-amber-400">Open UPI App</a>
                            @else
                                <form method="POST" action="{{ route('subscription.create') }}">
                                    @csrf
                                    <button type="submit" class="shrink-0 rounded-xl bg-amber-500 px-5 py-3 font-black text-black hover:bg-amber-400">
                                        {{ $status->value === 'active' ? 'Renew for ₹299' : 'Subscribe for ₹299' }}
                                    </button>
                                </form>
                            @endif
                        </div>

                        @if($paymentIsPending)
                            <div class="mt-6 grid sm:grid-cols-2 gap-4">
                                <div class="rounded-xl bg-black/20 border border-white/5 p-4">
                                    <div class="text-[11px] uppercase tracking-widest text-slate-500 font-black">Payment ID</div>
                                    <div class="mt-1 font-mono text-sm text-white break-all">{{ $payment->payment_id }}</div>
                                    <div class="text-xs text-slate-500 mt-2">Session expires {{ $payment->expires_at?->timezone(config('app.timezone'))->format('d M, h:i A') }}</div>
                                </div>
                                <div class="rounded-xl bg-black/20 border border-white/5 p-4">
                                    <div class="text-[11px] uppercase tracking-widest text-slate-500 font-black">Amount</div>
                                    <div class="mt-1 text-xl font-black text-white">₹299.00</div>
                                    <div class="text-xs text-slate-500 mt-2">Pay the exact amount.</div>
                                </div>
                            </div>

                            @if($upiUrl)
                                <div class="mt-6 flex flex-col items-center">
                                    <div class="bg-white rounded-2xl p-4">
                                        <img
                                            src="{{ url('/api/qr?data=' . urlencode($upiUrl)) }}"
                                            alt="UPI QR code for ₹299"
                                            class="w-56 h-56 rounded-xl object-contain"
                                            loading="eager"
                                        >
                                    </div>
                                    <p class="mt-3 text-xs text-slate-500 text-center">Scan with any UPI app, pay exactly ₹299, then press Verify Payment.</p>
                                </div>

                                <form method="POST" action="{{ route('subscription.verify') }}" class="mt-6">
                                    @csrf
                                    <input type="hidden" name="payment_id" value="{{ $payment->id }}">
                                    <button type="submit" class="w-full rounded-xl border border-emerald-500/30 bg-emerald-500/10 py-3 font-black text-emerald-300 hover:bg-emerald-500/20">
                                        I've Paid — Verify Payment
                                    </button>
                                </form>
                            @else
                                <div class="mt-5 rounded-xl border border-rose-500/20 bg-rose-500/10 p-4 text-sm text-rose-200">
                                    Subscription payments are not configured yet. Please contact the administrator.
                                </div>
                            @endif
                        @elseif(!$subscriptionConfigured)
                            <div class="mt-5 rounded-xl border border-rose-500/20 bg-rose-500/10 p-4 text-sm text-rose-200">
                                Subscription UPI is not configured. An administrator must set <code class="font-mono">SUBSCRIPTION_UPI_ID</code> before payments can be accepted.
                            </div>
                        @endif
                    </div>

                    <div class="mt-6 rounded-2xl border border-white/10 bg-white/[0.025] p-5 text-sm text-slate-500">
                        <strong class="text-slate-300">Verification note:</strong>
                        payment confirmation is based on the configured subscription Gmail mailbox, exact ₹299 amount, UTR and payment time. Never upload screenshots or payment credentials to the site.
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
