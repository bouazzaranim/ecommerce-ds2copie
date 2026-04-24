@extends('layouts.app')
@section('title', 'Commande '.$order->order_number.' — Malachite')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-16">
    <div class="flex items-center gap-4 mb-10">
        <a href="{{ route('orders.index') }}" class="text-white/30 hover:text-white/60 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <p class="text-xs tracking-[0.3em] text-white/30 uppercase mb-1">Détail de la commande</p>
            <h1 class="font-serif text-3xl font-light text-white">{{ $order->order_number }}</h1>
        </div>
    </div>

    {{-- Statut --}}
    <div class="border-gradient rounded-2xl p-5 mb-6 flex items-center justify-between" style="background:rgba(22,33,62,0.6)">
        <div>
            <p class="text-xs text-white/30 mb-1">Statut</p>
            @php $c = $order->statusColor(); @endphp
            <span class="text-sm px-3 py-1 rounded-full border text-{{ $c }}-400 border-{{ $c }}-500/30 bg-{{ $c }}-900/20">
                {{ $order->statusLabel() }}
            </span>
        </div>
        <div class="text-right">
            <p class="text-xs text-white/30 mb-1">Date</p>
            <p class="text-sm text-white/60">{{ $order->created_at->format('d/m/Y à H:i') }}</p>
        </div>
        <div class="text-right">
            <p class="text-xs text-white/30 mb-1">Total</p>
            <p class="font-serif text-xl" style="color:#d4af37">{{ number_format($order->total_amount, 2, ',', ' ') }} €</p>
        </div>
    </div>

    {{-- Articles --}}
    <div class="border-gradient rounded-2xl p-6 mb-6" style="background:rgba(22,33,62,0.6)">
        <h2 class="font-serif text-xl text-white mb-4">Articles commandés</h2>
        <div class="space-y-4">
            @foreach($order->items as $item)
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-lg overflow-hidden shrink-0" style="background:rgba(124,58,237,0.1)">
                        @if($item->product && $item->product->image)
                            <img src="{{ asset('storage/'.$item->product->image) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-xl">💎</div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-white/80">{{ $item->product->name ?? 'Produit supprimé' }}</p>
                        <p class="text-xs text-white/30">{{ number_format($item->unit_price, 2, ',', ' ') }} € × {{ $item->quantity }}</p>
                    </div>
                    <p class="text-sm font-light" style="color:#d4af37">{{ number_format($item->total_price, 2, ',', ' ') }} €</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Livraison --}}
    <div class="border-gradient rounded-2xl p-6 mb-6" style="background:rgba(22,33,62,0.6)">
        <h2 class="font-serif text-xl text-white mb-4">Adresse de Livraison</h2>
        <p class="text-sm text-white/60">{{ $order->shipping_address }}</p>
        <p class="text-sm text-white/60">{{ $order->shipping_zip }} {{ $order->shipping_city }}</p>
        <p class="text-sm text-white/60">{{ $order->shipping_country }}</p>
        @if($order->notes)
            <p class="text-xs text-white/30 mt-3 italic">Note : {{ $order->notes }}</p>
        @endif
    </div>

    @if($order->status === 'pending')
        <form method="POST" action="{{ route('orders.cancel', $order) }}">
            @csrf
            <button type="submit" onclick="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?')"
                    class="w-full py-3 rounded-xl border border-red-500/30 text-red-400/70 hover:text-red-400 hover:border-red-500/50 text-sm tracking-wider transition-colors">
                Annuler la commande
            </button>
        </form>
    @endif
</div>
@endsection
