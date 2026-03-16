<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::query()
            ->where('user_id', auth()->id())
            ->with('product')
            ->get();

        $subtotal = $cartItems->sum(function (CartItem $item): float {
            return $item->product->price * $item->quantity;
        });

        return view('checkout.index', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $cartItems = CartItem::query()
            ->where('user_id', $request->user()->id)
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Your cart is empty.');
        }

        DB::transaction(function () use ($request, $cartItems): void {
            $total = $cartItems->sum(function (CartItem $item): float {
                return $item->product->price * $item->quantity;
            });

            $order = Order::query()->create([
                'user_id' => $request->user()->id,
                'total_price' => $total,
                'status' => 'pending',
                'shipping_address' => $request->getFormattedShippingAddress(),
                'payment_method' => $request->input('payment_method'),
            ]);

            foreach ($cartItems as $item) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            CartItem::query()->where('user_id', $request->user()->id)->delete();
        });

        return redirect()->route('orders.index')->with('success', 'Order placed successfully.');
    }
}
