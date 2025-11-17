<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display homepage with featured / latest products.
     */
    public function index()
    {
        // Featured / highlighted products
        $featuredProducts = Product::where('status', 1)
            ->latest()
            ->take(4)
            ->get();
 

        // New arrivals
        $newArrivals = Product::where('status', 1)
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        // Best sellers (fallback to random if you don't have sales data)
        $bestSellers = Product::where('status', 1)
            ->inRandomOrder()
            ->take(4)
            ->get();

        // Categories
        $categories = Category::where('status', 1)->get();

        // Static banners (place these images in public/frontend/images/)
        $banners = [
            asset('frontend/images/banner-1.jpg'),
            asset('frontend/images/banner-2.jpg'),
        ];

        return view('frontend.home', compact(
            'featuredProducts',
            'newArrivals',
            'bestSellers',
            'categories',
            'banners'
        ));
    }

    /**
     * Show product details by slug.
     */
    public function productDetails($slug)
    {
        $product = Product::where('slug', $slug)
            ->with(['category', 'subCategory'])
            ->firstOrFail();

        // Fetch related products from same category
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('frontend.product-details', compact('product', 'relatedProducts'));
    }
}
