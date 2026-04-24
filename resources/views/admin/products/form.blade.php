@extends('layouts.app')
@section('title', isset($product) ? 'Modifier '.$product->name : 'Nouveau Produit')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-12">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.products') }}" class="text-white/30 hover:text-white/60 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="font-serif text-3xl font-light text-white">{{ isset($product) ? 'Modifier le Produit' : 'Nouveau Produit' }}</h1>
    </div>

    <form method="POST"
          action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}"
          enctype="multipart/form-data"
          class="space-y-5">
        @csrf
        @if(isset($product)) @method('PUT') @endif

        <div class="border-gradient rounded-2xl p-6 space-y-5" style="background:rgba(22,33,62,0.6)">
            <h2 class="font-serif text-lg text-white">Informations générales</h2>

            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Nom *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-white/20 focus:outline-none focus:border-amethyst/50">
                    @error('name')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Catégorie *</label>
                    <select name="category_id" required
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amethyst/50">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Prix (€) *</label>
                        <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}" step="0.01" min="0" required
                               class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amethyst/50">
                    </div>
                    <div>
                        <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Stock *</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0" required
                               class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-amethyst/50">
                    </div>
                </div>
            </div>

            <div>
                <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Description *</label>
                <textarea name="description" rows="4" required
                          class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-white/20 focus:outline-none focus:border-amethyst/50 resize-none">{{ old('description', $product->description ?? '') }}</textarea>
            </div>

            <div>
                <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Bienfaits (une ligne par bienfait)</label>
                <textarea name="benefits" rows="5"
                          class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-white/20 focus:outline-none focus:border-amethyst/50 resize-none"
                          placeholder="Protection contre les énergies négatives&#10;Favorise la méditation...">{{ old('benefits', $product->benefits ?? '') }}</textarea>
            </div>
        </div>

        <div class="border-gradient rounded-2xl p-6 space-y-4" style="background:rgba(22,33,62,0.6)">
            <h2 class="font-serif text-lg text-white">Détails de la pierre</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Origine</label>
                    <input type="text" name="origin" value="{{ old('origin', $product->origin ?? '') }}"
                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-white/20 focus:outline-none focus:border-amethyst/50"
                           placeholder="Brésil, Congo...">
                </div>
                <div>
                    <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Chakra</label>
                    <input type="text" name="chakra" value="{{ old('chakra', $product->chakra ?? '') }}"
                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-white/20 focus:outline-none focus:border-amethyst/50"
                           placeholder="Chakra du Cœur...">
                </div>
                <div>
                    <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Poids</label>
                    <input type="text" name="weight" value="{{ old('weight', $product->weight ?? '') }}"
                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-white/20 focus:outline-none focus:border-amethyst/50"
                           placeholder="150g">
                </div>
                <div>
                    <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Dimensions</label>
                    <input type="text" name="dimensions" value="{{ old('dimensions', $product->dimensions ?? '') }}"
                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-white/20 focus:outline-none focus:border-amethyst/50"
                           placeholder="5x3 cm">
                </div>
            </div>
        </div>

        <div class="border-gradient rounded-2xl p-6 space-y-4" style="background:rgba(22,33,62,0.6)">
            <h2 class="font-serif text-lg text-white">Image & Options</h2>
            <div>
                <label class="text-xs text-white/40 tracking-wider uppercase block mb-2">Image principale</label>
                @if(isset($product) && $product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" class="w-24 h-24 object-cover rounded-xl mb-2 border border-white/10">
                @endif
                <input type="file" name="image" accept="image/*"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white/50 focus:outline-none file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-purple-600/30 file:text-purple-300">
            </div>
            <div class="flex gap-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" class="accent-purple-600"
                           {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
                    <span class="text-sm text-white/60">Produit vedette</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" class="accent-purple-600"
                           {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
                    <span class="text-sm text-white/60">Actif</span>
                </label>
            </div>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="btn-primary flex-1 py-3.5 rounded-xl text-white text-sm tracking-wider">
                {{ isset($product) ? 'Sauvegarder les modifications' : 'Créer le produit' }}
            </button>
            <a href="{{ route('admin.products') }}" class="btn-outline px-6 py-3.5 rounded-xl text-white/50 text-sm tracking-wider">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection
