<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;


class SubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $categories =  SubCategory::get();
        return view('admin.sub-categories.index', compact('categories'));
         
    }
    public function create()
    {
        $categories_list =  Category::get();
         return view('admin.sub-categories.create', compact('categories_list'));
    }

    /**
     * Show the form for creating a new resource.
     */
public function save(Request $request)
{
    // Determine if this is an update or create
    $subCategoryId = $request->input('id');

    // Validation rules
    $rules = [
        'category_id'   => 'required',
        'name'   => 'required|string',
        'desc'   => 'nullable|string',
        'image'  => 'nullable|image|mimes:jpeg,jpg,png,gif,webp,bmp,tiff,heic,heif|max:1024',
        'status' => 'nullable|boolean',
    ];

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    // If ID is present -> Update, else -> Create new
    $category = $subCategoryId ? SubCategory::find($subCategoryId) : new SubCategory();

    if (!$category) {
        return response()->json(['error' => 'Category not found'], 404);
    }

    // Assign values
    $category->category_id = $request->category_id;
    $category->name = $request->name;
    $category->desc = $request->desc;
    $category->status = $request->has('status') ? 1 : 0;

    // Handle image upload
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('sub-categories', $filename);

        // Delete old image if updating and old exists
        if ($subCategoryId && $category->image && \Storage::exists('sub-categories/' . $category->image)) {
            \Storage::delete('sub-categories/' . $category->image);
        }

        $category->image = $filename;
    }

    // Save to database
    $category->save();

    return response()->json([
        'status' =>200,
        'success' => true,
        'message' => $subCategoryId ? 'Category updated successfully!' : 'Category created successfully!',
        'data' => $category,
        'redirect' => route('sub-category.index')
    ]);
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
         $category =  SubCategory::where('id',$id)->first();
        $categories_list =  Category::get();
         
        return view('admin.sub-categories.create', compact('category','categories_list'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        //
    }


      /**
     * Delete Category + its image
     */
    public function delete($id)
    {
        $category = SubCategory::find($id);
     

        if (!$category) {
            return response()->json(['error' => 'Category not found'], 404);
        }

        // ✅ Delete image file if exists
        if ($category->image && Storage::exists('sub-categories/' . $category->image)) {
            Storage::delete('sub-categories/' . $category->image);
        }

        // ✅ Delete DB record
        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully!'
        ]);
    }
}
