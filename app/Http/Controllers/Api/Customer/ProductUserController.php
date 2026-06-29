<?php

namespace App\Http\Controllers\Api\Customer;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Inertia\Inertia;
use App\Models\Cart;
use App\Models\Category;
class ProductUserController extends Controller
{
    public function products()
{
    $cartCount = auth()->check()
        ? Cart::where('user_id', auth()->id())->sum('quantity')
        : 0;

        $products = Product::with('category')
        ->latest()
        ->paginate(12)
        ->through(function ($product) {
            return [
                'id' => $product->id,
                'category_id' => $product->category_id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'price' => $product->price,
                'stock' => $product->stock,
                'status' => $product->status,
                'image_url' => $product->getFirstMediaUrl('products'),
                'category' => $product->category,
            ];
        });

    return Inertia::render('customer/products/Index', [
        'products' => $products,
        'cartCount' => $cartCount,
    ]);
}



public function search(Request $request)
{
    $cartCount = auth()->check()
        ? Cart::where('user_id', auth()->id())->sum('quantity')
        : 0;

    $search = $request->input('query');
    $categoryId = $request->input('category_id');

    $products = Product::with('category')

        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        })

        ->when($categoryId, function ($query) use ($categoryId) {
            $query->where('category_id', $categoryId);
        })

        ->get()

        ->map(function ($product) {
            return [
                'id' => $product->id,
                'category_id' => $product->category_id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'price' => $product->price,
                'stock' => $product->stock,
                'status' => $product->status,
                'image_url' => $product->getFirstMediaUrl('products'),
                'category' => $product->category,
            ];
        });

    $categories = Category::select('id', 'name')->get();

    return Inertia::render('customer/Search', [
        'products' => $products,
        'categories' => $categories,
        'cartCount' => $cartCount,
        'filters' => [
            'query' => $search,
            'category_id' => $categoryId,
        ],
    ]);
}









    public function index()
    {
        $cartCount = Cart::where('user_id', auth()->id())->sum('quantity');
        $products = Product::with('category')
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'category_id' => $product->category_id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'description' => $product->description,
                    'price' => $product->price,
                    'stock' => $product->stock,
                    'status' => $product->status,
                    'image_url' => $product->getFirstMediaUrl('products'),
                    'category' => $product->category,
                ];
            });

        return Inertia::render('customer/Home', [
            'products' => $products,
            'cartCount' => $cartCount,

        ]);
    }
    public function show(Product $product)
    {
        $product->load('category');

        return Inertia::render('customer/ProductDetail', [
            'product' => [
                'id' => $product->id,
                'category_id' => $product->category_id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'price' => $product->price,
                'stock' => $product->stock,
                'status' => $product->status,
                'image_url' => $product->getFirstMediaUrl('products'),
                'category' => $product->category,
            ],
            'cartCount' => Cart::where('user_id', auth()->id())->sum('quantity'),
        ]);
    }
}
