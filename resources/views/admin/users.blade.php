@extends('admin.layout')

@section('content')
<div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4 animate-[fadeIn_0.5s_ease]">
    <div>
        <h1 class="text-4xl font-extrabold text-white flex items-center gap-3 tracking-tight">Manage Users</h1>
        <p class="text-gray-400 mt-2 text-base">View registered users and manage their API access.</p>
    </div>
    
    <form action="{{ route('admin.users') }}" method="GET" class="flex flex-col md:flex-row gap-3 w-full md:w-auto">
        <div class="relative flex-1 md:w-64">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search name or email..." class="bg-slate-800/50 border border-white/10 text-white text-sm rounded-xl pl-10 pr-4 py-2.5 focus:border-red-500/50 focus:ring-1 focus:ring-red-500/50 transition-all w-full outline-none">
        </div>
        
        <select name="role" class="bg-slate-800/50 border border-white/10 text-white text-sm rounded-xl px-4 py-2.5 focus:border-red-500/50 focus:ring-1 focus:ring-red-500/50 outline-none w-full md:w-auto cursor-pointer">
            <option value="">All Roles</option>
            <option value="admin" {{ ($roleFilter ?? '') === 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="user" {{ ($roleFilter ?? '') === 'user' ? 'selected' : '' }}>User</option>
        </select>

        <select name="status" class="bg-slate-800/50 border border-white/10 text-white text-sm rounded-xl px-4 py-2.5 focus:border-red-500/50 focus:ring-1 focus:ring-red-500/50 outline-none w-full md:w-auto cursor-pointer">
            <option value="">All API Status</option>
            <option value="active" {{ ($statusFilter ?? '') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="suspended" {{ ($statusFilter ?? '') === 'suspended' ? 'selected' : '' }}>Suspended</option>
            <option value="unconfigured" {{ ($statusFilter ?? '') === 'unconfigured' ? 'selected' : '' }}>Not Configured</option>
        </select>
        
        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2.5 px-6 rounded-xl transition-colors shadow-[0_0_15px_rgba(239,68,68,0.2)]">
            Filter
        </button>
        
        @if($search || $roleFilter || $statusFilter)
            <a href="{{ route('admin.users') }}" class="bg-white/5 hover:bg-white/10 text-white font-bold py-2.5 px-6 rounded-xl transition-colors text-center border border-white/10">
                Clear
            </a>
        @endif
    </form>
</div>

<div class="glass-card overflow-hidden animate-[fadeIn_0.5s_ease_backwards]" style="animation-delay: 0.1s">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-white/10 bg-white/[0.02]">
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">ID</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">User Details</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Role</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">API Status</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-widest">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($users as $user)
                <tr class="hover:bg-white/[0.02] transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-500 font-mono">#{{ $user->id }}</td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-white text-base">{{ $user->name }}</div>
                        <div class="text-xs text-gray-500">{{ $user->email }}</div>
                    </td>
                    <td class="px-6 py-4">
                        @if($user->is_admin)
                            <span class="bg-red-500/15 text-red-400 border border-red-500/30 text-xs font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">Admin</span>
                        @else
                            <span class="bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 text-xs font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">User</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($user->apiUser)
                            @if($user->apiUser->status === 'active')
                                <span class="bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 text-xs font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">Active</span>
                            @else
                                <span class="bg-red-500/15 text-red-400 border border-red-500/30 text-xs font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">Suspended</span>
                            @endif
                        @else
                            <span class="text-gray-500 text-sm italic">Not configured</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.role', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    @if($user->is_admin)
                                        <button type="submit" onclick="return confirm('Are you sure you want to remove admin privileges from this user?')" class="bg-gray-500/10 text-gray-400 border border-gray-500/30 hover:bg-gray-500/20 px-3 py-1.5 rounded-md text-xs font-bold transition-colors">
                                            Remove Admin
                                        </button>
                                    @else
                                        <button type="submit" onclick="return confirm('Are you sure you want to make this user an admin?')" class="bg-red-500/10 text-red-400 border border-red-500/30 hover:bg-red-500/20 px-3 py-1.5 rounded-md text-xs font-bold transition-colors">
                                            Make Admin
                                        </button>
                                    @endif
                                </form>
                            @endif

                            @if($user->apiUser)
                                <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    @if($user->apiUser->status === 'active')
                                        <button type="submit" onclick="return confirm('Are you sure you want to suspend this user?')" class="bg-amber-500/10 text-amber-500 border border-amber-500/30 hover:bg-amber-500/20 px-3 py-1.5 rounded-md text-xs font-bold transition-colors">
                                            Suspend API
                                        </button>
                                    @else
                                        <button type="submit" class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 hover:bg-emerald-500/20 px-3 py-1.5 rounded-md text-xs font-bold transition-colors">
                                            Activate API
                                        </button>
                                    @endif
                                </form>

                                <form action="{{ route('admin.users.remove_api', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('WARNING: This will permanently delete the API configuration for this user. Are you sure?')" class="bg-red-500/10 text-red-400 border border-red-500/30 hover:bg-red-500/20 px-3 py-1.5 rounded-md text-xs font-bold transition-colors shadow-[0_0_10px_rgba(239,68,68,0.1)]">
                                        Remove API
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">No users found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="p-4 border-t border-white/10 bg-black/20">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
