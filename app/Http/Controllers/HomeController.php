<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $latestProducts = Product::latest()->take(8)->get();
        $bestSellers = Product::inRandomOrder()->take(4)->get();
        $categories = ['Running', 'Casual', 'Sports', 'Formal'];

        return view('home', compact('latestProducts', 'bestSellers', 'categories'));
    }

    public function products(Request $request)
    {
        $query = Product::query();

        // Filter by categories
        if ($request->has('categories') && !in_array('all', $request->categories)) {
            $query->whereIn('category', $request->categories);
        }

        // Filter by price range
        if ($request->has('price_range') && $request->price_range != 'all') {
            switch ($request->price_range) {
                case 'under_500':
                    $query->where('price', '<', 500000);
                    break;
                case '500_1000':
                    $query->whereBetween('price', [500000, 1000000]);
                    break;
                case 'above_1000':
                    $query->where('price', '>', 1000000);
                    break;
            }
        }

        // Sort by
        switch ($request->input('sort', 'newest')) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12);

        // Add wishlist status for each product
        if (Auth::check() && Auth::user()->role === 'customer') {
            $wishlistIds = Wishlist::where('user_id', Auth::id())->pluck('product_id')->toArray();
            foreach ($products as $product) {
                $product->in_wishlist = in_array($product->id, $wishlistIds);
            }
        }

        return view('customer.shop.index', compact('products'));
    }

    public function productDetail($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $relatedProducts = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        // Get reviews
        $reviews = Review::with('user')
            ->where('product_id', $product->id)
            ->where('is_approved', true)
            ->latest()
            ->get();

        $averageRating = $reviews->avg('rating') ?? 0;
        $totalReviews = $reviews->count();

        // Check if product is in wishlist
        $isInWishlist = false;
        if (Auth::check() && Auth::user()->role === 'customer') {
            $isInWishlist = Wishlist::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->exists();
        }

        return view('customer.shop.detail', compact('product', 'relatedProducts', 'reviews', 'averageRating', 'totalReviews', 'isInWishlist'));
    }

    public function dashboard()
    {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        
        return redirect()->route('home');
    }
}
