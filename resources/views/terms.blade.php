<x-guest-layout>
    <div class="text-left w-full max-w-2xl mx-auto py-6">
        <h1 class="text-3xl font-black text-white mb-2">Terms of Service</h1>
        <p class="text-slate-400 text-sm font-medium mb-8">Last updated: {{ date('F j, Y') }}</p>

        <div class="space-y-6 text-slate-300 text-sm leading-relaxed">
            <section>
                <h2 class="text-xl font-bold text-white mb-3">1. Acceptance of Terms</h2>
                <p>By accessing and using FamAPI, you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to abide by these terms, please do not use this service.</p>
            </section>

            <section>
                <h2 class="text-xl font-bold text-white mb-3">2. Description of Service</h2>
                <p>FamAPI provides developers with a robust API to verify and manage payments dynamically using IMAP protocols. We are not a bank or financial institution, but a software layer enabling payment detection.</p>
            </section>

            <section>
                <h2 class="text-xl font-bold text-white mb-3">3. Account Security</h2>
                <p>You are responsible for maintaining the confidentiality of your API keys and Google app passwords. You agree to notify us immediately of any unauthorized use of your account or any other breach of security.</p>
            </section>

            <section>
                <h2 class="text-xl font-bold text-white mb-3">4. Rate Limiting and Usage</h2>
                <p>We reserve the right to throttle, pause, or terminate accounts that abuse the API or exceed reasonable rate limits without prior notice.</p>
            </section>
        </div>
        
        <div class="mt-10">
            <a href="{{ route('register') }}" class="text-amber-500 font-bold hover:text-amber-400 transition-colors">&larr; Back to Registration</a>
        </div>
    </div>
</x-guest-layout>
