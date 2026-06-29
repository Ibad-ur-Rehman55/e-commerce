<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class CheckoutController extends Controller
{
    /**
     * Create Stripe Checkout Session
     */
    public function session(Request $request)
    {
        $user = auth()->user();

        $carts = Cart::with('product')
            ->where('user_id', $user->id)
            ->get();

        if ($carts->isEmpty()) {
            return redirect()->route('customer.cart');
        }

        $lineItems = [];

        foreach ($carts as $cart) {

            if (!$cart->product) {
                continue;
            }

            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $cart->product->name,
                    ],
                    'unit_amount' => (int) ($cart->product->price * 100),
                ],
                'quantity' => $cart->quantity,
            ];
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'mode' => 'payment',
            'line_items' => $lineItems,

            'success_url' => url('/customer/checkout/success') . '?session_id={CHECKOUT_SESSION_ID}',

            'cancel_url' => route('customer.cart'),
        ]);

        return Inertia::location($session->url);
    }

    /**
     * Success Page
     */
    public function success(Request $request)
    {
        $user = auth()->user();

        $carts = Cart::with('product')
            ->where('user_id', $user->id)
            ->get();

        if ($carts->isEmpty()) {
            return redirect()->route('customer.cart');
        }

        $total = 0;

        foreach ($carts as $cart) {
            $total += $cart->product->price * $cart->quantity;
        }

        $order = Order::create([
            'user_id' => $user->id,
            'total'   => $total,
            'status'  => 'paid',
        ]);

        foreach ($carts as $cart) {

            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $cart->product_id,
                'quantity'   => $cart->quantity,
                'price'      => $cart->product->price,
            ]);

            $cart->product->decrement('stock', $cart->quantity);
        }

        Cart::where('user_id', $user->id)->delete();

        return Inertia::render('customer/checkout/Success', [
            'order' => [
                'id' => 1,
                'total' => 1000,
            ],
        ]);
    }
}
