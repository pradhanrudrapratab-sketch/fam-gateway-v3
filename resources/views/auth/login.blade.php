<x-guest-layout>
    <div class="mb-10 text-center">
        <div class="w-16 h-16 bg-amber-500/10 rounded-2xl mx-auto flex items-center justify-center mb-4 border border-amber-500/20">
            <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </div>
        <h2 class="text-3xl font-black text-white tracking-tight">Welcome back</h2>
        <p class="text-sm text-slate-400 mt-2">Sign in with your email or Google account.</p>
    </div>

    <div id="firebase-error" class="hidden mb-5 rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-300"></div>
    <div id="firebase-loading" class="hidden mb-5 rounded-xl border border-amber-500/20 bg-amber-500/10 px-4 py-3 text-sm text-amber-300">Authenticating…</div>

    <form id="email-login" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Email Address</label>
            <input id="email" type="email" required autocomplete="email" class="form-input block w-full rounded-xl transition-all sm:text-sm" placeholder="developer@example.com">
        </div>
        <div>
            <div class="flex items-center justify-between mb-2">
                <label for="password" class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Password</label>
                <button type="button" id="forgot-password" class="text-xs font-bold text-amber-500 hover:text-amber-400">Forgot password?</button>
            </div>
            <input id="password" type="password" required autocomplete="current-password" class="form-input block w-full rounded-xl transition-all sm:text-sm" placeholder="••••••••">
        </div>
        <button id="email-submit" type="submit" class="w-full py-3.5 rounded-xl text-sm font-extrabold text-black bg-amber-500 hover:bg-amber-400 transition-all">Sign In</button>
    </form>

    <div class="relative py-6">
        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-white/10"></div></div>
        <div class="relative flex justify-center"><span class="px-3 bg-[#0a0a0a] text-xs font-bold text-slate-500 uppercase tracking-widest">Or</span></div>
    </div>

    <button id="google-login" type="button" class="w-full flex justify-center items-center gap-3 py-3.5 px-4 border border-white/10 rounded-xl text-sm font-extrabold text-white bg-white/5 hover:bg-white/10 transition-all">
        <svg class="w-5 h-5" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
        Continue with Google
    </button>

    <p class="text-center text-sm text-slate-400 mt-7">Don't have an account? <a href="{{ route('register') }}" class="font-bold text-amber-500 hover:text-amber-400">Create one</a></p>

    <script type="module">
        import { initializeApp } from 'https://www.gstatic.com/firebasejs/11.0.2/firebase-app.js';
        import { getAuth, signInWithEmailAndPassword, signInWithPopup, GoogleAuthProvider, sendPasswordResetEmail } from 'https://www.gstatic.com/firebasejs/11.0.2/firebase-auth.js';

        const firebaseConfig = @json(config('services.firebase.client'));
        const app = initializeApp(firebaseConfig);
        const auth = getAuth(app);
        const googleProvider = new GoogleAuthProvider();
        const errorBox = document.getElementById('firebase-error');
        const loading = document.getElementById('firebase-loading');
        const csrf = document.querySelector('meta[name="csrf-token"]').content;

        function showError(message) { errorBox.textContent = message; errorBox.classList.remove('hidden'); }
        function setLoading(on) { loading.classList.toggle('hidden', !on); }

        async function finishFirebaseLogin(user) {
            setLoading(true); errorBox.classList.add('hidden');
            const idToken = await user.getIdToken(true);
            const response = await fetch('{{ route('firebase.login') }}', {
                method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf},
                body: JSON.stringify({id_token: idToken})
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Authentication failed.');
            window.location.href = data.redirect || '{{ route('dashboard') }}';
        }

        document.getElementById('email-login').addEventListener('submit', async (e) => {
            e.preventDefault(); errorBox.classList.add('hidden');
            try { const cred = await signInWithEmailAndPassword(auth, document.getElementById('email').value.trim(), document.getElementById('password').value); await finishFirebaseLogin(cred.user); }
            catch (e) { showError(e.message.replace('Firebase: ', '').replace(/ \(.+\)$/, '')); setLoading(false); }
        });
        document.getElementById('google-login').addEventListener('click', async () => {
            try { const cred = await signInWithPopup(auth, googleProvider); await finishFirebaseLogin(cred.user); }
            catch (e) { showError(e.message.replace('Firebase: ', '').replace(/ \(.+\)$/, '')); setLoading(false); }
        });
        document.getElementById('forgot-password').addEventListener('click', async () => {
            const address = document.getElementById('email').value.trim();
            if (!address) return showError('Enter your email address first.');
            try { await sendPasswordResetEmail(auth, address); showError('Password reset email sent. Check your inbox.'); errorBox.className = errorBox.className.replace('text-red-300','text-emerald-300'); }
            catch (e) { showError(e.message.replace('Firebase: ', '').replace(/ \(.+\)$/, '')); }
        });
    </script>
</x-guest-layout>
