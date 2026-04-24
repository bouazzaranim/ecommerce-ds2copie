<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Affiche le panier.
     */
    public function index()
    {
        $cart  = session()->get('cart', []);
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

        return view('cart.index', compact('items', 'total'));
    }

    /**
     * Ajouter un produit au panier.
     */
    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        if (!$product->isInStock()) {
            return back()->with('error', 'Ce produit est en rupture de stock.');
        }

        $cart               = session()->get('cart', []);
        $cart[$product->id] = ($cart[$product->id] ?? 0) + $request->quantity;

        // Ne pas dépasser le stock
        $cart[$product->id] = min($cart[$product->id], $product->stock);

        session()->put('cart', $cart);

        return back()->with('success', "«{$product->name}» ajouté au panier.");
    }

    /**
     * Mettre à jour la quantité d'un article.
     */
    public function update(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $product            = Product::findOrFail($productId);
            $cart[$productId]   = min($request->quantity, $product->stock);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Panier mis à jour.');
    }

    /**
     * Supprimer un article du panier.
     */
    public function remove($productId)
    {
        $cart = session()->get('cart', []);
        unset($cart[$productId]);
        session()->put('cart', $cart);

        return back()->with('success', 'Article retiré du panier.');
    }

    /**
     * Vider le panier.
     */
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('shop.index')->with('success', 'Panier vidé.');
    }

    /**
     * Nombre d'articles dans le panier (helper pour la vue).
     */
    public static function count(): int
    {
        return array_sum(session()->get('cart', []));
    }
}
