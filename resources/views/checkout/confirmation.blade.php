@extends('layouts.app')
@section('title', 'Commande Confirmée — Malachite')

@section('content')
<div class="max-w-2xl mx-auto px-6 py-20 text-center">
    <div class="text-6xl mb-6 animate-bounce">✨</div>
    <h1 class="font-serif text-4xl font-light text-white mb-3 text-glow">Commande Confirmée</h1>
    <p class="text-white/40 mb-2">Merci pour votre commande !</p>
    <p class="text-sm text-white/30 mb-10">Référence : <span class="text-amethyst-light font-mono">{{ $order->order_number }}</span></p>

    <div class="border-gradient rounded-2xl p-6 text-left mb-8" style="background:rgba(22,33,62,0.6)">
        <h2 class="font-serif text-xl text-white mb-4">Récapitulatif</h2>
        <div class="space-y-3 mb-4">
            @foreach($order->items as $item)
                <div class="flex justify-between text-sm">
                    <span class="text-white/60">{{ $item->product->name }} × {{ $item->quantity }}</span>
                    <span class="text-white/70">{{ number_format($item->total_price, 2, ',', ' ') }} €</span>
                </div>
            @endforeach
        </div>
        <div class="border-t border-white/10 pt-3 flex justify-between">
            <span class="text-white font-medium">Total</span>
            <span class="font-serif text-xl" style="color:#d4af37">{{ number_format($order->total_amount, 2, ',', ' ') }} €</span>
        </div>
    </div>

    <div class="flex gap-4 justify-center">
        <a href="{{ route('orders.show', $order) }}" class="btn-outline px-6 py-3 rounded-full text-white/60 text-sm tracking-wider">
            Voir ma commande
        </a>
        <a href="{{ route('shop.index') }}" class="btn-primary px-6 py-3 rounded-full text-white text-sm tracking-wider">
            Continuer mes achats
        </a>
    </div>
</div>
@endsection
