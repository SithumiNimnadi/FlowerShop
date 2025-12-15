<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Products - Bloom Future</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        * {
            font-family: 'Poppins', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .glass-effect {
            backdrop-filter: blur(16px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .text-gradient {
            background: linear-gradient(135deg, #ff6b6b, #4ecdc4, #45b7d1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900">
    <div class="container mx-auto px-6 py-8">
        <!-- Header -->
        <div class="glass-effect rounded-2xl p-6 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">
                        My <span class="text-gradient">Products</span>
                    </h1>
                    <p class="text-gray-300">Manage your flower products and inventory</p>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('supplier.dashboard') }}" 
                       class="bg-white/10 hover:bg-white/20 text-white px-6 py-3 rounded-xl transition duration-200 flex items-center space-x-2">
                        <span>←</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('supplier.products.create') }}" 
                       class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-6 py-3 rounded-xl transition duration-200 flex items-center space-x-2">
                        <span>+</span>
                        <span>Add New Product</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="glass-effect rounded-xl p-4 mb-6 border-l-4 border-green-500">
                <div class="flex items-center">
                    <div class="text-green-400 mr-3">✓</div>
                    <p class="text-white">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- Products Grid -->
        @if($products->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($products as $product)
                    <div class="glass-effect rounded-xl p-6 hover-lift">
                        <!-- Product Image -->
                        <div class="mb-4">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     alt="{{ $product->name }}"
                                     class="w-full h-48 object-cover rounded-lg">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-gray-700 to-gray-800 rounded-lg flex items-center justify-center">
                                    <span class="text-4xl">🌸</span>
                                </div>
                            @endif
                        </div>

                        <!-- Product Info -->
                        <div class="mb-4">
                            <h3 class="text-white font-bold text-lg mb-2">{{ $product->name }}</h3>
                            <p class="text-gray-300 text-sm mb-2 line-clamp-2">{{ $product->description ?? 'No description available' }}</p>
                            <p class="text-gray-400 text-xs">Category: {{ $product->category->name ?? 'Uncategorized' }}</p>
                            <p class="text-gray-400 text-xs">SKU: {{ $product->sku }}</p>
                        </div>

                        <!-- Pricing and Stock -->
                        <div class="mb-4">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    @if($product->sale_price)
                                        <span class="text-gradient font-bold text-lg">LKR {{ number_format($product->sale_price, 2) }}</span>
                                        <span class="text-gray-400 line-through text-sm ml-2">LKR {{ number_format($product->price, 2) }}</span>
                                    @else
                                        <span class="text-gradient font-bold text-lg">LKR {{ number_format($product->price, 2) }}</span>
                                    @endif
                                </div>
                                <div class="text-right">
                                    <p class="text-white text-sm">Stock: {{ $product->stock_quantity }}</p>
                                    @if($product->stock_quantity <= 5)
                                        <p class="text-red-400 text-xs">Low Stock!</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Status Badges -->
                        <div class="mb-4 flex space-x-2">
                            @if($product->is_active)
                                <span class="bg-green-500 bg-opacity-20 text-green-300 px-2 py-1 rounded-full text-xs">Active</span>
                            @else
                                <span class="bg-red-500 bg-opacity-20 text-red-300 px-2 py-1 rounded-full text-xs">Inactive</span>
                            @endif
                            
                            @if($product->is_featured)
                                <span class="bg-yellow-500 bg-opacity-20 text-yellow-300 px-2 py-1 rounded-full text-xs">Featured</span>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex space-x-2">
                            <a href="{{ route('supplier.products.edit', $product) }}" 
                               class="flex-1 bg-blue-500 bg-opacity-20 hover:bg-opacity-30 text-blue-300 hover:text-blue-200 px-4 py-2 rounded-lg text-center text-sm transition duration-200">
                                Edit
                            </a>
                            <button onclick="confirmDelete({{ $product->id }}, '{{ $product->name }}')"
                                    class="flex-1 bg-red-500 bg-opacity-20 hover:bg-opacity-30 text-red-300 hover:text-red-200 px-4 py-2 rounded-lg text-sm transition duration-200">
                                Delete
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="glass-effect rounded-2xl p-12 text-center">
                <div class="text-6xl mb-6">🌸</div>
                <h3 class="text-2xl font-bold text-white mb-4">No Products Yet</h3>
                <p class="text-gray-300 mb-8">Start building your flower catalog by adding your first product.</p>
                <a href="{{ route('supplier.products.create') }}" 
                   class="inline-flex items-center space-x-2 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-8 py-3 rounded-xl transition duration-200">
                    <span>+</span>
                    <span>Add Your First Product</span>
                </a>
            </div>
        @endif
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="glass-effect rounded-2xl p-8 max-w-md mx-4">
            <div class="text-center">
                <div class="text-red-400 text-4xl mb-4">⚠️</div>
                <h3 class="text-xl font-bold text-white mb-4">Delete Product</h3>
                <p class="text-gray-300 mb-6">Are you sure you want to delete "<span id="productName"></span>"? This action cannot be undone.</p>
                <div class="flex space-x-4">
                    <button onclick="closeDeleteModal()" 
                            class="flex-1 bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition duration-200">
                        Cancel
                    </button>
                    <form id="deleteForm" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition duration-200">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(productId, productName) {
            document.getElementById('productName').textContent = productName;
            document.getElementById('deleteForm').action = `/supplier/products/${productId}`;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
        }

        // Close modal when clicking outside
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
    </script>
</body>
</html>
