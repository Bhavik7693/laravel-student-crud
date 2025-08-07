<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

use function GuzzleHttp\default_ca_bundle;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Fetch all products and pass to the index view
        $products = Product::with('images')->paginate(10);
        Product::with('images')->paginate(10);
        $query = Product::with('images');

    if ($request->filled('name')) {
        $query->where('name', 'like', '%' . $request->name . '%');
    }

    if ($request->filled('description')) {
        $query->where('description', 'like', '%' . $request->description . '%');
    }

    if ($request->filled('min_price')) {
        $query->where('price', '>=', $request->min_price);
    }

    if ($request->filled('max_price')) {
        $query->where('price', '<=', $request->max_price);
    }

    $products = $query->latest()->paginate(10)->withQueryString();

    return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }
    public function images($id)
    {   
        $product = Product::with('images')->findOrFail($id);
        return view('products.images', compact('product'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $messages = [
            'images.*.mimes' => 'Only JPG and PNG images are allowed.',
            'images.*.max' => 'Each image must not exceed 2MB.',
        ];
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'images.*' => 'image|mimes:png,jpg|max:2048',
        ], $messages);

        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'user_id' => Auth::id(),
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                if ($image && $image->isValid()) {
                    $path = $image->store('product_images', 'public');

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                    ]);
                }
            }
        }
        return redirect()->route('products.index')->with('product_added', 'Product "' . $request->name . '" added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, Product $product)
{
    try {
        $product->name = $request->input('name');
        $product->description = $request->input('description');
        $product->price = $request->input('price');

        if ($product->save()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Product "' . $product->name . '" updated successfully!'
                ]);
            }

            return redirect()->route('products.index')->with('product_updated', 'Product updated.');
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => false, 'message' => 'Update failed.'], 500);
        }

        return redirect()->back()->with('error', 'Update failed.');
    } catch (\Exception $e) {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }

        return redirect()->back()->with('error', 'Something went wrong.');
    }
}

public function replace(Request $request, ProductImage $image)
{
    $request->validate([
        'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
    ]);

    // Delete old image (optional)
    if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
        Storage::disk('public')->delete($image->image_path);
    }

    // Store new image
    $newPath = $request->file('image')->store('product_images', 'public');

    // Update DB
    $image->update(['image_path' => $newPath]);

    return response()->json([
        'success' => true,
        'new_image_url' => asset('storage/' . $newPath),
    ]);
}


    public function destroy(Product $product, Request $request)
    {
        foreach ($product->images as $image) {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
        }

        $productName = $product->name;
        $product->delete();

        $currentPage = $request->query('page', 1);

    return redirect()->route('products.index', ['page' => $currentPage])
        ->with('product_deleted', 'Product "' . $productName . '" deleted successfully!');    }
}
