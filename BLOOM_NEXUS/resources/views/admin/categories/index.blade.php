<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Management - Bloom Future Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Poppins', sans-serif; }
        .glass-effect { backdrop-filter: blur(16px); background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); }
        .text-gradient { background: linear-gradient(135deg, #ff6b6b, #4ecdc4, #45b7d1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900">
    <div class="container mx-auto px-6 py-8">
        <!-- Header -->
        <div class="glass-effect rounded-2xl p-6 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">
                        Event <span class="text-gradient">Decorations</span>
                    </h1>
                    <p class="text-gray-300">Manage event decoration categories</p>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.dashboard') }}" class="bg-white/10 hover:bg-white/20 text-white px-6 py-3 rounded-xl transition duration-200">
                        ← Dashboard
                    </a>
                    <a href="{{ route('admin.categories.create') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-6 py-3 rounded-xl transition duration-200">
                        + Add Category
                    </a>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="glass-effect rounded-xl p-4 mb-6 border-l-4 border-green-500">
                <div class="flex items-center">
                    <div class="text-green-400 mr-3">✓</div>
                    <p class="text-white">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="glass-effect rounded-xl p-4 mb-6 border-l-4 border-red-500">
                <div class="flex items-center">
                    <div class="text-red-400 mr-3">✗</div>
                    <p class="text-white">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Categories Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($categories as $category)
                <div class="glass-effect rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" 
                                 class="w-12 h-12 object-cover rounded-full border-2 border-pink-500">
                        @else
                            <div class="w-12 h-12 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full flex items-center justify-center">
                                🎉
                            </div>
                        @endif
                        <div class="flex space-x-1">
                            @if($category->is_active)
                                <span class="bg-green-500 bg-opacity-20 text-green-300 px-2 py-1 rounded-full text-xs">Active</span>
                            @else
                                <span class="bg-red-500 bg-opacity-20 text-red-300 px-2 py-1 rounded-full text-xs">Inactive</span>
                            @endif
                        </div>
                    </div>

                    <h3 class="text-white font-bold text-lg mb-2">{{ $category->name }}</h3>
                    <p class="text-gray-300 text-sm mb-3">{{ Str::limit($category->description ?? 'No description', 100) }}</p>
                    
                    <div class="text-xs text-gray-400 mb-4">
                        <p>Slug: {{ $category->slug }}</p>
                        <p>Products: {{ $category->products_count }}</p>
                        <p>Created: {{ $category->created_at->format('M d, Y') }}</p>
                    </div>

                    <div class="flex space-x-2">
                        <a href="{{ route('admin.categories.edit', $category) }}" 
                           class="flex-1 bg-blue-500 bg-opacity-20 hover:bg-opacity-30 text-blue-300 hover:text-blue-200 px-4 py-2 rounded-lg text-center text-sm transition duration-200">
                            Edit
                        </a>
                        @if($category->products_count == 0)
                            <button onclick="confirmDelete({{ $category->id }}, '{{ $category->name }}')"
                                    class="flex-1 bg-red-500 bg-opacity-20 hover:bg-opacity-30 text-red-300 hover:text-red-200 px-4 py-2 rounded-lg text-sm transition duration-200">
                                Delete
                            </button>
                        @else
                            <span class="flex-1 bg-gray-500 bg-opacity-20 text-gray-400 px-4 py-2 rounded-lg text-center text-sm cursor-not-allowed">
                                Has Products
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full glass-effect rounded-2xl p-12 text-center">
                    <div class="text-6xl mb-6">🎉</div>
                    <h3 class="text-2xl font-bold text-white mb-4">No Event Decorations Found</h3>
                    <p class="text-gray-300 mb-6">No decoration categories have been created yet.</p>
                    <a href="{{ route('admin.categories.create') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-6 py-3 rounded-xl transition duration-200">
                        Create First Decoration Category
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($categories->hasPages())
            <div class="mt-8">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="glass-effect rounded-2xl p-8 max-w-md mx-4">
            <div class="text-center">
                <div class="text-red-400 text-4xl mb-4">⚠️</div>
                <h3 class="text-xl font-bold text-white mb-4">Delete Category</h3>
                <p class="text-gray-300 mb-6">Are you sure you want to delete "<span id="categoryName"></span>"? This action cannot be undone.</p>
                <div class="flex space-x-4">
                    <button onclick="closeDeleteModal()" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition duration-200">
                        Cancel
                    </button>
                    <form id="deleteForm" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition duration-200">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(categoryId, categoryName) {
            document.getElementById('categoryName').textContent = categoryName;
            document.getElementById('deleteForm').action = `/admin/categories/${categoryId}`;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
        }

        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });
    </script>
</body>
</html>
