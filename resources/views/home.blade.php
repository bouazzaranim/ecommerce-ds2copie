@extends('layouts.app')
@section('title', 'Malachite — Pierres Précieuses de Luxe')

@section('content')

{{-- ── HERO ── --}}
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    {{-- Animated background --}}
    <div class="absolute inset-0">
        <div class="absolute inset-0" style="background:radial-gradient(ellipse at 30% 50%, rgba(124,58,237,0.2) 0%, transparent 60%), radial-gradient(ellipse at 70% 30%, rgba(16,185,129,0.12) 0%, transparent 50%)"></div>
        {{-- Floating orbs --}}
        <div class="absolute w-96 h-96 rounded-full blur-3xl opacity-20 animate-pulse" style="background:#7c3aed;top:10%;left:5%;animation-duration:4s;"></div>
        <div class="absolute w-64 h-64 rounded-full blur-3xl opacity-15 animate-pulse" style="background:#10b981;bottom:20%;right:10%;animation-duration:6s;animation-delay:2s;"></div>
    </div>

    <div class="relative z-10 text-center max-w-4xl mx-auto px-6">
        <p class="text-xs tracking-[0.4em] text-white/40 uppercase mb-6 font-sans">Collection Exclusive 2025</p>
        <h1 class="font-serif font-light mb-6 leading-none" style="font-size:clamp(3rem,8vw,6rem);color:#f0eeff">
            L'Élégance<br>
            <span class="italic" style="background:linear-gradient(135deg,#a78bfa,#6ee7b7);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">des Pierres</span>
        </h1>
        <p class="text-lg text-white/50 font-light mb-10 max-w-xl mx-auto leading-relaxed">
            Pierres précieuses et cristaux rares, sélectionnés aux quatre coins du monde pour leur beauté et leurs vertus énergétiques.
        </p>
        <div class="flex items-center justify-center gap-4 flex-wrap">
            <a href="{{ route('shop.index') }}" class="btn-primary px-8 py-3.5 rounded-full text-white text-sm tracking-wider font-medium">
                Découvrir la Collection
            </a>
            <a href="{{ route('shop.index') }}?category=rares" class="btn-outline px-8 py-3.5 rounded-full text-white/70 text-sm tracking-wider">
                Pièces Rares
            </a>
        </div>
        {{-- Stats --}}
        <div class="flex items-center justify-center gap-12 mt-16">
            <div class="text-center">
                <p class="font-serif text-3xl font-light text-white">200+</p>
                <p class="text-xs text-white/35 tracking-widest uppercase mt-1">Pierres</p>
            </div>
            <div class="w-px h-10 bg-white/10"></div>
            <div class="text-center">
                <p class="font-serif text-3xl font-light text-white">30+</p>
                <p class="text-xs text-white/35 tracking-widest uppercase mt-1">Origines</p>
            </div>
            <div class="w-px h-10 bg-white/10"></div>
            <div class="text-center">
                <p class="font-serif text-3xl font-light text-white">5★</p>
                <p class="text-xs text-white/35 tracking-widest uppercase mt-1">Qualité</p>
            </div>
        </div>
    </div>
    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 animate-bounce">
        <span class="text-xs text-white/25 tracking-widest">EXPLORER</span>
        <div class="w-px h-10 bg-gradient-to-b from-white/20 to-transparent"></div>
    </div>
</section>

{{-- ── CATÉGORIES ── --}}
<section class="max-w-7xl mx-auto px-6 py-20">
    <div class="text-center mb-12">
        <p class="text-xs tracking-[0.3em] text-white/30 uppercase mb-3">Explorer par</p>
        <h2 class="font-serif text-4xl font-light text-white">Univers</h2>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
        @foreach($categories as $cat)
            <a href="{{ route('shop.index', ['category' => $cat->slug]) }}"
               class="group border-gradient rounded-2xl p-4 text-center hover:border-amethyst/60 transition-all duration-300 hover:-translate-y-1"
               style="background:rgba(22,33,62,0.5)">
                <span class="text-2xl mb-3 block">{{ $cat->icon }}</span>
                <p class="text-xs text-white/60 group-hover:text-white transition-colors font-medium leading-tight">{{ $cat->name }}</p>
                <p class="text-xs text-white/25 mt-1">{{ $cat->products_count }} pierres</p>
            </a>
        @endforeach
    </div>
</section>

{{-- ── PRODUITS VEDETTES ── --}}
<section class="max-w-7xl mx-auto px-6 py-10">
    <div class="flex items-end justify-between mb-12">
        <div>
            <p class="text-xs tracking-[0.3em] text-white/30 uppercase mb-3">Sélection</p>
            <h2 class="font-serif text-4xl font-light text-white">Pierres Vedettes</h2>
        </div>
        <a href="{{ route('shop.index') }}" class="text-sm text-white/40 hover:text-white transition-colors tracking-wider hidden sm:block">Voir tout →</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($featured as $product)
            <a href="{{ route('shop.show', $product) }}" class="gem-card group block rounded-2xl overflow-hidden border-gradient" style="background:rgba(22,33,62,0.6)">
                {{-- Image --}}
                <div class="aspect-square overflow-hidden" style="background:linear-gradient(135deg,rgba(124,58,237,0.1),rgba(16,185,129,0.05))">
                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-6xl group-hover:scale-110 transition-transform duration-500">
                            {{ $product->category->icon ?? '💎' }}
                        </div>
                    @endif
                </div>
                {{-- Info --}}
                <div class="p-5">
                    <p class="text-xs text-white/30 tracking-wider uppercase mb-1">{{ $product->category->name }}</p>
                    <h3 class="font-serif text-lg font-light text-white group-hover:text-amethyst-light transition-colors">{{ $product->name }}</h3>
                    <p class="text-xs text-white/40 mt-1 line-clamp-2">{{ $product->description }}</p>
                    <div class="flex items-center justify-between mt-4">
                        <span class="font-light text-xl" style="color:#d4af37">{{ number_format($product->price, 2, ',', ' ') }} €</span>
                        @if($product->averageRating() > 0)
                            <div class="flex items-center gap-1">
                                <span class="text-yellow-400 text-xs">★</span>
                                <span class="text-xs text-white/50">{{ $product->averageRating() }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- ── VALEURS ── --}}
<section class="max-w-7xl mx-auto px-6 py-20">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach([
            ['🌍', 'Origine Certifiée', "Chaque pierre est accompagnée d'un certificat d'origine et d'authenticité."],
            ['✨', 'Sélection Rigoureuse', 'Nos gemmologues sélectionnent uniquement les spécimens de qualité supérieure.'],
            ['🚚', 'Livraison Sécurisée', 'Emballage luxe et expédition assurée pour chaque commande.'],
        ] as [$icon, $title, $text])
            <div class="border-gradient rounded-2xl p-6 text-center" style="background:rgba(22,33,62,0.4)">
                <span class="text-3xl mb-4 block">{{ $icon }}</span>
                <h3 class="font-serif text-lg text-white mb-2">{{ $title }}</h3>
                <p class="text-sm text-white/40 leading-relaxed">{{ $text }}</p>
            </div>
        @endforeach
    </div>
</section>

@endsection
