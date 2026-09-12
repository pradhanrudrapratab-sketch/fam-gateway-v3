<x-guest-layout>
    <div class="mb-10 text-center">
        <div class="w-16 h-16 bg-amber-500/10 rounded-2xl mx-auto flex items-center justify-center mb-4 border border-amber-500/20">
            <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
        </div>
        <h2 class="text-3xl font-black text-white tracking-tight">Create an account</h2>
        <p class="text-sm text-slate-400 mt-2">Start your Fam Gateway account.</p>
    </div>

    <div id="firebase-error" class="hidden mb-5 rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-300"></div>
    <div id="firebase-loading" class="hidden mb-5 rounded-xl border border-amber-500/20 bg-amber-500/10 px-4 py-3 text-sm text-amber-300">Creating your account…</div>

    <form id="email-register" class="space-y-5">
        @csrf
        <div><label for="name" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Full Name</label><input id="name" type="text" required maxlength="255" autocomplete="name" class="form-input block w-full rounded-xl transition-all sm:text-sm" placeholder="John Doe"></div>
        <div><label for="email" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Email Address</label><input id="email" type="email" required autocomplete="email" class="form-input block w-full rounded-xl transition-all sm:text-sm" placeholder="developer@example.com"></div>
        <div><label for="password" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Password</label><input id="password" type="password" required minlength="8" autocomplete="new-password" class="form-input block w-full rounded-xl transition-all sm:text-sm" placeholder="At least 8 characters"></div>
        <div><label for="password_confirmation" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Confirm Password</label><input id="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="form-input block w-full rounded-xl transition-all sm:text-sm" placeholder="Repeat password"></div>
        <button type="submit" class="w-full py-3.5 rounded-xl text-sm font-extrabold text-black bg-amber-500 hover:bg-amber-400 transition-all">Create Account</button>
    </form>

    <div class="relative py-6"><div class="absolute inset-0 flex items-center"><div class="w-full border-t border-white/10"></div></div><div class="relative flex justify-center"><span class="px-3 bg-[#0a0a0a] text-xs font-bold text-slate-500 uppercase tracking-widest">Or</span></div></div>

    <button id="google-register" type="button" class="w-full flex justify-center items-center gap-3 py-3.5 px-4 border border-white/10 rounded-xl text-sm font-extrabold text-white bg-white/5 hover:bg-white/10 transition-all">
        <svg class="w-5 h-5" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98-.66-2.23-1.06-3.71-1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
        Continue with Google
    </button>

    <p class="text-center text-sm text-slate-400 mt-7">Already have an account? <a href="{{ route('login') }}" class="font-bold text-amber-500 hover:text-amber-400">Sign in</a></p>

    <script type="module">
        import { initializeApp } from 'https://www.gstatic.com/firebasejs/11.0.2/firebase-app.js';
        import { getAuth, createUserWithEmailAndPassword, updateProfile, signInWithPopup, GoogleAuthProvider } from 'https://www.gstatic.com/firebasejs/11.0.2/firebase-auth.js';
        const app = initializeApp(@json(config('services.firebase.client')));
        const auth = getAuth(app); const provider = new GoogleAuthProvider();
        const errorBox = document.getElementById('firebase-error'); const loading = document.getElementById('firebase-loading');
        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        function err(m){ errorBox.textContent=m; errorBox.classList.remove('hidden'); }
        async function finish(user){ loading.classList.remove('hidden'); const token=await user.getIdToken(true); const r=await fetch('{{ route('firebase.login') }}',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},body:JSON.stringify({id_token:token})}); const d=await r.json(); if(!r.ok) throw new Error(d.message||'Authentication failed.'); location.href=d.redirect||'{{ route('dashboard') }}'; }
        document.getElementById('email-register').addEventListener('submit', async e=>{e.preventDefault(); errorBox.classList.add('hidden'); if(document.getElementById('password').value!==document.getElementById('password_confirmation').value)return err('Passwords do not match.'); try{const c=await createUserWithEmailAndPassword(auth,document.getElementById('email').value.trim(),document.getElementById('password').value); await updateProfile(c.user,{displayName:document.getElementById('name').value.trim()}); await finish(c.user);}catch(e){err(e.message.replace('Firebase: ','').replace(/ \(.+\)$/,''));loading.classList.add('hidden');}});
        document.getElementById('google-register').addEventListener('click',async()=>{try{const c=await signInWithPopup(auth,provider);await finish(c.user);}catch(e){err(e.message.replace('Firebase: ','').replace(/ \(.+\)$/,''));loading.classList.add('hidden');}});
    </script>
</x-guest-layout>
