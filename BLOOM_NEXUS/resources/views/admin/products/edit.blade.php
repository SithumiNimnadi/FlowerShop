<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Bloom Future Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Poppins', sans-serif; }
        .glass-effect { backdrop-filter: blur(16px); background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); }
        .text-gradient { background: linear-gradient(135deg, #ff6b6b, #4ecdc4, #45b7d1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .form-input { background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); color: white; backdrop-filter: blur(10px); }
        .form-input:focus { background: rgba(255, 255, 255, 0.15); border-color: rgba(255, 107, 107, 0.5); outline: none; box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.1); }
        .form-input::placeholder { color: rgba(255, 255, 255, 0.6); }
        .form-input option { background: #1f2937; color: white; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900">
    <div class="container mx-auto px-6 py-8">
        <!-- Header -->
        <div class="glass-effect rounded-2xl p-6 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">
                        Edit <span class="text-gradient">Product</span>
                    </h1>
                    <p class="text-gray-300">Update product information</p>
                </div>
                <a href="{{ route('admin.products') }}" class="bg-white/10 hover:bg-white/20 text-white px-6 py-3 rounded-xl transition duration-200">
                    ← Back to Products
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="glass-effect rounded-2xl p-8">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-white font-medium mb-2">Product Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" 
                               class="form-input w-full px-4 py-3 rounded-xl" placeholder="Enter product name" required>
                        @error('name')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category_id" class="block text-white font-medium mb-2">Event Decoration Type *</label>
                        <select id="category_id" name="category_id" class="form-input w-full px-4 py-3 rounded-xl" required>
                            <option value="">Select decoration type</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-white font-medium mb-2">Description</label>
                    <textarea id="description" name="description" rows="4" 
                              class="form-input w-full px-4 py-3 rounded-xl" placeholder="Enter product description">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label for="price" class="block text-white font-medium mb-2">Regular Price (LKR) *</label>
                        <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0"
                               class="form-input w-full px-4 py-3 rounded-xl" placeholder="0.00" required>
                        @error('price')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="sale_price" class="block text-white font-medium mb-2">Sale Price (LKR)</label>
                        <input type="number" id="sale_price" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" step="0.01" min="0"
                               class="form-input w-full px-4 py-3 rounded-xl" placeholder="0.00">
                        @error('sale_price')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="stock_quantity" class="block text-white font-medium mb-2">Stock Quantity *</label>
                        <input type="number" id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" min="0"
                               class="form-input w-full px-4 py-3 rounded-xl" placeholder="0" required>
                        @error('stock_quantity')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="supplier_id" class="block text-white font-medium mb-2">Supplier</label>
                        <select id="supplier_id" name="supplier_id" class="form-input w-full px-4 py-3 rounded-xl">
                            <option value="">Select supplier (optional)</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('supplier_id')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="image" class="block text-white font-medium mb-2">Product Image</label>
                        <input type="file" id="image" name="image" accept="image/*"
                               class="form-input w-full px-4 py-3 rounded-xl">
                        @error('image')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-400 text-xs mt-1">Max size: 2MB. Formats: JPEG, PNG, JPG, GIF</p>
                        
                        @if($product->image)
                            <div class="mt-3">
                                <p class="text-gray-300 text-sm mb-2">Current Image:</p>
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                     class="w-32 h-32 object-cover rounded-lg border border-gray-600">
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Product Info -->
                <div class="glass-effect rounded-xl p-4">
                    <h3 class="text-white font-medium mb-2">Product Information</h3>
                    <div class="grid md:grid-cols-2 gap-4 text-sm text-gray-300">
                        <p><strong>SKU:</strong> {{ $product->sku }}</p>
                        <p><strong>Created:</strong> {{ $product->created_at->format('M d, Y') }}</p>
                    </div>
                </div>

                <!-- Status Options -->
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" id="is_active" name="is_active" value="1" 
                               {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                               class="w-5 h-5 text-pink-500 bg-transparent border-2 border-gray-300 rounded focus:ring-pink-500">
                        <label for="is_active" class="text-white font-medium">Active Product</label>
                    </div>

                    <div class="flex items-center space-x-3">
                        <input type="checkbox" id="is_featured" name="is_featured" value="1" 
                               {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                               class="w-5 h-5 text-pink-500 bg-transparent border-2 border-gray-300 rounded focus:ring-pink-500">
                        <label for="is_featured" class="text-white font-medium">Featured Product</label>
                    </div>
                </div>

                <div class="flex justify-end space-x-4 pt-6">
                    <a href="{{ route('admin.products') }}" 
                       class="px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white rounded-xl transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-8 py-3 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white rounded-xl transition duration-200 font-medium">
                        Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
