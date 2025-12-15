<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Bloom Future - Premium Flowers Delivered</title>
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
        
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        
        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .pulse-border {
            animation: pulse-border 2s infinite;
        }
        
        @keyframes pulse-border {
            0%, 100% { border-color: rgba(139, 69, 19, 0.5); }
            50% { border-color: rgba(139, 69, 19, 1); }
        }
        
        .text-gradient {
            background: linear-gradient(135deg, #ff6b6b, #4ecdc4, #45b7d1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900">
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 glass-effect">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="text-2xl font-bold text-white">
                    <span class="text-gradient">Bloom</span> Future
                </div>
                <div class="hidden md:flex space-x-8 text-white">
                    <a href="#home" class="hover:text-pink-300 transition-colors">Home</a>
                    <a href="#decorations" class="hover:text-pink-300 transition-colors">Decorations</a>
                    <a href="#products" class="hover:text-pink-300 transition-colors">Bouquets</a>
                    <a href="#services" class="hover:text-pink-300 transition-colors">Services</a>
                    <a href="#about" class="hover:text-pink-300 transition-colors">About</a>
                    <a href="#contact" class="hover:text-pink-300 transition-colors">Contact</a>
                </div>
                <div class="hidden md:flex items-center space-x-3">
                    @guest
                        <a href="{{ route('login') }}" class="glass-effect text-white px-5 py-2 rounded-full hover:scale-105 transition-transform border border-white/20">
                            Log in
                        </a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-6 py-2 rounded-full hover:scale-105 transition-transform">
                            Sign up
                        </a>
                    @else
                        @if(auth()->user()->hasRole('admin'))
                            <span class="glass-effect text-yellow-300 px-3 py-1 rounded-full text-sm border border-yellow-400/30">
                                👑 Admin
                            </span>
                            <a href="{{ route('admin.dashboard') }}" class="glass-effect text-white px-5 py-2 rounded-full hover:scale-105 transition-transform border border-white/20">
                                Admin Panel
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="glass-effect text-white px-5 py-2 rounded-full hover:scale-105 transition-transform border border-white/20">
                                Dashboard
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-6 py-2 rounded-full hover:scale-105 transition-transform">
                                Logout
                            </button>
                        </form>
                    @endguest
                </div>
                <!-- Mobile auth buttons -->
                <div class="md:hidden flex items-center space-x-2">
                    @guest
                        <a href="{{ route('login') }}" class="glass-effect text-white px-4 py-2 rounded-full text-sm border border-white/20">Log in</a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-4 py-2 rounded-full text-sm">Sign up</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="glass-effect text-white px-4 py-2 rounded-full text-sm border border-white/20">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-4 py-2 rounded-full text-sm">Logout</button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center justify-center relative overflow-hidden pt-20">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1563241527-3004b7be0ffd?w=1200&h=800&fit=crop" 
                 alt="Beautiful flowers" 
                 class="w-full h-full object-cover opacity-20">
        </div>
        
        <div class="relative z-10 text-center max-w-4xl mx-auto px-6">
            <h1 class="text-6xl md:text-8xl font-bold text-white mb-6 floating-animation">
                Welcome to the
                <span class="text-gradient block">Future of Flowers</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-200 mb-8 leading-relaxed">
                Experience premium floral arrangements delivered with cutting-edge technology
                and sustainable practices across Sri Lanka
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-8 py-4 rounded-full text-lg font-semibold hover:scale-105 transition-transform shadow-lg">
                    Shop Collections
                </button>
                <button class="glass-effect text-white px-8 py-4 rounded-full text-lg font-semibold hover:scale-105 transition-transform">
                    Virtual Consultation
                </button>
            </div>
        </div>
    </section>

    <!-- Event Decorations -->
    <section id="decorations" class="py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-10">
                <h2 class="text-5xl font-bold text-white mb-4">
                    <span class="text-gradient">Event</span> Decorations
                </h2>
                <p class="text-xl text-gray-300">Stage, aisle, corporate, and venue styling</p>
            </div>

            <!-- Search Bar -->
            <div class="max-w-3xl mx-auto mb-12">
                <div class="relative">
                    <input id="decorSearch" type="text" placeholder="Search stage decor, arches, centerpieces..." class="w-full rounded-full glass-effect text-white placeholder-gray-300 border border-white/20 px-6 py-4 pr-12 focus:ring-2 focus:ring-pink-500 focus:outline-none">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-white/80">🔎</span>
                </div>
            </div>

            <div id="decorGrid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($categories as $category)
                    <!-- Event Decoration Category: {{ $category->name }} -->
                    <div class="decor-card glass-effect rounded-3xl p-6 hover-lift group" data-name="{{ $category->name }} {{ $category->slug }}">
                        <div class="overflow-hidden rounded-2xl mb-6">
                            @if($category->image)
                                <!-- Use uploaded category image -->
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" 
                                     class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <!-- Fallback to default images based on category type -->
                                @php
                                    $categoryImages = [
                                        'wedding' => 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=600&h=450&fit=crop',
                                        'birthday' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=600&h=450&fit=crop',
                                        'corporate' => 'https://images.unsplash.com/photo-1503428593586-e225b39bddfe?w=600&h=450&fit=crop',
                                        'anniversary' => 'https://images.unsplash.com/photo-1478146896981-b80fe463b330?w=600&h=450&fit=crop',
                                        'baby-shower' => 'https://images.unsplash.com/photo-1507133750040-4a8f5702154a?w=600&h=450&fit=crop',
                                        'graduation' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=600&h=450&fit=crop',
                                        'holiday' => 'https://images.unsplash.com/photo-1500904156668-758cff89dcff?w=600&h=450&fit=crop',
                                        'engagement' => 'https://images.unsplash.com/photo-1464965911861-746a04b4bca6?w=600&h=450&fit=crop',
                                    ];
                                    
                                    $defaultImage = 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=600&h=450&fit=crop';
                                    $categoryImage = $defaultImage;
                                    
                                    foreach($categoryImages as $key => $image) {
                                        if(str_contains(strtolower($category->slug), $key)) {
                                            $categoryImage = $image;
                                            break;
                                        }
                                    }
                                @endphp
                                <img src="{{ $categoryImage }}" alt="{{ $category->name }}" 
                                     class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                            @endif
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-3">{{ $category->name }}</h3>
                        <p class="text-gray-300 mb-4">{{ Str::limit($category->description ?? 'Beautiful event decorations for your special occasions', 60) }}</p>
                        <div class="flex justify-between items-center">
                            <div class="text-left">
                                <span class="text-sm text-gray-400">{{ $category->products_count }} products available</span>
                                <div class="text-lg font-bold text-gradient">Starting from LKR 5,000</div>
                            </div>
                            @auth
                                @if(auth()->user()->hasRole('admin'))
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-2 rounded-full hover:scale-105 transition-transform text-center">
                                        Edit Category
                                    </a>
                                @else
                                    <button class="btn-view-category bg-gradient-to-r from-pink-500 to-purple-600 text-white px-6 py-2 rounded-full hover:scale-105 transition-transform"
                                            data-category="{{ $category->name }}"
                                            data-slug="{{ $category->slug }}"
                                            onclick="viewCategoryProducts('{{ $category->slug }}'); return false;">
                                        View Products
                                    </button>
                                @endif
                            @else
                                <button class="btn-view-category bg-gradient-to-r from-pink-500 to-purple-600 text-white px-6 py-2 rounded-full hover:scale-105 transition-transform"
                                        data-category="{{ $category->name }}"
                                        data-slug="{{ $category->slug }}"
                                        onclick="viewCategoryProducts('{{ $category->slug }}'); return false;">
                                    View Products
                                </button>
                            @endauth
                        </div>
                    </div>
                @empty
                    <!-- No categories message -->
                    <div class="col-span-full text-center py-12">
                        <div class="text-6xl mb-4">🎉</div>
                        <h3 class="text-2xl font-bold text-white mb-2">No Event Decorations Available</h3>
                        <p class="text-gray-300 mb-4">Check back soon for amazing event decoration categories!</p>
                        @auth
                            @if(auth()->user()->hasRole('admin'))
                                <a href="{{ route('admin.categories') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-6 py-3 rounded-xl transition duration-200">
                                    Add Event Decorations
                                </a>
                            @endif
                        @endauth
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Bouquets -->
    <section id="products" class="py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-10">
                <h2 class="text-5xl font-bold text-white mb-4">
                    <span class="text-gradient">Bouquet</span> Collections
                </h2>
                <p class="text-xl text-gray-300">Handcrafted arrangements for every occasion</p>
            </div>

            <!-- Search Bar -->
            <div class="max-w-3xl mx-auto mb-12">
                <div class="relative">
                    <input id="productSearch" type="text" placeholder="Search bouquets, orchids, lilies..." class="w-full rounded-full glass-effect text-white placeholder-gray-300 border border-white/20 px-6 py-4 pr-12 focus:ring-2 focus:ring-pink-500 focus:outline-none">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-white/80">🔎</span>
                </div>
            </div>

            <div id="productGrid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($products as $product)
                    <!-- Product: {{ $product->name }} -->
                    <div class="product-card glass-effect rounded-3xl p-6 hover-lift group" data-name="{{ $product->name }} {{ $product->category->name ?? '' }}">
                        <div class="overflow-hidden rounded-2xl mb-6">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <!-- Default placeholder image - you can customize this -->
                                <img src="https://images.unsplash.com/photo-1574684891174-df6b02ab38d7?w=600&h=450&fit=crop" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                            @endif
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-3">{{ $product->name }}</h3>
                        <p class="text-gray-300 mb-4">{{ Str::limit($product->description ?? 'Beautiful flower arrangement', 50) }}</p>
                        <div class="mb-2">
                            <span class="text-xs text-gray-400">Category: {{ $product->category->name ?? 'Uncategorized' }}</span>
                            @if($product->supplier)
                                <span class="text-xs text-gray-400 block">By: {{ $product->supplier->name }}</span>
                            @endif
                        </div>
                        <div class="flex justify-between items-center">
                            @if($product->sale_price)
                                <div>
                                    <span class="text-3xl font-bold text-gradient">LKR {{ number_format($product->sale_price, 0) }}</span>
                                    <span class="text-lg text-gray-400 line-through ml-2">LKR {{ number_format($product->price, 0) }}</span>
                                </div>
                            @else
                                <span class="text-3xl font-bold text-gradient">LKR {{ number_format($product->price, 0) }}</span>
                            @endif
                            @auth
                                @if(auth()->user()->hasRole('admin'))
                                    <a href="{{ route('admin.products.edit', $product) }}" class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-2 rounded-full hover:scale-105 transition-transform text-center">
                                        Edit Product
                                    </a>
                                @else
                                    <button class="btn-add-cart bg-gradient-to-r from-pink-500 to-purple-600 text-white px-6 py-2 rounded-full hover:scale-105 transition-transform"
                                            data-id="{{ $product->id }}"
                                            data-name="{{ $product->name }}"
                                            data-price="{{ $product->sale_price ?? $product->price }}"
                                            data-image="{{ $product->image ? asset('storage/' . $product->image) : 'https://images.unsplash.com/photo-1574684891174-df6b02ab38d7?w=600&h=450&fit=crop' }}">
                                        Add to Cart
                                    </button>
                                @endif
                            @else
                                <button class="btn-add-cart bg-gradient-to-r from-pink-500 to-purple-600 text-white px-6 py-2 rounded-full hover:scale-105 transition-transform"
                                        data-id="{{ $product->id }}"
                                        data-name="{{ $product->name }}"
                                        data-price="{{ $product->sale_price ?? $product->price }}"
                                        data-image="{{ $product->image ? asset('storage/' . $product->image) : 'https://images.unsplash.com/photo-1574684891174-df6b02ab38d7?w=600&h=450&fit=crop' }}">
                                    Add to Cart
                                </button>
                            @endauth
                        </div>
                        <div class="mt-2 text-right">
                            <span class="text-xs text-gray-400">Stock: {{ $product->stock_quantity }}</span>
                        </div>
                    </div>
                @empty
                    <!-- No products message -->
                    <div class="col-span-full text-center py-12">
                        <div class="text-6xl mb-4">🌸</div>
                        <h3 class="text-2xl font-bold text-white mb-2">No Products Available</h3>
                        <p class="text-gray-300 mb-4">Check back soon for beautiful flower arrangements!</p>
                        @auth
                            @if(auth()->user()->hasRole('admin'))
                                <a href="{{ route('admin.dashboard') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-6 py-3 rounded-xl transition duration-200">
                                    Go to Admin Dashboard
                                </a>
                            @endif
                        @endauth
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-5xl font-bold text-white mb-4">
                    <span class="text-gradient">Future-Forward</span> Services
                </h2>
                <p class="text-xl text-gray-300">Technology meets nature in perfect harmony</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="glass-effect rounded-2xl p-6 text-center hover-lift">
                    <div class="w-16 h-16 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <span class="text-2xl">🚁</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Drone Delivery</h3>
                    <p class="text-gray-300">Same-day delivery via eco-friendly drones across Colombo</p>
                </div>

                <div class="glass-effect rounded-2xl p-6 text-center hover-lift">
                    <div class="w-16 h-16 bg-gradient-to-r from-green-400 to-blue-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <span class="text-2xl">🔬</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Smart Preservation</h3>
                    <p class="text-gray-300">AI-powered preservation technology for longer-lasting blooms</p>
                </div>

                <div class="glass-effect rounded-2xl p-6 text-center hover-lift">
                    <div class="w-16 h-16 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <span class="text-2xl">📱</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">AR Previews</h3>
                    <p class="text-gray-300">See how arrangements look in your space with AR technology</p>
                </div>

                <div class="glass-effect rounded-2xl p-6 text-center hover-lift">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-400 to-pink-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <span class="text-2xl">🌱</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Eco-Tracking</h3>
                    <p class="text-gray-300">Blockchain-verified sustainable sourcing and carbon neutrality</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=600&h=400&fit=crop" 
                         alt="Modern flower shop" 
                         class="rounded-3xl shadow-2xl hover-lift">
                </div>
                <div class="space-y-6">
                    <h2 class="text-5xl font-bold text-white">
                        Where <span class="text-gradient">Nature</span><br>
                        Meets Innovation
                    </h2>
                    <p class="text-xl text-gray-300 leading-relaxed">
                        Bloom Future revolutionizes the floral industry by combining traditional craftsmanship 
                        with cutting-edge technology. Based in the heart of Sri Lanka, we source the finest 
                        flowers from local gardens and international growers.
                    </p>
                    <p class="text-lg text-gray-400">
                        Our sustainable practices and smart delivery systems ensure your flowers arrive fresh 
                        while minimizing environmental impact. Experience the future of floral arrangements today.
                    </p>
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div class="glass-effect rounded-xl p-4">
                            <div class="text-3xl font-bold text-gradient">500+</div>
                            <div class="text-sm text-gray-300">Happy Customers</div>
                        </div>
                        <div class="glass-effect rounded-xl p-4">
                            <div class="text-3xl font-bold text-gradient">98%</div>
                            <div class="text-sm text-gray-300">On-Time Delivery</div>
                        </div>
                        <div class="glass-effect rounded-xl p-4">
                            <div class="text-3xl font-bold text-gradient">24/7</div>
                            <div class="text-sm text-gray-300">Support</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 px-6">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-5xl font-bold text-white mb-4">
                    Get in <span class="text-gradient">Touch</span>
                </h2>
                <p class="text-xl text-gray-300">Ready to experience the future of flowers?</p>
            </div>

            <div class="glass-effect rounded-3xl p-8">
                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-2xl font-bold text-white mb-6">Contact Information</h3>
                        <div class="space-y-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full flex items-center justify-center">
                                    📍
                                </div>
                                <div>
                                    <div class="text-white font-semibold">Visit Our Store</div>
                                    <div class="text-gray-300">123 Galle Road, Colombo 03, Sri Lanka</div>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-green-400 to-blue-500 rounded-full flex items-center justify-center">
                                    📞
                                </div>
                                <div>
                                    <div class="text-white font-semibold">Call Us</div>
                                    <div class="text-gray-300">+94 11 234 5678</div>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full flex items-center justify-center">
                                    ✉️
                                </div>
                                <div>
                                    <div class="text-white font-semibold">Email Us</div>
                                    <div class="text-gray-300">hello@bloomfuture.lk</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <form class="space-y-4">
                            <div>
                                <input type="text" placeholder="Your Name" 
                                       class="w-full p-4 rounded-xl glass-effect text-white placeholder-gray-400 border-0 focus:ring-2 focus:ring-pink-500">
                            </div>
                            <div>
                                <input type="email" placeholder="Your Email" 
                                       class="w-full p-4 rounded-xl glass-effect text-white placeholder-gray-400 border-0 focus:ring-2 focus:ring-pink-500">
                            </div>
                            <div>
                                <textarea placeholder="Your Message" rows="4" 
                                          class="w-full p-4 rounded-xl glass-effect text-white placeholder-gray-400 border-0 focus:ring-2 focus:ring-pink-500 resize-none"></textarea>
                            </div>
                            <button type="submit" 
                                    class="w-full bg-gradient-to-r from-pink-500 to-purple-600 text-white py-4 rounded-xl font-semibold hover:scale-105 transition-transform">
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 px-6 border-t border-gray-800">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="text-2xl font-bold text-white mb-4">
                        <span class="text-gradient">Bloom</span> Future
                    </div>
                    <p class="text-gray-400">
                        The future of floral arrangements, delivered today.
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#home" class="hover:text-pink-300 transition-colors">Dashboard</a></li>
                        <li><a href="#products" class="hover:text-pink-300 transition-colors">Products</a></li>
                        <li><a href="#services" class="hover:text-pink-300 transition-colors">Services</a></li>
                        <li><a href="#about" class="hover:text-pink-300 transition-colors">About</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Services</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li>Drone Delivery</li>
                        <li>Event Planning</li>
                        <li>Corporate Arrangements</li>
                        <li>Wedding Packages</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Connect</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full flex items-center justify-center hover:scale-110 transition-transform">
                            📘
                        </a>
                        <a href="#" class="w-10 h-10 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full flex items-center justify-center hover:scale-110 transition-transform">
                            📷
                        </a>
                        <a href="#" class="w-10 h-10 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full flex items-center justify-center hover:scale-110 transition-transform">
                            🐦
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 Bloom Future. All rights reserved. Made with 💜 in Sri Lanka</p>
            </div>
        </div>
    </footer>

    <!-- Toast Notification -->
    <div id="toast" class="fixed top-4 right-4 z-[9999] hidden">
        <div class="glass-effect border border-white/20 text-white px-5 py-3 rounded-xl shadow-lg flex items-center gap-3">
            <span id="toastIcon">✅</span>
            <span id="toastMsg">Added to cart</span>
        </div>
    </div>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Product search filter
        const productSearch = document.getElementById('productSearch');
        if (productSearch) {
            const productCards = Array.from(document.querySelectorAll('#productGrid .product-card'));
            productSearch.addEventListener('input', (e) => {
                const q = e.target.value.toLowerCase().trim();
                productCards.forEach(card => {
                    const tag = (card.dataset.name || '') + ' ' + (card.querySelector('h3')?.textContent || '');
                    const match = tag.toLowerCase().includes(q);
                    card.classList.toggle('hidden', !match);
                });
            });
        }

        // Decorations search filter
        const decorSearch = document.getElementById('decorSearch');
        if (decorSearch) {
            const decorCards = Array.from(document.querySelectorAll('#decorGrid .decor-card'));
            decorSearch.addEventListener('input', (e) => {
                const q = e.target.value.toLowerCase().trim();
                decorCards.forEach(card => {
                    const tag = (card.dataset.name || '') + ' ' + (card.querySelector('h3')?.textContent || '');
                    const match = tag.toLowerCase().includes(q);
                    card.classList.toggle('hidden', !match);
                });
            });
        }

        // CSRF token helper
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Toast notification
        function showToast(message, type = 'info') {
            // Check if toast container exists, if not create it
            let toastContainer = document.getElementById('toast-container');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.id = 'toast-container';
                toastContainer.className = 'fixed bottom-6 right-6 space-y-2 z-50';
                document.body.appendChild(toastContainer);
            }
            
            // Create toast element
            const toast = document.createElement('div');
            toast.className = `px-6 py-3 rounded-lg shadow-lg text-white flex items-center ${
                type === 'error' ? 'bg-red-500' : 
                type === 'success' ? 'bg-green-500' : 'bg-blue-500'
            }`;
            
            // Add icon based on type
            let icon = '';
            if (type === 'success') {
                icon = '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
            } else if (type === 'error') {
                icon = '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';
            } else {
                icon = '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
            }
            
            toast.innerHTML = `${icon}${message}`;
            
            // Add to container
            toastContainer.appendChild(toast);
            
            // Animate in
            setTimeout(() => {
                toast.style.opacity = '1';
                toast.style.transform = 'translateX(0)';
            }, 10);
            
            // Remove toast after 3 seconds
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(100%)';
                toast.style.transition = 'all 0.3s';
                
                // Remove from DOM after animation
                setTimeout(() => {
                    toast.remove();
                    // Remove container if no more toasts
                    if (toastContainer && toastContainer.children.length === 0) {
                        toastContainer.remove();
                    }
                }, 300);
            }, 3000);
        }

        // Add to Cart buttons
        document.querySelectorAll('.btn-add-cart').forEach(btn => {
            btn.addEventListener('click', async () => {
                // Disable button to prevent multiple clicks
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Adding...';
                
                const payload = {
                    id: 'product-' + Math.random().toString(36).substr(2, 9), // Generate unique ID
                    name: btn.dataset.name || 'Product',
                    price: parseFloat(btn.dataset.price) || 0,
                    image: btn.dataset.image || 'https://via.placeholder.com/150',
                    quantity: 1
                };
                
                try {
                    const response = await fetch('{{ route("cart.add") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify(payload)
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        // Update cart count in the UI
                        updateCartCount(data.count || 0);
                        showToast(`${payload.name} added to cart`, 'success');
                    } else {
                        showToast(data.message || 'Could not add to cart', 'error');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showToast('An error occurred. Please try again.', 'error');
                } finally {
                    // Re-enable button
                    btn.disabled = false;
                    btn.innerHTML = 'Add to Cart';
                }
            });
        });
        
        // Function to update cart count in the UI
        function updateCartCount(count) {
            const cartCountElements = document.querySelectorAll('.cart-count');
            cartCountElements.forEach(el => {
                el.textContent = count;
                el.style.display = count > 0 ? 'flex' : 'none';
            });
        }

        // Book Now buttons
        document.querySelectorAll('.btn-book-now').forEach(btn => {
            btn.addEventListener('click', async () => {
                const payload = {
                    name: btn.dataset.name,
                    price: btn.dataset.price,
                    image: btn.dataset.image,
                };
                try {
                    const res = await fetch('{{ route('booking.add') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });
                    const data = await res.json();
                    if (data?.ok) {
                        showToast(`${payload.name} request received`, '📅');
                    } else {
                        showToast('Could not submit request', '⚠️');
                    }
                } catch (e) {
                    showToast('Network error', '⚠️');
                }
            });
        });

        // Add scroll effect to navigation
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 100) {
                nav.style.background = 'rgba(0, 0, 0, 0.8)';
            } else {
                nav.style.background = 'rgba(255, 255, 255, 0.1)';
            }
        });

        // Add intersection observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all sections for animation
        document.querySelectorAll('section').forEach(section => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(50px)';
            section.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
            observer.observe(section);
        });

        // Initialize first section
        document.querySelector('#home').style.opacity = '1';
        document.querySelector('#home').style.transform = 'translateY(0)';

        // Function to view category products - make it global
        window.viewCategoryProducts = function(categorySlug) {
            console.log('viewCategoryProducts called with:', categorySlug);
            
            // Scroll to products section and filter by category
            const productsSection = document.querySelector('#products');
            const productCards = document.querySelectorAll('.product-card');
            
            console.log('Products section found:', !!productsSection);
            console.log('Product cards found:', productCards.length);
            
            if (!productsSection) {
                console.error('Products section not found');
                return;
            }
            
            // Scroll to products section
            productsSection.scrollIntoView({ behavior: 'smooth' });
            
            // Filter products by category after a short delay
            setTimeout(() => {
                let matchedProducts = 0;
                
                productCards.forEach(card => {
                    const cardData = card.getAttribute('data-name');
                    if (!cardData) {
                        console.warn('Product card missing data-name attribute:', card);
                        return;
                    }
                    
                    const cardDataLower = cardData.toLowerCase();
                    
                    // Create multiple search terms from the slug
                    const searchTerms = [
                        categorySlug.toLowerCase(),
                        categorySlug.replace('-', ' ').toLowerCase(),
                        categorySlug.replace('-decorations', '').toLowerCase(),
                        categorySlug.replace('-party-decorations', '').toLowerCase(),
                        categorySlug.replace('-event-decorations', '').toLowerCase()
                    ];
                    
                    // Also try individual words
                    const slugWords = categorySlug.split('-');
                    slugWords.forEach(word => {
                        if (word !== 'decorations' && word !== 'party' && word !== 'event') {
                            searchTerms.push(word.toLowerCase());
                        }
                    });
                    
                    console.log('Checking card:', cardDataLower, 'against terms:', searchTerms);
                    
                    // Check if any search term matches
                    const isMatch = searchTerms.some(term => 
                        cardDataLower.includes(term) && term.length > 2 // Avoid matching very short words
                    );
                    
                    if (isMatch) {
                        card.style.display = 'block';
                        card.style.opacity = '1';
                        card.style.transform = 'scale(1.05)';
                        matchedProducts++;
                        setTimeout(() => {
                            card.style.transform = 'scale(1)';
                        }, 200);
                    } else {
                        card.style.opacity = '0.3';
                    }
                });
                
                console.log('Matched products:', matchedProducts);
                
                // Reset filter after 5 seconds
                setTimeout(() => {
                    productCards.forEach(card => {
                        card.style.opacity = '1';
                        card.style.display = 'block';
                    });
                }, 5000);
                
                // Show toast message
                const categoryDisplayName = categorySlug.replace('-', ' ').replace(/\b\w/g, l => l.toUpperCase());
                if (matchedProducts > 0) {
                    showToast(`Showing ${matchedProducts} products for ${categoryDisplayName}`, '🎉');
                } else {
                    showToast(`No products found for ${categoryDisplayName}. Showing all products.`, '⚠️');
                }
            }, 800);
        }

        // Add event listeners to view category buttons as backup
        document.addEventListener('DOMContentLoaded', function() {
            const viewCategoryButtons = document.querySelectorAll('.btn-view-category');
            console.log('Found view category buttons:', viewCategoryButtons.length);
            
            viewCategoryButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const categorySlug = this.getAttribute('data-slug');
                    console.log('Button clicked, category slug:', categorySlug);
                    if (categorySlug && window.viewCategoryProducts) {
                        window.viewCategoryProducts(categorySlug);
                    } else {
                        console.error('Missing category slug or viewCategoryProducts function');
                    }
                });
            });
        });

        // Update decoration search functionality
        document.getElementById('decorSearch').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const decorCards = document.querySelectorAll('.decor-card');
            
            decorCards.forEach(card => {
                const cardName = card.getAttribute('data-name').toLowerCase();
                if (cardName.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>