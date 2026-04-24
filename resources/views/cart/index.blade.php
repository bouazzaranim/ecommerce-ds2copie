@extends('layouts.app')
@section('title', 'Mon Panier — Malachite')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-16">
    <div class="mb-10">
        <p class="text-xs tracking-[0.3em] text-white/30 uppercase mb-3">Récapitulatif</p>
        <h1 class="font-serif text-4xl font-light text-white">Mon Panier</h1>
    </div>

    @if(empty($items))
        <div class="text-center py-24 border-gradient rounded-2xl" style="background:rgba(22,33,62,0.4)">
            <div class="text-6xl mb-4">🛒</div>
            <h2 class="font-serif text-2xl text-white/50 mb-2">Votre panier est vide</h2>
            <p class="text-sm text-white/30 mb-8">Découvrez nos pierres précieuses et ajoutez vos favorites</p>
            <a href="{{ route('shop.index') }}" class="btn-primary inline-block px-8 py-3 rounded-full text-white text-sm tracking-wider">
                Découvrir la Boutique
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- ── Articles ── --}}
            <div class="lg:col-span-2 space-y-4">
                @foreach($items as $item)
                    <div class="border-gradient rounded-2xl p-5 flex items-center gap-5" style="background:rgba(22,33,62,0.6)">

                        {{-- Image --}}
                        <a href="{{ route('shop.show', $item['product']) }}" class="shrink-0 w-20 h-20 rounded-xl overflow-hidden"
                           style="background:linear-gradient(135deg,rgba(124,58,237,0.1),rgba(16,185,129,0.05))">
                            @if($item['product']->image)
                                <img src="{{ asset('storage/'.$item['product']->image) }}" alt="{{ $item['product']->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-2xl">{{ $item['product']->category->icon ?? '💎' }}</div>
                            @endif
                        </a>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-white/30 mb-0.5">{{ $item['product']->category->name }}</p>
                            <a href="{{ route('shop.show', $item['product']) }}">
                                <h3 class="font-serif text-base text-white hover:text-purple-300 transition-colors truncate">{{ $item['product']->name }}</h3>
                            </a>
                            <p class="text-sm font-light mt-1" style="color:#d4af37">{{ number_format($item['product']->price, 2, ',', ' ') }} € / unité</p>
                        </div>

                        {{-- Quantité --}}
                        <form method="POST" action="{{ route('cart.update', $item['product']->id) }}" class="flex items-center border border-white/10 rounded-xl overflow-hidden">
                            @csrf @method('PATCH')
                            <button type="button" onclick="let i=this.nextElementSibling;i.value=Math.max(1,+i.value-1);this.form.submit()"
                                    class="px-3 py-2 text-white/40 hover:text-white hover:bg-white/5 transition-colors text-sm">−</button>
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['product']->stock }}"
                                   onchange="this.form.submit()"
                                   class="w-12 bg-transparent text-center text-white text-sm focus:outline-none">
                            <button type="button" onclick="let i=this.previousElementSibling;i.value=Math.min({{ $item['product']->stock }},+i.value+1);this.form.submit()"
                                    class="px-3 py-2 text-white/40 hover:text-white hover:bg-white/5 transition-colors text-sm">+</button>
                        </form>

                        {{-- Sous-total --}}
                        <div class="text-right shrink-0">
                            <p class="font-serif text-lg font-light" style="color:#d4af37">{{ number_format($item['subtotal'], 2, ',', ' ') }} €</p>
                        </div>

                        {{-- Supprimer --}}
                        <form method="POST" action="{{ route('cart.remove', $item['product']->id) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-white/20 hover:text-red-400 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                @endforeach

                {{-- Vider panier --}}
                <div class="flex justify-between items-center pt-2">
                    <a href="{{ route('shop.index') }}" class="text-sm text-white/30 hover:text-white/60 transition-colors">← Continuer mes achats</a>
                    <form method="POST" action="{{ route('cart.clear') }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-red-400/50 hover:text-red-400 transition-colors tracking-wider">
                            Vider le panier
                        </button>
                    </form>
                </div>
            </div>

            {{-- ── Récapitulatif ── --}}
            <div class="lg:col-span-1">
                <div class="border-gradient rounded-2xl p-6 sticky top-24" style="background:rgba(22,33,62,0.7)">
                    <h2 class="font-serif text-xl font-light text-white mb-6">Récapitulatif</h2>

                    <div class="space-y-3 mb-6">
                        @foreach($items as $item)
                            <div class="flex justify-between text-sm">
                                <span class="text-white/50 truncate max-w-[60%]">{{ $item['product']->name }} × {{ $item['quantity'] }}</span>
                                <span class="text-white/70">{{ number_format($item['subtotal'], 2, ',', ' ') }} €</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-white/10 pt-4 mb-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-white/50">Sous-total</span>
                            <span class="text-sm text-white/70">{{ number_format($total, 2, ',', ' ') }} €</span>
                        </div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-white/50">Livraison</span>
                            <span class="text-sm text-green-400">Gratuite</span>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t border-white/10 mt-3">
                            <span class="font-medium text-white">Total</span>
                            <span class="font-serif text-2xl font-light" style="color:#d4af37">{{ number_format($total, 2, ',', ' ') }} €</span>
                        </div>
                    </div>

                    @auth
                        <a href="{{ route('checkout.index') }}" class="btn-primary block w-full py-3.5 rounded-xl text-white text-center text-sm tracking-wider font-medium">
                            Commander →
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary block w-full py-3.5 rounded-xl text-white text-center text-sm tracking-wider font-medium">
                            Se connecter pour commander
                        </a>
                    @endauth

                    <div class="flex items-center justify-center gap-4 mt-5">
                        <div class="flex items-center gap-1 text-xs text-white/25">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Paiement sécurisé
                        </div>
                        <div class="flex items-center gap-1 text-xs text-white/25">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                            Emballage luxe
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
