<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SupplierController extends Controller
{
    // Middleware is handled by routes, no need for constructor middleware

    public function dashboard()
    {
        $supplier = Auth::user();
        $products = Product::where('supplier_id', $supplier->id)->get();
        
        return view('dashboards.supplier', compact('products'));
    }

    public function products()
    {
        $supplier = Auth::user();
        $products = Product::where('supplier_id', $supplier->id)->with('category')->get();
        
        return view('supplier.products.index', compact('products'));
    }

    public function createProduct()
    {
        $categories = Category::active()->get();
        return view('supplier.products.create', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $data = $request->all();
        $data['supplier_id'] = Auth::id();
        $data['sku'] = $this->generateSKU($request->name);
        $data['is_featured'] = $request->has('is_featured');
        $data['is_active'] = $request->has('is_active') ? true : true; // Default to active

        // Handle main image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Handle gallery images
        if ($request->hasFile('gallery')) {
            $galleryImages = [];
            foreach ($request->file('gallery') as $file) {
                $galleryImages[] = $file->store('products/gallery', 'public');
            }
            $data['gallery'] = $galleryImages;
        }

        Product::create($data);

        return redirect()->route('supplier.products')->with('success', 'Product created successfully!');
    }

    public function editProduct(Product $product)
    {
        // Ensure the product belongs to the authenticated supplier
        if ($product->supplier_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this product.');
        }

        $categories = Category::active()->get();
        return view('supplier.products.edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        // Ensure the product belongs to the authenticated supplier
        if ($product->supplier_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this product.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $data = $request->all();
        $data['is_featured'] = $request->has('is_featured');
        $data['is_active'] = $request->has('is_active');

        // Handle main image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Handle gallery images
        if ($request->hasFile('gallery')) {
            // Delete old gallery images if exists
            if ($product->gallery) {
                foreach ($product->gallery as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
            
            $galleryImages = [];
            foreach ($request->file('gallery') as $file) {
                $galleryImages[] = $file->store('products/gallery', 'public');
            }
            $data['gallery'] = $galleryImages;
        }

        $product->update($data);

        return redirect()->route('supplier.products')->with('success', 'Product updated successfully!');
    }

    public function deleteProduct(Product $product)
    {
        // Ensure the product belongs to the authenticated supplier
        if ($product->supplier_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this product.');
        }

        // Delete associated images
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        if ($product->gallery) {
            foreach ($product->gallery as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $product->delete();

        return redirect()->route('supplier.products')->with('success', 'Product deleted successfully!');
    }

    private function generateSKU($name)
    {
        $prefix = 'BF-' . strtoupper(substr(Str::slug($name), 0, 3));
        $suffix = strtoupper(Str::random(6));
        return $prefix . '-' . $suffix;
    }
}
