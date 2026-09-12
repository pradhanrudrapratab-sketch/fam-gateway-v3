<x-app-layout>
    <div class="p-8 max-w-[1200px] mx-auto space-y-8">
        <div>
            <h1 class="text-2xl font-black text-white">Profile</h1>
            <p class="text-[15px] text-slate-400 mt-1 font-medium">Manage your profile. Authentication is securely handled by Firebase.</p>
        </div>

        <div class="space-y-8">
            <div class="p-8 glass-panel sm:rounded-2xl shadow-2xl">
                <div class="max-w-xl text-white">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>


            </div>

            <div class="p-8 glass-panel sm:rounded-2xl shadow-2xl">
                <div class="max-w-xl text-white">
                    <header class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center">
                            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-white">Firebase Authentication</h2>
                            <p class="text-sm text-slate-400 mt-1">Your login identity is managed by Firebase.</p>
                        </div>
                    </header>
                    <div class="bg-white/5 border border-white/10 rounded-xl p-5 space-y-3">
                        <div class="flex justify-between gap-4"><span class="text-slate-400 text-sm">Email</span><span class="text-white text-sm font-semibold break-all">{{ $user->email }}</span></div>
                        <div class="flex justify-between gap-4"><span class="text-slate-400 text-sm">Provider</span><span class="text-emerald-400 text-sm font-semibold">{{ $user->firebase_uid ? 'Firebase' : 'Legacy account' }}</span></div>
                        <p class="text-xs text-slate-500 pt-2">Use the Firebase sign-in flow to change your password or authentication provider.</p>
                    </div>
                </div>
            </div>

            <div class="p-8 glass-panel sm:rounded-2xl shadow-2xl">
                <div class="max-w-xl text-white">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
