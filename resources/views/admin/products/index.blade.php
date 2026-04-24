@extends('layouts.app')
@section('title', 'Gérer les Produits — Admin')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="flex items-center justify-between mb-8">
        <h1 class="font-serif text-3xl font-light text-white">Gestion des Produits</h1>
        <a href="{{ route('admin.products.create') }}" class="btn-primary px-5 py-2.5 rounded-xl text-white text-sm tracking-wider">+ Nouveau</a>
    </div>

    {{-- Filtres --}}
    <form method="GET" class="flex gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher..."
               class="bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/25 focus:outline-none focus:border-amethyst/50 flex-1">
        <select name="category" class="bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none">
            <option value="">Toutes catégories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary px-5 py-2.5 rounded-xl text-white text-sm">Filtrer</button>
    </form>

    {{-- Table --}}
    <div class="border-gradient rounded-2xl overflow-hidden" style="background:rgba(22,33,62,0.6)">
        <table class="w-full">
            <thead>
                <tr class="border-b border-white/5 text-left">
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase">Produit</th>
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase">Catégorie</th>
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase">Prix</th>
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase">Stock</th>
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase">Statut</th>
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach($products as $product)
                    <tr class="hover:bg-white/2 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg overflow-hidden shrink-0" style="background:rgba(124,58,237,0.1)">
                                    @if($product->image)
                                        <img src="{{ asset('storage/'.$product->image) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">💎</div>
                                    @endif
                                </div>
                                <p class="text-sm text-white/80 max-w-[180px] truncate">{{ $product->name }}</p>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-sm text-white/40">{{ $product->category->name }}</td>
                        <td class="px-5 py-4 text-sm font-light" style="color:#d4af37">{{ number_format($product->price, 2, ',', ' ') }} €</td>
                        <td class="px-5 py-4">
                            <span class="text-sm {{ $product->stock < 5 ? 'text-red-400' : 'text-white/50' }}">{{ $product->stock }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="text-xs px-2 py-1 rounded-full {{ $product->is_active ? 'bg-green-900/30 text-green-400 border border-green-500/20' : 'bg-red-900/30 text-red-400 border border-red-500/20' }}">
                                {{ $product->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('shop.show', $product) }}" target="_blank" class="text-xs text-white/30 hover:text-white/60 transition-colors">Voir</a>
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-xs text-purple-400/70 hover:text-purple-400 transition-colors">Éditer</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Supprimer ce produit ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-red-400/40 hover:text-red-400 transition-colors">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $products->links('vendor.pagination.custom') }}</div>
</div>
@endsection
