@extends('layouts.app')
@section('title', 'Mon Profil — Malachite')

@section('content')
<div class="max-w-2xl mx-auto px-6 py-16">
    <div class="mb-10">
        <p class="text-xs tracking-[0.3em] text-white/30 uppercase mb-3">Paramètres</p>
        <h1 class="font-serif text-4xl font-light text-white">Mon Profil</h1>
    </div>

    {{-- Succès --}}
    @if(session('status') === 'profile-updated')
        <div class="mb-6 px-4 py-3 rounded-xl border border-green-500/30 bg-green-900/20 text-sm text-green-400">
            Profil mis à jour avec succès.
        </div>
    @endif

    {{-- Infos profil --}}
    <div class="border-gradient rounded-2xl p-6 mb-6" style="background:rgba(22,33,62,0.6)">
        <h2 class="font-serif text-lg text-white mb-5">Informations personnelles</h2>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf @method('patch')

            <div>
                <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Nom</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amethyst/50">
                @error('name')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amethyst/50">
                @error('email')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="btn-primary px-6 py-3 rounded-xl text-white text-sm tracking-wider">
                Sauvegarder
            </button>
        </form>
    </div>

    {{-- Changer mot de passe --}}
    <div class="border-gradient rounded-2xl p-6 mb-6" style="background:rgba(22,33,62,0.6)">
        <h2 class="font-serif text-lg text-white mb-5">Modifier le mot de passe</h2>

        @if(session('status') === 'password-updated')
            <div class="mb-4 text-sm text-green-400">Mot de passe mis à jour.</div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf @method('put')

            <div>
                <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Mot de passe actuel</label>
                <input type="password" name="current_password"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amethyst/50">
                @error('current_password', 'updatePassword')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Nouveau mot de passe</label>
                <input type="password" name="password"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amethyst/50">
                @error('password', 'updatePassword')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Confirmer le nouveau mot de passe</label>
                <input type="password" name="password_confirmation"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amethyst/50">
            </div>

            <button type="submit" class="btn-primary px-6 py-3 rounded-xl text-white text-sm tracking-wider">
                Changer le mot de passe
            </button>
        </form>
    </div>

    {{-- Supprimer le compte --}}
    <div class="border border-red-500/20 rounded-2xl p-6" style="background:rgba(30,10,10,0.4)">
        <h2 class="font-serif text-lg text-red-400/80 mb-3">Zone de danger</h2>
        <p class="text-sm text-white/30 mb-4">La suppression de votre compte est irréversible.</p>

        <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Supprimer définitivement votre compte ?')">
            @csrf @method('delete')
            <div class="mb-4">
                <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Confirmez votre mot de passe</label>
                <input type="password" name="password" required
                       class="w-full bg-white/5 border border-red-500/20 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-red-500/40">
                @error('password', 'userDeletion')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="px-6 py-3 rounded-xl border border-red-500/30 text-red-400/70 hover:text-red-400 hover:border-red-500/50 text-sm tracking-wider transition-all">
                Supprimer mon compte
            </button>
        </form>
    </div>
</div>
@endsection
