<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReorderController extends Controller
{
    public function reorder(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Clear existing cart (optional)
        // Cart::where('user_id', Auth::id())->delete();

        // Add items from previous order to cart
        foreach ($order->items as $item) {
            $cart = Cart::where('user_id', Auth::id())
                ->where('product_id', $item->product_id)
                ->where('size', $item->size)
                ->first();

            if ($cart) {
                $cart->increment('quantity', $item->quantity);
            } else {
                Cart::create([
                    'user_id' => Auth::id(),
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'size' => $item->size
                ]);
            }
        }

        return redirect()->route('cart.index')
            ->with('success', 'Items from previous order added to cart');
    }

    public function reorderAll()
    {
        // Get most recent paid order
        $lastOrder = Order::where('user_id', Auth::id())
            ->where('status', 'paid')
            ->latest()
            ->first();

        if (!$lastOrder) {
            return redirect()->back()->with('error', 'No previous orders found');
        }

        return $this->reorder($lastOrder);
    }
}
