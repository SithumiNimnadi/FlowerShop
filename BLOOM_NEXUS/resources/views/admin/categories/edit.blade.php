<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event Decoration Category - Bloom Future Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Poppins', sans-serif; }
        .glass-effect { backdrop-filter: blur(16px); background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); }
        .text-gradient { background: linear-gradient(135deg, #ff6b6b, #4ecdc4, #45b7d1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .form-input { background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); color: white; backdrop-filter: blur(10px); }
        .form-input:focus { background: rgba(255, 255, 255, 0.15); border-color: rgba(255, 107, 107, 0.5); outline: none; box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.1); }
        .form-input::placeholder { color: rgba(255, 255, 255, 0.6); }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900">
    <div class="container mx-auto px-6 py-8">
        <!-- Header -->
        <div class="glass-effect rounded-2xl p-6 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">
                        Edit Event <span class="text-gradient">Decoration</span>
                    </h1>
                    <p class="text-gray-300">Update event decoration category information</p>
                </div>
                <a href="{{ route('admin.categories') }}" class="bg-white/10 hover:bg-white/20 text-white px-6 py-3 rounded-xl transition duration-200">
                    ← Back to Event Decorations
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="glass-effect rounded-2xl p-8">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-white font-medium mb-2">Category Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" 
                               class="form-input w-full px-4 py-3 rounded-xl" placeholder="e.g., Garden Party Decorations" required>
                        @error('name')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="slug" class="block text-white font-medium mb-2">URL Slug *</label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug', $category->slug) }}" 
                               class="form-input w-full px-4 py-3 rounded-xl" placeholder="e.g., garden-party-decorations" required>
                        @error('slug')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-400 text-xs mt-1">Used in URLs. Use lowercase letters, numbers, and hyphens only.</p>
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-white font-medium mb-2">Description</label>
                    <textarea id="description" name="description" rows="4" 
                              class="form-input w-full px-4 py-3 rounded-xl" placeholder="Describe this event decoration category...">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="image" class="block text-white font-medium mb-2">Category Image</label>
                    <input type="file" id="image" name="image" accept="image/*"
                           class="form-input w-full px-4 py-3 rounded-xl">
                    @error('image')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-400 text-xs mt-1">Upload a new image to replace the current one. Max size: 2MB. Formats: JPEG, PNG, JPG, GIF</p>
                    
                    @if($category->image)
                        <div class="mt-3">
                            <p class="text-gray-300 text-sm mb-2">Current Image:</p>
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" 
                                 class="w-32 h-32 object-cover rounded-lg border border-gray-600">
                        </div>
                    @endif
                </div>

                <!-- Category Info -->
                <div class="glass-effect rounded-xl p-4">
                    <h3 class="text-white font-medium mb-2">Category Information</h3>
                    <div class="grid md:grid-cols-2 gap-4 text-sm text-gray-300">
                        <p><strong>Created:</strong> {{ $category->created_at->format('M d, Y') }}</p>
                        <p><strong>Last Updated:</strong> {{ $category->updated_at->format('M d, Y') }}</p>
                        <p><strong>Products:</strong> {{ $category->products()->count() }} items</p>
                        <p><strong>Current Status:</strong> {{ $category->is_active ? 'Active' : 'Inactive' }}</p>
                    </div>
                </div>

                <!-- Status Option -->
                <div class="flex items-center space-x-3">
                    <input type="checkbox" id="is_active" name="is_active" value="1" 
                           {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                           class="w-5 h-5 text-pink-500 bg-transparent border-2 border-gray-300 rounded focus:ring-pink-500">
                    <label for="is_active" class="text-white font-medium">Active Category</label>
                    <p class="text-gray-400 text-sm">Only active categories will be available for products and shown on homepage</p>
                </div>

                <div class="flex justify-end space-x-4 pt-6">
                    <a href="{{ route('admin.categories') }}" 
                       class="px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white rounded-xl transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-8 py-3 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white rounded-xl transition duration-200 font-medium">
                        Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Auto-generate slug from name (but allow manual editing)
        document.getElementById('name').addEventListener('input', function(e) {
            const name = e.target.value;
            const slugField = document.getElementById('slug');
            
            // Only auto-generate if slug field is empty or matches the old auto-generated pattern
            if (!slugField.value || slugField.dataset.autoGenerated === 'true') {
                const slug = name.toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '') // Remove special characters
                    .replace(/\s+/g, '-') // Replace spaces with hyphens
                    .replace(/-+/g, '-') // Replace multiple hyphens with single hyphen
                    .trim('-'); // Remove leading/trailing hyphens
                
                slugField.value = slug;
                slugField.dataset.autoGenerated = 'true';
            }
        });

        // Mark slug as manually edited when user types in it
        document.getElementById('slug').addEventListener('input', function(e) {
            e.target.dataset.autoGenerated = 'false';
        });
    </script>
</body>
</html>
