<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $products = Product::with(['category', 'images'])->get();
        return view('category', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $categories = Category::all();
        return view('products/add', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0'
        ]);

        $product = new Product();
        $product->name = $request->name;
        $product->price = $request->price;
        $product->quantity = $request->quantity;
        $product->category_id = $request->category_id;
        $product->save();

        $defaultImagePath = $request->file('default_image')->store('products', 'public');
        ProductImage::create([
            'product_id' => $product->id,
            'image_path' => $defaultImagePath,
            'default_image' => true,
        ]);

        if ($request->hasFile('additional_images')) {
            foreach ($request->file('additional_images') as $image) {
                $imagePath = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imagePath,
                    'default_image' => false,
                ]);
            }
        }

        return redirect()->route('categories.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product = Product::with('images', 'category')->findOrFail($id);
        $categories = Category::all(); 
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'quantity' => 'required|integer|min:0',
        'category_id' => 'required|exists:categories,id',
        'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $product = Product::findOrFail($id);
    $product->update($request->only('name', 'price', 'quantity', 'category_id'));

    if ($request->has('remove_images')) {
        foreach ($request->remove_images as $imageId) {
            $image = $product->images()->find($imageId);
            if ($image) {
                Storage::delete('public/' . $image->image_path);
                $image->delete();
            }
        }
    }

    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $file) {
            $imagePath = $file->store('product_images', 'public');
            $product->images()->create([
                'image_path' => $imagePath,
                'default_image' => '0',
            ]);
        }
    }

    if ($request->filled('default_image')) {
        $product->images()->update(['default_image' => '0']);
        $product->images()->where('id', $request->default_image)->update(['default_image' => '1']);
    }

    return redirect()->route('categories.show', $request->category_slug)
    ->with('success', 'Product updated successfully.');

}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $product = Product::findOrFail($id);

        foreach ($product->images as $image) {
            Storage::delete('public/' . $image->image_path);
            $image->delete();
        }

        $product->delete();

        return back()->with('success', 'Product deleted successfully.');
    }
}
