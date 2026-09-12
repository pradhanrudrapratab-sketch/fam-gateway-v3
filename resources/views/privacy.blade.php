<x-guest-layout>
    <div class="text-left w-full max-w-2xl mx-auto py-6">
        <h1 class="text-3xl font-black text-white mb-2">Privacy Policy</h1>
        <p class="text-slate-400 text-sm font-medium mb-8">Last updated: {{ date('F j, Y') }}</p>

        <div class="space-y-6 text-slate-300 text-sm leading-relaxed">
            <section>
                <h2 class="text-xl font-bold text-white mb-3">1. Information We Collect</h2>
                <p>We collect information you provide directly to us, such as when you create or modify your account, request support, or configure your IMAP settings (including email addresses and app passwords). We also automatically collect API usage logs and technical metadata.</p>
            </section>

            <section>
                <h2 class="text-xl font-bold text-white mb-3">2. How We Use Information</h2>
                <p>We use the information we collect to provide, maintain, and improve our services. Specifically, your IMAP credentials are used exclusively by our background workers to scan for incoming payment emails.</p>
            </section>

            <section>
                <h2 class="text-xl font-bold text-white mb-3">3. Security</h2>
                <p>We take reasonable measures to help protect information about you from loss, theft, misuse and unauthorized access. However, no internet transmission is completely secure, and we cannot guarantee absolute security.</p>
            </section>

            <section>
                <h2 class="text-xl font-bold text-white mb-3">4. Third-Party Services</h2>
                <p>If you choose to authenticate via Google, we will retrieve your basic profile information (name and email) to provision your account.</p>
            </section>
        </div>
        
        <div class="mt-10">
            <a href="{{ route('register') }}" class="text-amber-500 font-bold hover:text-amber-400 transition-colors">&larr; Back to Registration</a>
        </div>
    </div>
</x-guest-layout>
