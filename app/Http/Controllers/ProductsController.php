<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductsController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(10); 
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'sku'    => 'required|string|unique:products,sku',
            'price'  => 'required|numeric|min:0',
            'image'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive'
        ]);

        $product = new Product();
        $product->name   = $request->name;
        $product->sku    = $request->sku;
        $product->price  = $request->price;
        $product->status = $request->status;

        if ($request->hasFile('image')) {
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->save();

        return redirect()->route('products.index')
                         ->with('success', 'Product created successfully!');
    }
public function edit(Product $product)
{
    return view('products.edit', compact('product'));
}
public function update(Request $request, Product $product)
{
    $request->validate([
        'name'   => 'required|string|max:255',
        'sku'    => 'required|string|unique:products,sku,' . $product->id,
        'price'  => 'required|numeric|min:0',
        'image'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'status' => 'required|in:active,inactive'
    ]);

    $product->name   = $request->name;
    $product->sku    = $request->sku;
    $product->price  = $request->price;
    $product->status = $request->status;

    // Image update
    if ($request->hasFile('image')) {
        // old image delete
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // new image upload
        $product->image = $request->file('image')->store('products', 'public');
    }

    $product->save();

    return redirect()->route('products.index')
                     ->with('success', 'Product updated successfully!');
}
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Product deleted successfully!');
    }
}