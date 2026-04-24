@extends('layouts.app')
@section('title', 'Finaliser la Commande — Malachite')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-16">
    <div class="mb-10">
        <p class="text-xs tracking-[0.3em] text-white/30 uppercase mb-3">Étape finale</p>
        <h1 class="font-serif text-4xl font-light text-white">Finaliser la Commande</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- ── Formulaire livraison ── --}}
        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('checkout.store') }}" class="space-y-5">
                @csrf

                <div class="border-gradient rounded-2xl p-6" style="background:rgba(22,33,62,0.6)">
                    <h2 class="font-serif text-xl text-white mb-5">Adresse de Livraison</h2>

                    <div class="space-y-4">
                        <div>
                            <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Adresse *</label>
                            <input type="text" name="shipping_address" value="{{ old('shipping_address') }}" required
                                   class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-white/20 focus:outline-none focus:border-amethyst/50 @error('shipping_address') border-red-500/50 @enderror"
                                   placeholder="15 rue de la Paix">
                            @error('shipping_address')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Ville *</label>
                                <input type="text" name="shipping_city" value="{{ old('shipping_city') }}" required
                                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-white/20 focus:outline-none focus:border-amethyst/50"
                                       placeholder="Paris">
                                @error('shipping_city')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Code Postal *</label>
                                <input type="text" name="shipping_zip" value="{{ old('shipping_zip') }}" required
                                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-white/20 focus:outline-none focus:border-amethyst/50"
                                       placeholder="75001">
                                @error('shipping_zip')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Pays *</label>
                            <input type="text" name="shipping_country" value="{{ old('shipping_country', 'France') }}" required
                                   class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-white/20 focus:outline-none focus:border-amethyst/50"
                                   placeholder="France">
                        </div>

                        <div>
                            <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Notes (optionnel)</label>
                            <textarea name="notes" rows="3"
                                      class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-white/20 focus:outline-none focus:border-amethyst/50 resize-none"
                                      placeholder="Instructions particulières pour la livraison...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full py-4 rounded-xl text-white text-sm tracking-widest font-medium">
                    ✨ Confirmer la Commande
                </button>
            </form>
        </div>

        {{-- ── Récapitulatif ── --}}
        <div>
            <div class="border-gradient rounded-2xl p-6 sticky top-24" style="background:rgba(22,33,62,0.7)">
                <h2 class="font-serif text-xl font-light text-white mb-5">Votre Commande</h2>

                <div class="space-y-3 mb-5">
                    @foreach($items as $item)
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg overflow-hidden shrink-0" style="background:rgba(124,58,237,0.1)">
                                @if($item['product']->image)
                                    <img src="{{ asset('storage/'.$item['product']->image) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-lg">{{ $item['product']->category->icon ?? '💎' }}</div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-white/70 truncate">{{ $item['product']->name }}</p>
                                <p class="text-xs text-white/30">× {{ $item['quantity'] }}</p>
                            </div>
                            <p class="text-sm text-white/60 shrink-0">{{ number_format($item['subtotal'], 2, ',', ' ') }} €</p>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-white/10 pt-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm text-white/40">Livraison</span>
                        <span class="text-sm text-green-400">Gratuite</span>
                    </div>
                    <div class="flex justify-between items-center pt-3 border-t border-white/10 mt-2">
                        <span class="text-white font-medium">Total</span>
                        <span class="font-serif text-2xl font-light" style="color:#d4af37">{{ number_format($total, 2, ',', ' ') }} €</span>
                    </div>
                </div>

                <div class="mt-5 p-3 rounded-xl border border-green-500/20 bg-green-900/20">
                    <div class="flex items-center gap-2 text-xs text-green-400/80">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Commande sécurisée & emballage luxe garanti
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
