<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return view('customer.wishlist.index', compact('wishlists'));
    }

    public function add(Product $product)
    {
        $exists = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->exists();

        if (!$exists) {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id
            ]);
            return redirect()->back()->with('success', 'Added to wishlist');
        }

        return redirect()->back()->with('info', 'Product already in wishlist');
    }

    public function toggle($productId)
    {
        $product = Product::findOrFail($productId);
        $wishlist = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            return response()->json(['status' => 'removed']);
        } else {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id
            ]);
            return response()->json(['status' => 'added']);
        }
    }

    public function remove(Wishlist $wishlist)
    {
        if ($wishlist->user_id !== Auth::id()) {
            abort(403);
        }

        $wishlist->delete();
        return redirect()->back()->with('success', 'Removed from wishlist');
    }

    public function moveToCart(Wishlist $wishlist)
    {
        if ($wishlist->user_id !== Auth::id()) {
            abort(403);
        }

        // Add to cart
        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $wishlist->product_id)
            ->first();

        if ($cart) {
            $cart->increment('quantity');
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $wishlist->product_id,
                'quantity' => 1,
                'size' => 'One Size'
            ]);
        }

        $wishlist->delete();
        return redirect()->route('cart.index')->with('success', 'Moved to cart');
    }
}
