<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Bloom Future</title>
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

        .form-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            backdrop-filter: blur(10px);
        }

        .form-input:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 107, 107, 0.5);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.1);
        }

        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .file-upload-area {
            border: 2px dashed rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .file-upload-area:hover {
            border-color: rgba(255, 107, 107, 0.5);
            background: rgba(255, 107, 107, 0.05);
        }

        .file-upload-area.dragover {
            border-color: #ff6b6b;
            background: rgba(255, 107, 107, 0.1);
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
                        Edit <span class="text-gradient">Product</span>
                    </h1>
                    <p class="text-gray-300">Update your product information</p>
                </div>
                <a href="{{ route('supplier.products') }}" 
                   class="bg-white/10 hover:bg-white/20 text-white px-6 py-3 rounded-xl transition duration-200 flex items-center space-x-2">
                    <span>←</span>
                    <span>Back to Products</span>
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="glass-effect rounded-2xl p-8">
            <form action="{{ route('supplier.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                
                <!-- Basic Information -->
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-white font-medium mb-2">Product Name *</label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $product->name) }}"
                               class="form-input w-full px-4 py-3 rounded-xl" 
                               placeholder="Enter product name"
                               required>
                        @error('name')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category_id" class="block text-white font-medium mb-2">Category *</label>
                        <select id="category_id" 
                                name="category_id" 
                                class="form-input w-full px-4 py-3 rounded-xl"
                                required>
                            <option value="">Select a category</option>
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

                <!-- Description -->
                <div>
                    <label for="description" class="block text-white font-medium mb-2">Description</label>
                    <textarea id="description" 
                              name="description" 
                              rows="4" 
                              class="form-input w-full px-4 py-3 rounded-xl" 
                              placeholder="Enter product description">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Pricing and Stock -->
                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label for="price" class="block text-white font-medium mb-2">Regular Price (LKR) *</label>
                        <input type="number" 
                               id="price" 
                               name="price" 
                               value="{{ old('price', $product->price) }}"
                               step="0.01" 
                               min="0"
                               class="form-input w-full px-4 py-3 rounded-xl" 
                               placeholder="0.00"
                               required>
                        @error('price')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="sale_price" class="block text-white font-medium mb-2">Sale Price (LKR)</label>
                        <input type="number" 
                               id="sale_price" 
                               name="sale_price" 
                               value="{{ old('sale_price', $product->sale_price) }}"
                               step="0.01" 
                               min="0"
                               class="form-input w-full px-4 py-3 rounded-xl" 
                               placeholder="0.00">
                        @error('sale_price')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="stock_quantity" class="block text-white font-medium mb-2">Stock Quantity *</label>
                        <input type="number" 
                               id="stock_quantity" 
                               name="stock_quantity" 
                               value="{{ old('stock_quantity', $product->stock_quantity) }}"
                               min="0"
                               class="form-input w-full px-4 py-3 rounded-xl" 
                               placeholder="0"
                               required>
                        @error('stock_quantity')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Current Main Image -->
                @if($product->image)
                    <div>
                        <label class="block text-white font-medium mb-2">Current Main Image</label>
                        <div class="glass-effect rounded-xl p-4 mb-4">
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 alt="{{ $product->name }}"
                                 class="max-h-48 rounded-lg mx-auto">
                        </div>
                    </div>
                @endif

                <!-- Main Image Upload -->
                <div>
                    <label class="block text-white font-medium mb-2">Update Main Product Image</label>
                    <div class="file-upload-area rounded-xl p-8 text-center">
                        <input type="file" 
                               id="image" 
                               name="image" 
                               accept="image/*"
                               class="hidden">
                        <div class="upload-content">
                            <div class="text-4xl mb-4">📸</div>
                            <p class="text-white mb-2">Click to upload or drag and drop</p>
                            <p class="text-gray-400 text-sm">PNG, JPG, GIF up to 2MB (Leave empty to keep current image)</p>
                        </div>
                        <div class="preview-container hidden mt-4">
                            <img class="preview-image mx-auto max-h-48 rounded-lg" alt="Preview">
                            <button type="button" class="remove-image mt-2 text-red-400 hover:text-red-300">Remove</button>
                        </div>
                    </div>
                    @error('image')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Current Gallery Images -->
                @if($product->gallery && count($product->gallery) > 0)
                    <div>
                        <label class="block text-white font-medium mb-2">Current Gallery Images</label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                            @foreach($product->gallery as $galleryImage)
                                <div class="glass-effect rounded-lg p-2">
                                    <img src="{{ asset('storage/' . $galleryImage) }}" 
                                         alt="Gallery image"
                                         class="w-full h-24 object-cover rounded">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Gallery Images -->
                <div>
                    <label class="block text-white font-medium mb-2">Update Gallery Images</label>
                    <div class="file-upload-area rounded-xl p-8 text-center" id="gallery-upload">
                        <input type="file" 
                               id="gallery" 
                               name="gallery[]" 
                               accept="image/*"
                               multiple
                               class="hidden">
                        <div class="upload-content">
                            <div class="text-4xl mb-4">🖼️</div>
                            <p class="text-white mb-2">Click to upload multiple images</p>
                            <p class="text-gray-400 text-sm">PNG, JPG, GIF up to 2MB each (Leave empty to keep current gallery)</p>
                        </div>
                        <div class="gallery-preview hidden mt-4 grid grid-cols-2 md:grid-cols-4 gap-4"></div>
                    </div>
                    @error('gallery.*')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Product Options -->
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" 
                               id="is_featured" 
                               name="is_featured" 
                               value="1"
                               {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                               class="w-5 h-5 rounded border-gray-300 text-pink-500 focus:ring-pink-500">
                        <label for="is_featured" class="text-white font-medium">Featured Product</label>
                    </div>

                    <div class="flex items-center space-x-3">
                        <input type="checkbox" 
                               id="is_active" 
                               name="is_active" 
                               value="1"
                               {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                               class="w-5 h-5 rounded border-gray-300 text-green-500 focus:ring-green-500">
                        <label for="is_active" class="text-white font-medium">Active Product</label>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="glass-effect rounded-xl p-4">
                    <h3 class="text-white font-medium mb-2">Product Information</h3>
                    <div class="grid md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-400">SKU:</span>
                            <span class="text-white ml-2">{{ $product->sku }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400">Created:</span>
                            <span class="text-white ml-2">{{ $product->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end space-x-4 pt-6">
                    <a href="{{ route('supplier.products') }}" 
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

    <script>
        // Main image upload handling
        document.addEventListener('DOMContentLoaded', function() {
            const imageInput = document.getElementById('image');
            const imageUploadArea = imageInput.closest('.file-upload-area');
            const uploadContent = imageUploadArea.querySelector('.upload-content');
            const previewContainer = imageUploadArea.querySelector('.preview-container');
            const previewImage = previewContainer.querySelector('.preview-image');
            const removeButton = previewContainer.querySelector('.remove-image');

            // Click to upload
            imageUploadArea.addEventListener('click', () => imageInput.click());

            // File selection
            imageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        uploadContent.classList.add('hidden');
                        previewContainer.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Remove image
            removeButton.addEventListener('click', function(e) {
                e.stopPropagation();
                imageInput.value = '';
                uploadContent.classList.remove('hidden');
                previewContainer.classList.add('hidden');
            });

            // Drag and drop
            imageUploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('dragover');
            });

            imageUploadArea.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
            });

            imageUploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    imageInput.files = files;
                    imageInput.dispatchEvent(new Event('change'));
                }
            });

            // Gallery upload handling
            const galleryInput = document.getElementById('gallery');
            const galleryUploadArea = document.getElementById('gallery-upload');
            const galleryUploadContent = galleryUploadArea.querySelector('.upload-content');
            const galleryPreview = galleryUploadArea.querySelector('.gallery-preview');

            galleryUploadArea.addEventListener('click', () => galleryInput.click());

            galleryInput.addEventListener('change', function(e) {
                const files = Array.from(e.target.files);
                if (files.length > 0) {
                    galleryPreview.innerHTML = '';
                    files.forEach((file, index) => {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const div = document.createElement('div');
                            div.className = 'relative';
                            div.innerHTML = `
                                <img src="${e.target.result}" class="w-full h-24 object-cover rounded-lg">
                                <button type="button" class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 text-xs" onclick="removeGalleryImage(${index})">×</button>
                            `;
                            galleryPreview.appendChild(div);
                        };
                        reader.readAsDataURL(file);
                    });
                    galleryUploadContent.classList.add('hidden');
                    galleryPreview.classList.remove('hidden');
                }
            });

            // Gallery drag and drop
            galleryUploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('dragover');
            });

            galleryUploadArea.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
            });

            galleryUploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    galleryInput.files = files;
                    galleryInput.dispatchEvent(new Event('change'));
                }
            });
        });

        function removeGalleryImage(index) {
            const galleryInput = document.getElementById('gallery');
            const galleryPreview = document.querySelector('.gallery-preview');
            const galleryUploadContent = document.querySelector('#gallery-upload .upload-content');
            
            galleryInput.value = '';
            galleryPreview.innerHTML = '';
            galleryUploadContent.classList.remove('hidden');
            galleryPreview.classList.add('hidden');
        }
    </script>
</body>
</html>
