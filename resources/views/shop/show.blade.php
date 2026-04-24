@extends('layouts.app')
@section('title', $product->name . ' — Malachite')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-16">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-white/30 mb-10">
        <a href="{{ route('home') }}" class="hover:text-white/60 transition-colors">Accueil</a>
        <span>/</span>
        <a href="{{ route('shop.index') }}" class="hover:text-white/60 transition-colors">Boutique</a>
        <span>/</span>
        <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-white/60 transition-colors">{{ $product->category->name }}</a>
        <span>/</span>
        <span class="text-white/60">{{ $product->name }}</span>
    </nav>

    {{-- ── Produit principal ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 mb-20">

        {{-- Image --}}
        <div>
            <div class="aspect-square rounded-2xl overflow-hidden border-gradient glow-purple"
                 style="background:linear-gradient(135deg,rgba(124,58,237,0.08),rgba(16,185,129,0.04))">
                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-9xl">
                        {{ $product->category->icon ?? '💎' }}
                    </div>
                @endif
            </div>
        </div>

        {{-- Détails --}}
        <div class="flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <span class="text-xs tracking-widest text-white/40 uppercase">{{ $product->category->name }}</span>
                    @if($product->is_featured)
                        <span class="text-xs text-white px-2 py-0.5 rounded-full" style="background:linear-gradient(135deg,#7c3aed,#5b21b6)">Vedette</span>
                    @endif
                    @if(!$product->isInStock())
                        <span class="text-xs text-red-400/80 border border-red-500/20 px-2 py-0.5 rounded-full">Épuisé</span>
                    @endif
                </div>

                <h1 class="font-serif text-4xl md:text-5xl font-light text-white mb-4 text-glow">{{ $product->name }}</h1>

                {{-- Rating --}}
                @php $rating = $product->averageRating(); $reviewCount = $product->reviews->where('is_approved', true)->count(); @endphp
                @if($rating > 0)
                    <div class="flex items-center gap-2 mb-5">
                        <div class="flex">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= $rating ? 'text-yellow-400' : 'text-white/10' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <span class="text-sm text-white/40">{{ $rating }}/5 ({{ $reviewCount }} avis)</span>
                    </div>
                @endif

                <p class="text-white/60 leading-relaxed mb-6 text-base">{{ $product->description }}</p>

                {{-- Méta-info --}}
                <div class="grid grid-cols-2 gap-3 mb-6">
                    @if($product->origin)
                        <div class="border-gradient rounded-xl p-3" style="background:rgba(22,33,62,0.5)">
                            <p class="text-xs text-white/30 uppercase tracking-wider mb-1">Origine</p>
                            <p class="text-sm text-white/70">{{ $product->origin }}</p>
                        </div>
                    @endif
                    @if($product->chakra)
                        <div class="border-gradient rounded-xl p-3" style="background:rgba(22,33,62,0.5)">
                            <p class="text-xs text-white/30 uppercase tracking-wider mb-1">Chakra</p>
                            <p class="text-sm text-white/70">{{ $product->chakra }}</p>
                        </div>
                    @endif
                    @if($product->weight)
                        <div class="border-gradient rounded-xl p-3" style="background:rgba(22,33,62,0.5)">
                            <p class="text-xs text-white/30 uppercase tracking-wider mb-1">Poids</p>
                            <p class="text-sm text-white/70">{{ $product->weight }}</p>
                        </div>
                    @endif
                    @if($product->dimensions)
                        <div class="border-gradient rounded-xl p-3" style="background:rgba(22,33,62,0.5)">
                            <p class="text-xs text-white/30 uppercase tracking-wider mb-1">Dimensions</p>
                            <p class="text-sm text-white/70">{{ $product->dimensions }}</p>
                        </div>
                    @endif
                </div>

                {{-- Bienfaits --}}
                @if($product->benefits)
                    <div class="border-gradient rounded-2xl p-5 mb-6" style="background:rgba(22,33,62,0.5)">
                        <p class="text-xs tracking-widest text-white/40 uppercase mb-3">✨ Bienfaits & Vertus</p>
                        <ul class="space-y-1.5">
                            @foreach(explode("\n", $product->benefits) as $benefit)
                                @if(trim($benefit))
                                    <li class="flex items-start gap-2 text-sm text-white/60">
                                        <span class="text-purple-400 mt-0.5">◆</span>
                                        {{ trim($benefit) }}
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Prix & Actions --}}
            <div>
                <div class="flex items-baseline gap-3 mb-5">
                    <span class="font-serif text-4xl font-light" style="color:#d4af37">{{ number_format($product->price, 2, ',', ' ') }} €</span>
                    @if($product->isInStock())
                        <span class="text-xs text-green-400/70">En stock ({{ $product->stock }})</span>
                    @else
                        <span class="text-xs text-red-400/70">Épuisé</span>
                    @endif
                </div>

                @if($product->isInStock())
                    <form method="POST" action="{{ route('cart.add', $product) }}" class="flex items-center gap-3 mb-3">
                        @csrf
                        <div class="flex items-center border border-white/10 rounded-xl overflow-hidden">
                            <button type="button" onclick="this.nextElementSibling.value=Math.max(1,+this.nextElementSibling.value-1)" class="px-4 py-3 text-white/40 hover:text-white hover:bg-white/5 transition-colors">−</button>
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                   class="w-14 bg-transparent text-center text-white text-sm focus:outline-none">
                            <button type="button" onclick="this.previousElementSibling.value=Math.min({{ $product->stock }},+this.previousElementSibling.value+1)" class="px-4 py-3 text-white/40 hover:text-white hover:bg-white/5 transition-colors">+</button>
                        </div>
                        <button type="submit" class="btn-primary flex-1 py-3.5 rounded-xl text-white text-sm tracking-wider font-medium">
                            Ajouter au Panier
                        </button>
                    </form>
                @endif

                <div class="flex gap-3">
                    @auth
                        <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="flex-1">
                            @csrf
                            <button type="submit" class="btn-outline w-full py-3 rounded-xl text-sm text-white/60 hover:text-white transition-colors flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 {{ auth()->user()->wishlist->contains($product) ? 'text-red-400' : '' }}" fill="{{ auth()->user()->wishlist->contains($product) ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                {{ auth()->user()->wishlist->contains($product) ? 'Retirer des Souhaits' : 'Liste de Souhaits' }}
                            </button>
                        </form>
                    @endauth
                    <a href="{{ route('cart.index') }}" class="btn-outline py-3 px-4 rounded-xl text-white/40 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Avis ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 mb-20">

        {{-- Liste avis --}}
        <div class="lg:col-span-2">
            <h2 class="font-serif text-3xl font-light text-white mb-8">Avis Clients</h2>

            @php $approvedReviews = $product->reviews->where('is_approved', true); @endphp

            @if($approvedReviews->isEmpty())
                <div class="border-gradient rounded-2xl p-8 text-center" style="background:rgba(22,33,62,0.4)">
                    <p class="text-white/40 font-serif text-lg">Soyez le premier à laisser un avis</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($approvedReviews as $review)
                        <div class="border-gradient rounded-2xl p-5" style="background:rgba(22,33,62,0.5)">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold text-white" style="background:linear-gradient(135deg,#7c3aed,#5b21b6)">
                                        {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm text-white font-medium">{{ $review->user->name }}</p>
                                        <p class="text-xs text-white/30">{{ $review->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div class="flex">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-white/10' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                            </div>
                            @if($review->title)
                                <p class="font-serif text-base text-white mb-1">{{ $review->title }}</p>
                            @endif
                            @if($review->comment)
                                <p class="text-sm text-white/55 leading-relaxed">{{ $review->comment }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Formulaire avis --}}
        <div>
            <h3 class="font-serif text-2xl font-light text-white mb-6">Votre Avis</h3>

            @auth
                @if($userReview)
                    <div class="border-gradient rounded-2xl p-5 mb-4" style="background:rgba(22,33,62,0.5)">
                        <p class="text-sm text-white/50 mb-1">Vous avez déjà noté ce produit.</p>
                        <div class="flex">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= $userReview->rating ? 'text-yellow-400' : 'text-white/10' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('shop.review', $product) }}" class="border-gradient rounded-2xl p-5 space-y-4" style="background:rgba(22,33,62,0.5)">
                    @csrf

                    {{-- Note --}}
                    <div>
                        <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Note *</label>
                        <div class="flex gap-1" id="starRating">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" data-value="{{ $i }}" onclick="setRating({{ $i }})"
                                        class="star-btn text-2xl text-white/20 hover:text-yellow-400 transition-colors cursor-pointer">★</button>
                            @endfor
                        </div>
                        <input type="hidden" name="rating" id="ratingInput" value="{{ $userReview?->rating ?? 0 }}" required>
                    </div>

                    <div>
                        <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Titre</label>
                        <input type="text" name="title" value="{{ $userReview?->title }}"
                               class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/20 focus:outline-none focus:border-amethyst/50"
                               placeholder="Résumé de votre avis">
                    </div>

                    <div>
                        <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Commentaire</label>
                        <textarea name="comment" rows="4"
                                  class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/20 focus:outline-none focus:border-amethyst/50 resize-none"
                                  placeholder="Partagez votre expérience avec cette pierre...">{{ $userReview?->comment }}</textarea>
                    </div>

                    <button type="submit" class="btn-primary w-full py-3 rounded-xl text-white text-sm tracking-wider">
                        {{ $userReview ? 'Modifier mon Avis' : 'Publier mon Avis' }}
                    </button>
                </form>
            @else
                <div class="border-gradient rounded-2xl p-6 text-center" style="background:rgba(22,33,62,0.4)">
                    <p class="text-sm text-white/40 mb-4">Connectez-vous pour laisser un avis</p>
                    <a href="{{ route('login') }}" class="btn-primary inline-block px-6 py-2.5 rounded-full text-white text-sm">Connexion</a>
                </div>
            @endauth
        </div>
    </div>

    {{-- ── Produits similaires ── --}}
    @if($relatedProducts->isNotEmpty())
        <div>
            <h2 class="font-serif text-3xl font-light text-white mb-8">Pierres Similaires</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                @foreach($relatedProducts as $related)
                    <a href="{{ route('shop.show', $related) }}" class="gem-card group border-gradient rounded-2xl overflow-hidden" style="background:rgba(22,33,62,0.6)">
                        <div class="aspect-square" style="background:linear-gradient(135deg,rgba(124,58,237,0.08),rgba(16,185,129,0.04))">
                            @if($related->image)
                                <img src="{{ asset('storage/'.$related->image) }}" alt="{{ $related->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-4xl">{{ $related->category->icon ?? '💎' }}</div>
                            @endif
                        </div>
                        <div class="p-3">
                            <p class="text-xs text-white/60 font-serif group-hover:text-purple-300 transition-colors">{{ $related->name }}</p>
                            <p class="text-sm font-light mt-1" style="color:#d4af37">{{ number_format($related->price, 2, ',', ' ') }} €</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
function setRating(value) {
    document.getElementById('ratingInput').value = value;
    document.querySelectorAll('.star-btn').forEach(btn => {
        btn.style.color = parseInt(btn.dataset.value) <= value ? '#facc15' : 'rgba(255,255,255,0.2)';
    });
}
// Init
const initRating = parseInt(document.getElementById('ratingInput').value);
if (initRating > 0) setRating(initRating);
</script>
@endsection
