<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
   

    // ─── Dashboard ────────────────────────────────────────────────────────────

    public function dashboard()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_orders'   => Order::count(),
            'total_users'    => User::count(),
            'total_revenue'  => Order::where('status', 'validated')->sum('total_amount'),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'low_stock'      => Product::where('stock', '<', 5)->count(),
        ];

        $recentOrders   = Order::with('user')->latest()->limit(5)->get();
        $recentProducts = Product::with('category')->latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'recentProducts'));
    }

    // ─── Products ─────────────────────────────────────────────────────────────

    public function products(Request $request)
    {
        $products = Product::with('category')
            ->when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->when($request->category, fn($q) => $q->where('category_id', $request->category))
            ->latest()
            ->paginate(15);

        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function createProduct()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'benefits'    => 'nullable|string',
            'origin'      => 'nullable|string|max:255',
            'chakra'      => 'nullable|string|max:100',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'weight'      => 'nullable|string|max:50',
            'dimensions'  => 'nullable|string|max:100',
            'image'       => 'nullable|image|max:2048',
            'is_featured' => 'boolean',
            'is_active'   => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['user_id'] = auth()->id();
        $data['slug']    = Str::slug($data['name']);

        Product::create($data);

        return redirect()->route('admin.products')->with('success', 'Produit créé avec succès.');
    }

    public function editProduct(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'benefits'    => 'nullable|string',
            'origin'      => 'nullable|string|max:255',
            'chakra'      => 'nullable|string|max:100',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'weight'      => 'nullable|string|max:50',
            'dimensions'  => 'nullable|string|max:100',
            'image'       => 'nullable|image|max:2048',
            'is_featured' => 'boolean',
            'is_active'   => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['slug'] = Str::slug($data['name']);
        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Produit mis à jour.');
    }

    public function destroyProduct(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return back()->with('success', 'Produit supprimé.');
    }

    // ─── Orders ───────────────────────────────────────────────────────────────

    public function orders(Request $request)
    {
        $orders = Order::with('user')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,validated,cancelled,shipped,delivered',
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Statut mis à jour.');
    }

    // ─── Reviews ──────────────────────────────────────────────────────────────

    public function reviews()
    {
        $reviews = Review::with(['user', 'product'])->latest()->paginate(20);
        return view('admin.reviews', compact('reviews'));
    }

    public function approveReview(Review $review)
    {
        $review->update(['is_approved' => !$review->is_approved]);
        return back()->with('success', 'Statut de l\'avis mis à jour.');
    }

    public function destroyReview(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Avis supprimé.');
    }

    // ─── Users ────────────────────────────────────────────────────────────────

    public function users()
    {
        $users = User::withCount(['orders', 'products'])->latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function toggleAdmin(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas modifier votre propre rôle.');
        }
        $user->update(['role' => $user->isAdmin() ? 'user' : 'admin']);
        return back()->with('success', 'Rôle mis à jour.');
    }
}
