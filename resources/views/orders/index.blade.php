@extends('layouts.app')
@section('title', 'Mes Commandes — Malachite')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-16">
    <div class="mb-10">
        <p class="text-xs tracking-[0.3em] text-white/30 uppercase mb-3">Historique</p>
        <h1 class="font-serif text-4xl font-light text-white">Mes Commandes</h1>
    </div>

    @if($orders->isEmpty())
        <div class="text-center py-20 border-gradient rounded-2xl" style="background:rgba(22,33,62,0.4)">
            <div class="text-5xl mb-4">📦</div>
            <p class="font-serif text-xl text-white/50 mb-4">Aucune commande</p>
            <a href="{{ route('shop.index') }}" class="btn-primary inline-block px-6 py-3 rounded-full text-white text-sm">
                Découvrir la Boutique
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="border-gradient rounded-2xl p-5" style="background:rgba(22,33,62,0.6)">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <p class="text-sm font-mono text-white/70">{{ $order->order_number }}</p>
                            <p class="text-xs text-white/30 mt-0.5">{{ $order->created_at->format('d/m/Y à H:i') }}</p>
                        </div>
                        <div class="text-right">
                            @php
                                $colors = ['pending'=>'yellow','validated'=>'green','cancelled'=>'red','shipped'=>'blue','delivered'=>'purple'];
                                $c = $colors[$order->status] ?? 'gray';
                            @endphp
                            <span class="text-xs px-3 py-1 rounded-full border text-{{ $c }}-400 border-{{ $c }}-500/30 bg-{{ $c }}-900/20">
                                {{ $order->statusLabel() }}
                            </span>
                            <p class="font-serif text-lg font-light mt-2" style="color:#d4af37">{{ number_format($order->total_amount, 2, ',', ' ') }} €</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach($order->items as $item)
                            <div class="flex items-center gap-2 bg-white/5 rounded-lg px-3 py-1.5">
                                <span class="text-sm text-white/60">{{ $item->product->name ?? 'Produit supprimé' }}</span>
                                <span class="text-xs text-white/30">× {{ $item->quantity }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('orders.show', $order) }}" class="btn-outline text-xs text-white/50 px-4 py-2 rounded-full hover:text-white transition-colors">
                            Voir le détail
                        </a>
                        @if($order->status === 'pending')
                            <form method="POST" action="{{ route('orders.cancel', $order) }}">
                                @csrf
                                <button type="submit" onclick="return confirm('Annuler cette commande ?')"
                                        class="text-xs text-red-400/50 hover:text-red-400 transition-colors">
                                    Annuler
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">{{ $orders->links('vendor.pagination.custom') }}</div>
    @endif
</div>
@endsection
