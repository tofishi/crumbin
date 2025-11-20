<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ShopController extends Controller
{
    public function index()
    {
        $categories = Category::with('subcategories')->get();
        $products = Product::latest()->paginate(12);

        return view('frontend.shop', compact('categories','products'));
    }

    public function fetchProducts(Request $request)
    {
        $query = Product::query();

        // Category / Subcategory
        if ($request->filled('subcategory_id')) {
            $query->where('sub_category_id', $request->subcategory_id);
        } elseif ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Price Range
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        // Size Filter (checks variants JSON/text)
        if ($request->filled('sizes')) {
            $sizes = explode(',', $request->sizes);
            $query->where(function($q) use ($sizes) {
                foreach ($sizes as $size) {
                    $q->orWhere('variants', 'like', "%{$size}%");
                }
            });
        }

        // Color Filter
        if ($request->filled('colors')) {
            $colors = explode(',', $request->colors);
            $query->where(function($q) use ($colors) {
                foreach ($colors as $color) {
                    $q->orWhere('variants', 'like', "%{$color}%");
                }
            });
        }

        // Search
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%")
                  ->orWhere('brand', 'like', "%{$s}%");
            });
        }

        // Sort
        switch ($request->sort) {
            case 'price_asc':  $query->orderBy('price','asc'); break;
            case 'price_desc': $query->orderBy('price','desc'); break;
            default:           $query->orderBy('created_at','desc');
        }

        $products = $query->paginate(12);

return response()->json([ 
    'html'       => view('frontend.partials.products-grid', compact('products'))->render(),
    'total'      => $products->total(),
    'pagination' => $products->links('pagination::bootstrap-4')->render(),
]);


    }
}
