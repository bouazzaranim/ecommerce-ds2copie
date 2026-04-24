@extends('layouts.app')
@section('title', 'Administration — Malachite')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-10">
        <div>
            <p class="text-xs tracking-[0.3em] text-white/30 uppercase mb-2">Administration</p>
            <h1 class="font-serif text-4xl font-light text-white">Dashboard</h1>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn-primary px-5 py-2.5 rounded-xl text-white text-sm tracking-wider">
            + Nouveau Produit
        </a>
    </div>

    {{-- Navigation admin --}}
    <div class="flex gap-2 mb-10 border-b border-white/5 pb-5 overflow-x-auto">
        @foreach([
            [route('admin.dashboard'),  'Dashboard',     request()->routeIs('admin.dashboard')],
            [route('admin.products'),   'Produits',      request()->routeIs('admin.products*')],
            [route('admin.orders'),     'Commandes',     request()->routeIs('admin.orders*')],
            [route('admin.reviews'),    'Avis',          request()->routeIs('admin.reviews*')],
            [route('admin.users'),      'Utilisateurs',  request()->routeIs('admin.users*')],
        ] as [$url, $label, $active])
            <a href="{{ $url }}" class="text-sm px-4 py-2 rounded-lg whitespace-nowrap transition-all
                {{ $active ? 'text-white bg-purple-600/20 border border-purple-500/30' : 'text-white/40 hover:text-white hover:bg-white/5' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-10">
        @foreach([
            ['💎', 'Produits',         $stats['total_products'], null],
            ['📦', 'Commandes',        $stats['total_orders'],   null],
            ['👤', 'Utilisateurs',     $stats['total_users'],    null],
            ['💰', 'Revenus validés',  number_format($stats['total_revenue'], 2, ',', ' ').' €', null],
            ['⏳', 'En attente',       $stats['pending_orders'], 'text-yellow-400'],
            ['⚠️', 'Stock faible',     $stats['low_stock'],      'text-red-400'],
        ] as [$icon, $label, $value, $valueClass])
            <div class="border-gradient rounded-2xl p-4 text-center" style="background:rgba(22,33,62,0.6)">
                <span class="text-2xl block mb-2">{{ $icon }}</span>
                <p class="font-serif text-2xl font-light {{ $valueClass ?? 'text-white' }}">{{ $value }}</p>
                <p class="text-xs text-white/30 mt-1">{{ $label }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        {{-- Dernières commandes --}}
        <div class="border-gradient rounded-2xl overflow-hidden" style="background:rgba(22,33,62,0.6)">
            <div class="flex items-center justify-between p-5 border-b border-white/5">
                <h2 class="font-serif text-lg text-white">Dernières Commandes</h2>
                <a href="{{ route('admin.orders') }}" class="text-xs text-white/30 hover:text-white/60">Voir tout →</a>
            </div>
            <div class="divide-y divide-white/5">
                @foreach($recentOrders as $order)
                    <div class="flex items-center justify-between px-5 py-3">
                        <div>
                            <p class="text-xs text-white/70 font-mono">{{ $order->order_number }}</p>
                            <p class="text-xs text-white/30">{{ $order->user->name }} · {{ $order->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="text-right">
                            @php $c = $order->statusColor(); @endphp
                            <span class="text-xs text-{{ $c }}-400 border border-{{ $c }}-500/20 px-2 py-0.5 rounded-full bg-{{ $c }}-900/20">{{ $order->statusLabel() }}</span>
                            <p class="text-xs mt-1" style="color:#d4af37">{{ number_format($order->total_amount, 2, ',', ' ') }} €</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Derniers produits --}}
        <div class="border-gradient rounded-2xl overflow-hidden" style="background:rgba(22,33,62,0.6)">
            <div class="flex items-center justify-between p-5 border-b border-white/5">
                <h2 class="font-serif text-lg text-white">Derniers Produits</h2>
                <a href="{{ route('admin.products') }}" class="text-xs text-white/30 hover:text-white/60">Voir tout →</a>
            </div>
            <div class="divide-y divide-white/5">
                @foreach($recentProducts as $product)
                    <div class="flex items-center justify-between px-5 py-3">
                        <div>
                            <p class="text-sm text-white/70">{{ $product->name }}</p>
                            <p class="text-xs text-white/30">{{ $product->category->name }} · Stock: {{ $product->stock }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <p class="text-sm font-light" style="color:#d4af37">{{ number_format($product->price, 2, ',', ' ') }} €</p>
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-xs text-white/30 hover:text-white/60 transition-colors">Éditer</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
