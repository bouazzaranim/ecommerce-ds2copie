@extends('layouts.app')
@section('title', 'Commandes — Admin')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <h1 class="font-serif text-3xl font-light text-white mb-8">Gestion des Commandes</h1>

    {{-- Filtre statut --}}
    <div class="flex gap-2 mb-6 flex-wrap">
        @foreach(['' => 'Toutes', 'pending' => 'En attente', 'validated' => 'Validées', 'cancelled' => 'Annulées', 'shipped' => 'Expédiées', 'delivered' => 'Livrées'] as $value => $label)
            <a href="{{ route('admin.orders', $value ? ['status' => $value] : []) }}"
               class="text-sm px-4 py-2 rounded-xl border transition-all {{ request('status') === $value || ($value === '' && !request('status')) ? 'border-purple-500/40 bg-purple-600/20 text-purple-300' : 'border-white/10 text-white/40 hover:text-white hover:border-white/20' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="border-gradient rounded-2xl overflow-hidden" style="background:rgba(22,33,62,0.6)">
        <table class="w-full">
            <thead>
                <tr class="border-b border-white/5">
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase text-left">Référence</th>
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase text-left">Client</th>
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase text-left">Date</th>
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase text-left">Total</th>
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase text-left">Statut</th>
                    <th class="px-5 py-4 text-xs text-white/30 tracking-wider uppercase text-left">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach($orders as $order)
                    <tr class="hover:bg-white/2 transition-colors">
                        <td class="px-5 py-4 text-xs font-mono text-white/60">{{ $order->order_number }}</td>
                        <td class="px-5 py-4 text-sm text-white/70">{{ $order->user->name }}</td>
                        <td class="px-5 py-4 text-xs text-white/40">{{ $order->created_at->format('d/m/Y') }}</td>
                        <td class="px-5 py-4 text-sm font-light" style="color:#d4af37">{{ number_format($order->total_amount, 2, ',', ' ') }} €</td>
                        <td class="px-5 py-4">
                            <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()"
                                        class="bg-white/5 border border-white/10 rounded-lg px-2 py-1.5 text-xs text-white focus:outline-none">
                                    @foreach(['pending' => 'En attente', 'validated' => 'Validée', 'cancelled' => 'Annulée', 'shipped' => 'Expédiée', 'delivered' => 'Livrée'] as $val => $lbl)
                                        <option value="{{ $val }}" {{ $order->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="px-5 py-4">
                            <a href="{{ route('orders.show', $order) }}" class="text-xs text-white/30 hover:text-white/60 transition-colors">Voir →</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $orders->links('vendor.pagination.custom') }}</div>
</div>
@endsection
