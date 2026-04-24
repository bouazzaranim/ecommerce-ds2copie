<?php

namespace App\Http\Controllers;

use App\Models\Product;

class WishlistController extends Controller
{
    

    public function index()
    {
        $products = auth()->user()->wishlist()->with('category')->get();
        return view('wishlist.index', compact('products'));
    }

    public function toggle(Product $product)
    {
        $user = auth()->user();

        if ($user->wishlist()->where('product_id', $product->id)->exists()) {
            $user->wishlist()->detach($product->id);
            $message = 'Retiré de la liste de souhaits.';
        } else {
            $user->wishlist()->attach($product->id);
            $message = 'Ajouté à la liste de souhaits.';
        }

        return back()->with('success', $message);
    }
}
