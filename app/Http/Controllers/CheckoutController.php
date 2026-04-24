<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    

    /**
     * Affiche le formulaire de commande.
     */
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $items = [];
        $total = 0;

        foreach ($cart as $id => $quantity) {
            $product = Product::find($id);
            if ($product) {
                $subtotal = $product->price * $quantity;
                $items[]  = compact('product', 'quantity', 'subtotal');
                $total   += $subtotal;
            }
        }

        return view('checkout.index', compact('items', 'total'));
    }

    /**
     * Valider et créer la commande.
     */
    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|max:255',
            'shipping_city'    => 'required|string|max:100',
            'shipping_zip'     => 'required|string|max:20',
            'shipping_country' => 'required|string|max:100',
            'notes'            => 'nullable|string|max:500',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        DB::transaction(function () use ($request, $cart) {
            $total = 0;
            $lines = [];

            foreach ($cart as $id => $quantity) {
                $product = Product::lockForUpdate()->findOrFail($id);

                if ($product->stock < $quantity) {
                    throw new \Exception("Stock insuffisant pour «{$product->name}».");
                }

                $subtotal = $product->price * $quantity;
                $total   += $subtotal;
                $lines[]  = [
                    'product'    => $product,
                    'quantity'   => $quantity,
                    'unit_price' => $product->price,
                    'subtotal'   => $subtotal,
                ];
            }

            $order = Order::create([
                'user_id'          => auth()->id(),
                'status'           => 'pending',
                'total_amount'     => $total,
                'shipping_address' => $request->shipping_address,
                'shipping_city'    => $request->shipping_city,
                'shipping_zip'     => $request->shipping_zip,
                'shipping_country' => $request->shipping_country,
                'notes'            => $request->notes,
            ]);

            foreach ($lines as $line) {
                OrderItem::create([
                    'order_id'    => $order->id,
                    'product_id'  => $line['product']->id,
                    'quantity'    => $line['quantity'],
                    'unit_price'  => $line['unit_price'],
                    'total_price' => $line['subtotal'],
                ]);

                // Décrémenter le stock
                $line['product']->decrement('stock', $line['quantity']);
            }

            session()->forget('cart');

            session()->put('last_order_id', $order->id);
        });

        return redirect()->route('orders.confirmation');
    }

    /**
     * Page de confirmation.
     */
    public function confirmation()
    {
        $orderId = session()->pull('last_order_id');

        if (!$orderId) {
            return redirect()->route('shop.index');
        }

        $order = Order::with('items.product')->findOrFail($orderId);

        return view('checkout.confirmation', compact('order'));
    }
}
