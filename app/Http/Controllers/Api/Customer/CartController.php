<?php

namespace App\Http\Controllers\Api\Customer;
use App\Models\Cart;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CartController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'product_id'=>'required|exists:products,id'
    ]);

    Cart::updateOrCreate(

        [
            'user_id'=>auth()->id(),
            'product_id'=>$request->product_id,
        ],

        [
            'quantity'=>\DB::raw('quantity + 1')
        ]

    );

    return back()->with('success','Added to cart');
}

public function index()
{
    $carts = Cart::with('product.category')
        ->where('user_id', auth()->id())
        ->get()
        ->map(function ($cart) {
            return [
                'id' => $cart->id,
                'quantity' => $cart->quantity,

                'product' => [
                    'id' => $cart->product->id,
                    'name' => $cart->product->name,
                    'price' => $cart->product->price,
                    'stock' => $cart->product->stock,
                    'image_url' => $cart->product->getFirstMediaUrl('products'),
                ],

                'subtotal' => $cart->quantity * $cart->product->price,
            ];
        });

    $total = $carts->sum('subtotal');

    return Inertia::render('customer/Cart', [
        'carts' => $carts,
        'total' => $total,
    ]);
}

public function update(Request $request, Cart $cart)
{
    abort_if($cart->user_id != auth()->id(), 403);

    if ($request->type == 'increase') {

        $cart->increment('quantity');

    } elseif ($request->type == 'decrease') {

        if ($cart->quantity > 1) {
            $cart->decrement('quantity');
        } else {
            $cart->delete();
        }

    }

    return back();
}


public function destroy(Cart $cart)
{
    abort_if($cart->user_id != auth()->id(), 403);

    $cart->delete();

    return back()->with('success', 'Item removed from cart.');
}
}
