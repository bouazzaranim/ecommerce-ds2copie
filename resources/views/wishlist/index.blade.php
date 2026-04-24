@extends('layouts.app')
@section('title', 'Liste de Souhaits — Malachite')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-16">
    <div class="mb-10">
        <p class="text-xs tracking-[0.3em] text-white/30 uppercase mb-3">Mes favoris</p>
        <h1 class="font-serif text-4xl font-light text-white">Liste de Souhaits</h1>
    </div>

    @if($products->isEmpty())
        <div class="text-center py-20 border-gradient rounded-2xl" style="background:rgba(22,33,62,0.4)">
            <div class="text-5xl mb-4">🤍</div>
            <p class="font-serif text-xl text-white/50 mb-4">Votre liste est vide</p>
            <a href="{{ route('shop.index') }}" class="btn-primary inline-block px-6 py-3 rounded-full text-white text-sm">
                Découvrir nos pierres
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
            @foreach($products as $product)
                <div class="gem-card group border-gradient rounded-2xl overflow-hidden flex flex-col" style="background:rgba(22,33,62,0.6)">
                    <a href="{{ route('shop.show', $product) }}" class="block aspect-square overflow-hidden"
                       style="background:linear-gradient(135deg,rgba(124,58,237,0.08),rgba(16,185,129,0.04))">
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-5xl group-hover:scale-110 transition-transform duration-500">
                                {{ $product->category->icon ?? '💎' }}
                            </div>
                        @endif
                    </a>
                    <div class="p-4 flex flex-col flex-1">
                        <p class="text-xs text-white/30 mb-1">{{ $product->category->name }}</p>
                        <a href="{{ route('shop.show', $product) }}">
                            <h3 class="font-serif text-base text-white hover:text-purple-300 transition-colors mb-3">{{ $product->name }}</h3>
                        </a>
                        <div class="flex items-center justify-between mt-auto gap-2">
                            <span class="font-serif text-lg font-light" style="color:#d4af37">{{ number_format($product->price, 2, ',', ' ') }} €</span>
                            <div class="flex gap-2">
                                @if($product->isInStock())
                                    <form method="POST" action="{{ route('cart.add', $product) }}">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn-primary text-xs text-white px-3 py-1.5 rounded-full">+ Panier</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('wishlist.toggle', $product) }}">
                                    @csrf
                                    <button type="submit" class="text-xs text-red-400/60 hover:text-red-400 transition-colors px-2 py-1.5 rounded-full border border-red-500/20 hover:border-red-500/40">
                                        ✕
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
