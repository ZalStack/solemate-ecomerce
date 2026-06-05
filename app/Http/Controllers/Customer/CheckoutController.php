<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PromoCode;
use App\Models\PromoUsage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function index()
    {
        $carts = Cart::with('product')->where('user_id', Auth::id())->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong');
        }

        $total = $carts->sum(function ($cart) {
            return $cart->product->price * $cart->quantity;
        });

        $user = Auth::user();

        return view('customer.checkout.index', compact('carts', 'total', 'user'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'customer_phone' => 'required|string',
        ]);

        $carts = Cart::with('product')->where('user_id', Auth::id())->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong');
        }

        $total = $carts->sum(function ($cart) {
            return $cart->product->price * $cart->quantity;
        });

        // Apply discount if promo code applied
        $discount = session('discount', 0);
        $promoCodeId = session('promo_code_id');
        $finalTotal = $total - $discount;

        DB::beginTransaction();

        try {
            $order = Order::create([
                'user_id' => Auth::id(),
                'reference' => 'SOLE-' . time() . '-' . Auth::id(),
                'total_amount' => $finalTotal,
                'original_amount' => $total,
                'shipping_address' => $request->shipping_address,
                'customer_name' => Auth::user()->name,
                'customer_email' => Auth::user()->email,
                'customer_phone' => $request->customer_phone,
                'status' => 'pending',
                'promo_code_id' => $promoCodeId,
                'discount_amount' => $discount,
            ]);

            foreach ($carts as $cart) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cart->product_id,
                    'product_name' => $cart->product->name,
                    'price' => $cart->product->price,
                    'quantity' => $cart->quantity,
                    'size' => $cart->size,
                    'subtotal' => $cart->product->price * $cart->quantity,
                ]);

                // Update stock
                $product = $cart->product;
                $product->stock -= $cart->quantity;
                $product->save();
            }

            // Record promo usage if promo code was applied
            if ($promoCodeId && $discount > 0) {
                $promoCode = PromoCode::find($promoCodeId);
                if ($promoCode) {
                    $promoCode->increment('used_count');

                    PromoUsage::create([
                        'promo_code_id' => $promoCodeId,
                        'order_id' => $order->id,
                        'user_id' => Auth::id(),
                        'discount_amount' => $discount,
                    ]);
                }
            }

            // Clear cart
            Cart::where('user_id', Auth::id())->delete();

            // Clear promo session
            session()->forget(['promo_code_id', 'discount']);

            DB::commit();

            // Midtrans configuration
            Config::$serverKey = env('MIDTRANS_SERVER_KEY');
            Config::$isProduction = false;
            Config::$isSanitized = true;
            Config::$is3ds = true;

            $params = [
                'transaction_details' => [
                    'order_id' => $order->reference,
                    'gross_amount' => (int) $finalTotal,
                ],
                'customer_details' => [
                    'first_name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                    'phone' => $request->customer_phone,
                ],
                'item_details' => $carts
                    ->map(function ($cart) {
                        return [
                            'id' => (string) $cart->product->id,
                            'price' => (int) $cart->product->price,
                            'quantity' => (int) $cart->quantity,
                            'name' => $cart->product->name . ' (' . $cart->size . ')',
                        ];
                    })
                    ->toArray(),
            ];

            // Add discount item if applicable
            if ($discount > 0) {
                $params['item_details'][] = [
                    'id' => 'DISCOUNT',
                    'price' => -(int) $discount,
                    'quantity' => 1,
                    'name' => 'Discount',
                ];
            }

            $snapToken = Snap::getSnapToken($params);

            return view('customer.checkout.payment', compact('order', 'snapToken'));

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function applyPromo(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $promoCode = PromoCode::where('code', strtoupper($request->code))
            ->where('is_active', true)
            ->first();

        if (!$promoCode) {
            return response()->json(['error' => 'Invalid promo code'], 422);
        }

        if (!$promoCode->isValid()) {
            return response()->json(['error' => 'Promo code is expired or inactive'], 422);
        }

        $carts = Cart::with('product')->where('user_id', Auth::id())->get();

        if ($carts->isEmpty()) {
            return response()->json(['error' => 'Your cart is empty'], 422);
        }

        $total = $carts->sum(function ($cart) {
            return $cart->product->price * $cart->quantity;
        });

        if ($total < $promoCode->min_purchase) {
            return response()->json([
                'error' => 'Minimum purchase Rp ' . number_format($promoCode->min_purchase, 0, ',', '.')
            ], 422);
        }

        $discount = $promoCode->calculateDiscount($total);
        $newTotal = $total - $discount;

        // Store in session
        session(['promo_code_id' => $promoCode->id, 'discount' => $discount]);

        return response()->json([
            'success' => true,
            'discount' => $discount,
            'formatted_discount' => 'Rp ' . number_format($discount, 0, ',', '.'),
            'new_total' => $newTotal,
            'formatted_new_total' => 'Rp ' . number_format($newTotal, 0, ',', '.'),
        ]);
    }

    public function removePromo(Request $request)
    {
        session()->forget(['promo_code_id', 'discount']);

        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        $total = $carts->sum(function ($cart) {
            return $cart->product->price * $cart->quantity;
        });

        return response()->json([
            'success' => true,
            'total' => $total,
            'formatted_total' => 'Rp ' . number_format($total, 0, ',', '.')
        ]);
    }
}
