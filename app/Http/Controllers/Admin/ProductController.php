<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Display the list of products for the authenticated user
    public function index()
    {
        $user = auth()->user();
        $products = Product::where('user_id', Auth::id())->get();
        return view('admin.products', compact('products', 'user'));
    }

    // Store a new product
    public function store(Request $request)
    {
        $categories = [
            'Plastic Bottles', 'Glass Bottles', 'Aluminum Cans', 'Metal', 'Paper Box',
            'Stainless', 'Cartons', 'News Paper', 'Tin Cans', 'Glass Cullets', 'Car Battery',
            'Copper', 'Assorted Paper'
        ];

        $request->validate([
            'category' => 'required|in:' . implode(',', $categories),
            'type_quantity' => 'required|in:PCS,KG',
            'price' => 'required|numeric|min:0',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle file upload
        $imagePath = null;
        if ($request->hasFile('image_path')) {
            $imagePath = $request->file('image_path')->store('images', 'public');
        }

        // Create the product
        Product::create([
            'user_id' => Auth::id(),
            'category' => $request->category,
            'type_quantity' => $request->type_quantity,
            'price' => $request->price,
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.products')->with('success', 'Product added successfully.');
    }

    // Edit a product
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        // Authorization check
        if ($product->user_id !== Auth::id()) {
            return redirect()->route('admin.products')->with('error', 'Unauthorized action.');
        }

        $user = auth()->user();
        $products = Product::where('user_id', Auth::id())->get();
        return view('admin.products', compact('product', 'products', 'user'));
    }

    // Update a product
    public function update(Request $request, $id)
    {
        $categories = [
            'Plastic Bottles', 'Glass Bottles', 'Aluminum Cans', 'Metal', 'Paper Box',
            'Stainless', 'Cartons', 'News Paper', 'Tin Cans', 'Glass Cullets', 'Car Battery',
            'Copper', 'Assorted Paper'
        ];

        $request->validate([
            'category' => 'nullable|in:' . implode(',', $categories),
            'type_quantity' => 'nullable|in:PCS,KG',
            'price' => 'nullable|numeric|min:0',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product = Product::findOrFail($id);

        // Authorization check
        if ($product->user_id !== Auth::id()) {
            return redirect()->route('admin.products')->with('error', 'Unauthorized action.');
        }

        // Handle file upload
        if ($request->hasFile('image_path')) {
            // Delete old image
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }

            $imagePath = $request->file('image_path')->store('images', 'public');
            $product->image_path = $imagePath;
        }

        // Update product fields
        $product->update([
            'category' => $request->category ?? $product->category,
            'type_quantity' => $request->type_quantity ?? $product->type_quantity,
            'price' => $request->price ?? $product->price,
        ]);

        return redirect()->route('admin.products')->with('success', 'Product updated successfully.');
    }

    // Delete a product
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Authorization check
        if ($product->user_id !== Auth::id()) {
            return redirect()->route('admin.products')->with('error', 'Unauthorized action.');
        }

        // Delete image if exists
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        // Delete the product
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Product deleted successfully.');
    }
}

