<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'subCategory'])->latest()->get();
        return view('admin.products.index', compact('products'));
    }
   public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function save(Request $request)
{
    // ✅ Step 1: Validation Rules
    $request->validate([
        'name' => 'required|string|max:255',
        'sku' => [
            'nullable',
            'string',
            'max:100',
            // Prevent duplicate SKU (ignore current product on update)
            Rule::unique('products', 'sku')->ignore($request->id)
        ],
        'price' => 'required|numeric|min:0',
        'discount_price' => 'nullable|numeric|min:0|lt:price', // discount < price
        'category_id' => 'required|exists:categories,id',
        'sub_category_id' => 'nullable|exists:sub_categories,id',
        'brand' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'stock' => 'nullable|integer|min:0',
        'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'gallery.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'variants' => 'nullable|array',
        'variants.*.size' => 'nullable|string|max:50',
        'variants.*.color' => 'nullable|string|max:50',
        'variants.*.stock' => 'nullable|integer|min:0',
        'status' => 'nullable|in:0,1',
    ]
);
    // ✅ Step 2: Prepare Data
    $data = $request->only([
        'name', 'sku', 'price', 'discount_price', 'category_id',
        'sub_category_id', 'brand', 'description', 'stock', 'status'
    ]);
    // Slug generation
    if (!$request->id) {
        $data['slug'] = Str::slug($request->name) . '-' . uniqid();
    }
    // ✅ Step 3: Handle Thumbnail Upload
    if ($request->hasFile('thumbnail')) {
        $path = $request->file('thumbnail')->store('products', 'public');
        $data['thumbnail'] = $path;
    }
    // ✅ Step 4: Handle Gallery Upload
    if ($request->hasFile('gallery')) {
        $gallery = [];
        foreach ($request->file('gallery') as $file) {
            $gallery[] = $file->store('products/gallery', 'public');
        }
        $data['gallery'] = json_encode($gallery);
    }

    // ✅ Step 5: Variants
    $data['variants'] = json_encode($request->variants ?? []);

    // ✅ Step 6: Save or Update Product
    $product = Product::updateOrCreate(['id' => $request->id], $data);

    // ✅ Step 7: Return JSON Response
    return response()->json([
        'status' => 200,
        'success' => true,
        'message' => $request->id ? 'Product updated successfully!' : 'Product created successfully!',
        'redirect' => route('products.index')
    ]);
}

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $subcategories = SubCategory::where('category_id', $product->category_id)->get();

        return view('admin.products.edit', compact('product', 'categories', 'subcategories'));
    }

    public function delete($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(['success' => true]);
    }

    public function getSubCategories($category_id)
    {
        return SubCategory::where('category_id', $category_id)->get();
    }
}
