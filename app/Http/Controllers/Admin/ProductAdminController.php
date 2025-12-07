<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.products.index', compact('products'));
    }

    public function search(Request $request)
    {
        // Get keyword from input
        $keyword = $request->get('keyword', '');

        // Handle if keyword is empty
        if (trim($keyword) === '') {
            $products = Product::all(); // show all if empty
        } else {
            // Query for search
            $products = Product::where('name', 'LIKE', "%{$keyword}%")
                ->orWhere('description', 'LIKE', "%{$keyword}%")
                ->get();
        }

        return view('admin.products._tbody', compact('products'))->render();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $categories = Category::all();

        return view('admin.products.create-product', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Input validation
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image_uri' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'category_id' => 'required|exists:categories,id'
        ]);

        // Upload image to storage
        if ($request->hasFile('image_uri')) {
            $image = $request->file('image_uri');

            // File naming (product-name-timestamp.ext)
            $fileName = Str::slug($request->name) . '-' . time() . '.' . $image->getClientOriginalExtension();

            // Storing image and uri
            $path = $image->storeAs('images/products', $fileName, 'public');
            $validated['image_uri'] = $path;
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk baru berhasil ditambahkan!');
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
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('admin.products.edit-product', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Input validation
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image_uri' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|string'
        ]);

        $product = Product::findOrFail($id);

        // Handle new product image
        if ($request->hasFile('image_uri')) {
            $image = $request->file('image_uri');
            // Delete image from storage if any
            if ($product->image_uri && Storage::disk('public')->exists($product->image_uri)) {
                Storage::disk('public')->delete($product->image_uri);
            }

            // File naming (product-name-timestamp.ext)
            $fileName = Str::slug($request->name) . '-' . time() . '.' . $image->getClientOriginalExtension();

            // Storing image and uri
            $path = $image->storeAs('images/products', $fileName, 'public');
            $validated['image_uri'] = $path;
        }

//        dd($validated);

        $product->update([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'description' => $validated['description'],
            'image_uri' => $validated['image_uri'] ?? $product->image_uri,
            'category_id' => $validated['category_id'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Delete image from storage if any
        if ($product->image_uri && Storage::disk('public')->exists($product->image_uri)) {
            Storage::disk('public')->delete($product->image_uri);
        }

        // Delete product
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
