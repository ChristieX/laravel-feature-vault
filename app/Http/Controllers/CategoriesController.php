<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $categories = Category::all();
    return view('home', compact('categories'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
        $products = Product::with(['category', 'images'])
                ->where('category_id', $category->id)
                ->get();

    foreach ($products as $product) {
        $defaultImage = $product->images->where('default_image', true)->first();
        $product->default_image_url = $defaultImage
            ? asset('storage/' . $defaultImage->image_path)
            : null;
    }

    return view('category', compact('products', 'category'));
    }

    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
