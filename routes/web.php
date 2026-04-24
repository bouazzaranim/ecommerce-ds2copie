<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// ─── Route dashboard (pour éviter l'erreur de redirection de Breeze) ──────────
Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

// ─── Page d'accueil ───────────────────────────────────────────────────────────
Route::get('/', function () {
    $featured = \App\Models\Product::where('is_featured', true)
        ->where('is_active', true)
        ->with('category')
        ->limit(6)
        ->get();

    $categories = \App\Models\Category::withCount('products')->get();

    return view('home', compact('featured', 'categories'));
})->name('home');

// ─── Authentification (Breeze) ────────────────────────────────────────────────
require __DIR__ . '/auth.php';

// ─── Profil ───────────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ─── Boutique ─────────────────────────────────────────────────────────────────
Route::prefix('boutique')->name('shop.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/{product:slug}', [ProductController::class, 'show'])->name('show');
    Route::post('/{product:slug}/avis', [ProductController::class, 'storeReview'])
        ->middleware(['auth'])
        ->name('review');
});

// ─── Panier ───────────────────────────────────────────────────────────────────
Route::prefix('panier')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/ajouter/{product}', [CartController::class, 'add'])->name('add');
    Route::patch('/modifier/{productId}', [CartController::class, 'update'])->name('update');
    Route::delete('/supprimer/{productId}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/vider', [CartController::class, 'clear'])->name('clear');
});

// ─── Commandes & Wishlist ─────────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/confirmation', [CheckoutController::class, 'confirmation'])->name('orders.confirmation');

    Route::prefix('mes-commandes')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{order}', [OrderController::class, 'show'])->name('show');
        Route::post('/{order}/annuler', [OrderController::class, 'cancel'])->name('cancel');
    });

    Route::prefix('wishlist')->name('wishlist.')->group(function () {
        Route::get('/', [WishlistController::class, 'index'])->name('index');
        Route::post('/{product}/toggle', [WishlistController::class, 'toggle'])->name('toggle');
    });
});

// ─── Administration ───────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Produits
    Route::prefix('produits')->name('products')->group(function () {
        Route::get('/', [AdminController::class, 'products'])->name('');
        Route::get('/nouveau', [AdminController::class, 'createProduct'])->name('.create');
        Route::post('/nouveau', [AdminController::class, 'storeProduct'])->name('.store');
        Route::get('/{product}/modifier', [AdminController::class, 'editProduct'])->name('.edit');
        Route::put('/{product}', [AdminController::class, 'updateProduct'])->name('.update');
        Route::delete('/{product}', [AdminController::class, 'destroyProduct'])->name('.destroy');
    });

    // Commandes
    Route::prefix('commandes')->name('orders')->group(function () {
        Route::get('/', [AdminController::class, 'orders'])->name('');
        Route::patch('/{order}/statut', [AdminController::class, 'updateOrderStatus'])->name('.status');
    });

    // Avis
    Route::prefix('avis')->name('reviews')->group(function () {
        Route::get('/', [AdminController::class, 'reviews'])->name('');
        Route::patch('/{review}/approuver', [AdminController::class, 'approveReview'])->name('.approve');
        Route::delete('/{review}', [AdminController::class, 'destroyReview'])->name('.destroy');
    });

    // Utilisateurs
    Route::prefix('utilisateurs')->name('users')->group(function () {
        Route::get('/', [AdminController::class, 'users'])->name('');
        Route::patch('/{user}/role', [AdminController::class, 'toggleAdmin'])->name('.role');
    });
});