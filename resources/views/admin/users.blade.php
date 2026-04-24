@extends('layouts.app')
@section('title', 'Utilisateurs — Admin')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-12">
    <h1 class="font-serif text-3xl font-light text-white mb-8">Gestion des Utilisateurs</h1>

    <div class="border-gradient rounded-2xl overflow-hidden" style="background:rgba(22,33,62,0.6)">
        <table class="w-full">
            <thead>
                <tr class="border-b border-white/5">
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase text-left">Utilisateur</th>
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase text-left">Email</th>
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase text-left">Commandes</th>
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase text-left">Produits</th>
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase text-left">Rôle</th>
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase text-left">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach($users as $user)
                    <tr class="hover:bg-white/2 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold text-white shrink-0"
                                     style="background:linear-gradient(135deg,#7c3aed,#5b21b6)">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <p class="text-sm text-white/70">{{ $user->name }}</p>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-sm text-white/40">{{ $user->email }}</td>
                        <td class="px-5 py-4 text-sm text-white/40 text-center">{{ $user->orders_count }}</td>
                        <td class="px-5 py-4 text-sm text-white/40 text-center">{{ $user->products_count }}</td>
                        <td class="px-5 py-4">
                            <span class="text-xs px-2 py-1 rounded-full border
                                {{ $user->isAdmin()
                                    ? 'text-purple-400 border-purple-500/30 bg-purple-900/20'
                                    : 'text-white/40 border-white/10 bg-white/5' }}">
                                {{ $user->isAdmin() ? 'Admin' : 'Utilisateur' }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.role', $user) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                            class="text-xs px-3 py-1 rounded-lg border border-white/10 hover:border-white/20 transition-colors
                                                {{ $user->isAdmin() ? 'text-red-400/60 hover:text-red-400' : 'text-purple-400/60 hover:text-purple-400' }}">
                                        {{ $user->isAdmin() ? 'Retirer Admin' : 'Rendre Admin' }}
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-white/20">Vous</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $users->links('vendor.pagination.custom') }}</div>
</div>
@endsection
