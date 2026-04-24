@extends('layouts.app')
@section('title', 'Avis — Admin')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-12">
    <h1 class="font-serif text-3xl font-light text-white mb-8">Modération des Avis</h1>

    <div class="space-y-4">
        @foreach($reviews as $review)
            <div class="border-gradient rounded-2xl p-5 flex items-start gap-5" style="background:rgba(22,33,62,0.6)">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <p class="text-sm text-white font-medium">{{ $review->user->name }}</p>
                        <p class="text-xs text-white/30">→ {{ $review->product->name }}</p>
                        <div class="flex">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= $review->rating ? 'text-yellow-400' : 'text-white/10' }} text-xs">★</span>
                            @endfor
                        </div>
                        <span class="text-xs px-2 py-0.5 rounded-full {{ $review->is_approved ? 'bg-green-900/30 text-green-400 border border-green-500/20' : 'bg-yellow-900/30 text-yellow-400 border border-yellow-500/20' }}">
                            {{ $review->is_approved ? 'Approuvé' : 'En attente' }}
                        </span>
                    </div>
                    @if($review->title)<p class="text-sm text-white/70 font-serif mb-1">{{ $review->title }}</p>@endif
                    @if($review->comment)<p class="text-sm text-white/40">{{ $review->comment }}</p>@endif
                    <p class="text-xs text-white/20 mt-2">{{ $review->created_at->format('d/m/Y à H:i') }}</p>
                </div>
                <div class="flex gap-3 shrink-0">
                    <form method="POST" action="{{ route('admin.reviews.approve', $review) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="text-xs {{ $review->is_approved ? 'text-yellow-400/60 hover:text-yellow-400' : 'text-green-400/60 hover:text-green-400' }} transition-colors px-3 py-1 rounded-lg border border-white/10 hover:border-white/20">
                            {{ $review->is_approved ? 'Désapprouver' : 'Approuver' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Supprimer cet avis ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-red-400/50 hover:text-red-400 transition-colors px-3 py-1 rounded-lg border border-red-500/10 hover:border-red-500/30">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $reviews->links('vendor.pagination.custom') }}</div>
</div>
@endsection
