@extends('layouts.app')
@section('title', 'Boutique — Malachite')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-16">

    {{-- ── En-tête ── --}}
    <div class="mb-12">
        <p class="text-xs tracking-[0.3em] text-white/30 uppercase mb-3">Notre sélection</p>
        <h1 class="font-serif text-5xl font-light text-white">Boutique</h1>
    </div>

    <div class="flex flex-col lg:flex-row gap-10">

        {{-- ── Sidebar filtres ── --}}
        <aside class="w-full lg:w-64 shrink-0">
            <form method="GET" action="{{ route('shop.index') }}" id="filterForm">

                {{-- Recherche --}}
                <div class="mb-6">
                    <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Recherche</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Malachite, Améthyste..."
                               class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/25 focus:outline-none focus:border-amethyst/50 pr-10">
                        <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-white/30 hover:text-white/60">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Catégories --}}
                <div class="mb-6">
                    <label class="text-xs text-white/40 tracking-wider uppercase block mb-3">Catégorie</label>
                    <div class="space-y-1">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }}
                                   class="accent-purple-600" onchange="this.form.submit()">
                            <span class="text-sm text-white/60 group-hover:text-white transition-colors">Toutes</span>
                        </label>
                        @foreach($categories as $cat)
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="category" value="{{ $cat->slug }}"
                                       {{ request('category') === $cat->slug ? 'checked' : '' }}
                                       class="accent-purple-600" onchange="this.form.submit()">
                                <span class="text-sm text-white/60 group-hover:text-white transition-colors flex items-center gap-1">
                                    {{ $cat->icon }} {{ $cat->name }}
                                    <span class="text-white/25 text-xs">({{ $cat->products_count }})</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Prix --}}
                <div class="mb-6">
                    <label class="text-xs text-white/40 tracking-wider uppercase block mb-3">Prix (€)</label>
                    <div class="flex gap-2">
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min"
                               class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2 text-sm text-white placeholder-white/25 focus:outline-none focus:border-amethyst/50">
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max"
                               class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2 text-sm text-white placeholder-white/25 focus:outline-none focus:border-amethyst/50">
                    </div>
                </div>

                {{-- Tri --}}
                <div class="mb-6">
                    <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Trier par</label>
                    <select name="sort" onchange="this.form.submit()"
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-amethyst/50 appearance-none">
                        <option value="latest"     {{ request('sort','latest') === 'latest'     ? 'selected' : '' }}>Plus récent</option>
                        <option value="price_asc"  {{ request('sort') === 'price_asc'           ? 'selected' : '' }}>Prix croissant</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc'          ? 'selected' : '' }}>Prix décroissant</option>
                        <option value="name"       {{ request('sort') === 'name'                ? 'selected' : '' }}>Nom A-Z</option>
                        <option value="rating"     {{ request('sort') === 'rating'              ? 'selected' : '' }}>Mieux notés</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary w-full py-2.5 rounded-xl text-white text-sm tracking-wider">Appliquer</button>
                @if(request()->hasAny(['search','category','min_price','max_price','sort']))
                    <a href="{{ route('shop.index') }}" class="block text-center mt-2 text-xs text-white/30 hover:text-white/60 transition-colors">Réinitialiser les filtres</a>
                @endif
            </form>
        </aside>

        {{-- ── Grille produits ── --}}
        <div class="flex-1">
            {{-- Résultats --}}
            <div class="flex items-center justify-between mb-6">
                <p class="text-sm text-white/40">{{ $products->total() }} pierre{{ $products->total() > 1 ? 's' : '' }} trouvée{{ $products->total() > 1 ? 's' : '' }}</p>
                @if(request('search'))
                    <p class="text-sm text-white/40">Résultats pour <span class="text-white/70">"{{ request('search') }}"</span></p>
                @endif
            </div>

            @if($products->isEmpty())
                <div class="text-center py-24">
                    <div class="text-5xl mb-4">🔮</div>
                    <p class="font-serif text-xl text-white/50">Aucune pierre trouvée</p>
                    <p class="text-sm text-white/25 mt-2">Essayez d'autres critères de recherche</p>
                    <a href="{{ route('shop.index') }}" class="btn-outline inline-block mt-6 px-6 py-2.5 rounded-full text-white/60 text-sm">Voir tout</a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach($products as $product)
                        <div class="gem-card group border-gradient rounded-2xl overflow-hidden flex flex-col" style="background:rgba(22,33,62,0.6)">
                            {{-- Image --}}
                            <a href="{{ route('shop.show', $product) }}" class="block relative overflow-hidden" style="aspect-ratio:4/3">
                                @if($product->image)
                                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}"
                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-5xl transition-transform duration-500 group-hover:scale-110"
                                         style="background:linear-gradient(135deg,rgba(124,58,237,0.08),rgba(16,185,129,0.04))">
                                        {{ $product->category->icon ?? '💎' }}
                                    </div>
                                @endif
                                @if(!$product->isInStock())
                                    <div class="absolute inset-0 flex items-center justify-center bg-black/60">
                                        <span class="text-xs text-white/60 tracking-widest uppercase bg-black/40 px-3 py-1 rounded-full">Épuisé</span>
                                    </div>
                                @endif
                                @if($product->is_featured)
                                    <div class="absolute top-3 left-3 text-xs text-white px-2 py-1 rounded-full tracking-wider" style="background:linear-gradient(135deg,#7c3aed,#5b21b6)">Vedette</div>
                                @endif
                                {{-- Wishlist --}}
                                @auth
                                    <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="absolute top-3 right-3">
                                        @csrf
                                        <button type="submit" class="w-8 h-8 rounded-full flex items-center justify-center backdrop-blur-sm border border-white/10 hover:border-white/30 transition-all" style="background:rgba(10,10,15,0.6)">
                                            <svg class="w-4 h-4 {{ auth()->user()->wishlist->contains($product) ? 'text-red-400' : 'text-white/40' }}" fill="{{ auth()->user()->wishlist->contains($product) ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                        </button>
                                    </form>
                                @endauth
                            </a>

                            {{-- Info --}}
                            <div class="p-4 flex flex-col flex-1">
                                <p class="text-xs text-white/30 tracking-wider uppercase mb-1">{{ $product->category->name }}</p>
                                <a href="{{ route('shop.show', $product) }}">
                                    <h3 class="font-serif text-base text-white group-hover:text-purple-300 transition-colors mb-2">{{ $product->name }}</h3>
                                </a>
                                @if($product->chakra)
                                    <p class="text-xs text-white/30 mb-2">{{ $product->chakra }}</p>
                                @endif

                                {{-- Rating --}}
                                @php $rating = $product->averageRating(); @endphp
                                @if($rating > 0)
                                    <div class="flex items-center gap-1 mb-3">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-3 h-3 {{ $i <= $rating ? 'text-yellow-400' : 'text-white/10' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                        <span class="text-xs text-white/30 ml-1">{{ $rating }}/5</span>
                                    </div>
                                @endif

                                <div class="flex items-center justify-between mt-auto">
                                    <span class="font-serif text-lg font-light" style="color:#d4af37">{{ number_format($product->price, 2, ',', ' ') }} €</span>
                                    @if($product->isInStock())
                                        <form method="POST" action="{{ route('cart.add', $product) }}">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn-primary text-xs text-white px-4 py-2 rounded-full tracking-wider">+ Panier</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-white/25 tracking-wider">Épuisé</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($products->hasPages())
                    <div class="mt-10 flex justify-center">
                        {{ $products->links('vendor.pagination.custom') }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
