@extends('dashboards.customer-base')

@section('content')
<div class="space-y-8">
    <!-- Welcome Banner -->
    <div class="glass-effect rounded-2xl p-6 md:p-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Welcome back, {{ auth()->user()->name }}! 👋</h1>
                <p class="text-gray-300 mt-2">Here's what's happening with your flower orders and purchases.</p>
            </div>
            <div class="mt-4 md:mt-0">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" class="bg-white/10 border-0 text-white placeholder-gray-400 rounded-full pl-10 pr-4 py-2 w-full md:w-64 focus:ring-2 focus:ring-pink-500 focus:outline-none" placeholder="Search flowers, orders...">
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Active Orders -->
        <div class="glass-effect rounded-xl p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-300">Active Orders</p>
                    <p class="text-2xl font-bold text-white mt-1">{{ $activeOrdersCount }}</p>
                </div>
                <div class="p-3 rounded-full bg-pink-500/20 text-pink-400">
                    <i class="fas fa-box-open text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="h-2 bg-gray-700 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-pink-500 to-purple-600 rounded-full" style="width: {{ min(100, max(5, $activeOrdersCount * 20)) }}%"></div>
                </div>
                <p class="text-xs text-gray-400 mt-2">{{ $activeOrdersCount }} active {{ $activeOrdersCount === 1 ? 'order' : 'orders' }}</p>
            </div>
        </div>

        <!-- Bloom Points -->
        <div class="glass-effect rounded-xl p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-300">Bloom Points</p>
                    <p class="text-2xl font-bold text-white mt-1">{{ number_format($bloomPoints) }}</p>
                </div>
                <div class="p-3 rounded-full bg-yellow-500/20 text-yellow-400">
                    <i class="fas fa-star text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="h-2 bg-gray-700 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-yellow-500 to-amber-500 rounded-full" style="width: 42%"></div>
                </div>
                <p class="text-xs text-gray-400 mt-2">{{ max(0, 250 - ($bloomPoints % 250)) }} more points to next tier</p>
            </div>
        </div>

        <!-- Upcoming Deliveries -->
        <div class="glass-effect rounded-xl p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-300">Next Delivery</p>
                    @if($nextDelivery)
                        <p class="text-2xl font-bold text-white mt-1">{{ optional($nextDelivery->created_at)->format('M d, Y') }}</p>
                    @else
                        <p class="text-2xl font-bold text-white mt-1">No upcoming deliveries</p>
                    @endif
                </div>
                <div class="p-3 rounded-full bg-blue-500/20 text-blue-400">
                    <i class="fas fa-truck text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                @if($nextDelivery)
                    <p class="text-sm text-gray-300">Order #{{ $nextDelivery->order_number }} • {{ strtoupper($nextDelivery->status->value) }}</p>
                    <p class="text-xs text-blue-400 mt-1">Placed {{ optional($nextDelivery->created_at)->diffForHumans() }}</p>
                @else
                    <p class="text-sm text-gray-400">We will show your next delivery here.</p>
                @endif
            </div>
        </div>

        <!-- Total Spent -->
        <div class="glass-effect rounded-xl p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-300">Total Spent</p>
                    <p class="text-2xl font-bold text-white mt-1">LKR {{ number_format($totalSpent ?? 0) }}</p>
                </div>
                <div class="p-3 rounded-full bg-green-500/20 text-green-400">
                    <i class="fas fa-wallet text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="h-2 bg-gray-700 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-green-500 to-emerald-500 rounded-full" style="width: 65%"></div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Lifetime purchases</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Orders -->
        <div class="lg:col-span-2">
            <div class="glass-effect rounded-2xl p-6 h-full">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-semibold text-white">Recent Orders</h2>
                    <a href="{{ route('customer.orders') }}" class="text-sm text-pink-400 hover:text-pink-300 transition-colors">View All</a>
                </div>
                
                <div class="space-y-4">
                    @forelse($recentOrders as $order)
                        <div class="bg-white/5 rounded-xl p-4 hover:bg-white/10 transition-colors">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="w-16 h-16 bg-gradient-to-br from-pink-500 to-purple-600 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-box-open text-2xl text-white"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-medium text-white">{{ $order->items_summary ?? ('Order #' . ($order->order_number ?? $order->id)) }}</h3>
                                        <p class="text-sm text-gray-400">Order #{{ $order->order_number ?? $order->id }}</p>
                                        <div class="flex items-center mt-1">
                                            <span class="px-2 py-0.5 text-xs rounded-full {{ $order->status_badge_class ?? '' }}">{{ $order->status_label ?? strtoupper((string)$order->status) }}</span>
                                            <span class="ml-2 text-xs text-gray-400">Placed on {{ optional($order->created_at)->format('M d, Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-white">Rs {{ number_format((float)($order->total ?? 0), 2) }}</p>
                                    <a href="#" class="mt-2 inline-block text-xs text-pink-400 hover:text-pink-300">View</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-sm text-gray-400">No recent orders yet.</div>
                    @endforelse
                </div>
                
                <div class="mt-6 text-center">
                    <a href="{{ route('customer.orders') }}" class="inline-flex items-center text-sm text-pink-400 hover:text-pink-300">
                        View all orders <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div>
            <div class="glass-effect rounded-2xl p-6 h-full">
                <h2 class="text-xl font-semibold text-white mb-6">Quick Actions</h2>
                
                <div class="space-y-3">
                    <a href="{{ route('shop') }}" class="flex items-center p-4 bg-gradient-to-r from-pink-500/10 to-purple-600/10 border border-pink-500/30 rounded-xl hover:border-pink-500/50 transition-colors">
                        <div class="w-10 h-10 rounded-full bg-pink-500/20 flex items-center justify-center mr-4">
                            <i class="fas fa-shopping-cart text-pink-400"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-white">Shop New Arrivals</h3>
                            <p class="text-xs text-gray-400">Discover our latest flower collections</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('customer.profile') }}" class="flex items-center p-4 bg-gradient-to-r from-blue-500/10 to-indigo-600/10 border border-blue-500/30 rounded-xl hover:border-blue-500/50 transition-colors">
                        <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center mr-4">
                            <i class="fas fa-user text-blue-400"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-white">Update Profile</h3>
                            <p class="text-xs text-gray-400">Manage your account information</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('cart.view') }}" class="flex items-center p-4 bg-gradient-to-r from-purple-500/10 to-indigo-600/10 border border-purple-500/30 rounded-xl hover:border-purple-500/50 transition-colors">
                        <div class="w-10 h-10 rounded-full bg-purple-500/20 flex items-center justify-center mr-4">
                            <i class="fas fa-shopping-cart text-purple-400"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-white">View Cart</h3>
                            <p class="text-xs text-gray-400">Review items in your cart</p>
                        </div>
                    </a>
                </div>
                
                <div class="mt-6 bg-gradient-to-r from-pink-500/10 to-purple-600/10 border border-pink-500/30 rounded-xl p-4">
                    <h3 class="font-medium text-white">Need help?</h3>
                    <p class="text-sm text-gray-400 mt-1">Our customer support team is here to assist you with any questions.</p>
                    <button class="mt-3 w-full bg-gradient-to-r from-pink-500 to-purple-600 text-white py-2 rounded-lg font-medium hover:opacity-90 transition-opacity">
                        Contact Support
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recommended For You -->
    <div class="glass-effect rounded-2xl p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-white">Recommended For You</h2>
            <a href="{{ route('shop') }}" class="text-sm text-pink-400 hover:text-pink-300 transition-colors">View All</a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($recommendedProducts as $product)
                <div class="bg-white/5 rounded-xl overflow-hidden hover-lift">
                    <div class="relative">
                        <img src="{{ $product->image_url ?? $product->image ?? 'https://images.unsplash.com/photo-1494972308805-463bc619d34e?auto=format&fit=crop&w=1473&q=80' }}" 
                             alt="{{ $product->name ?? 'Product' }}" 
                             class="w-full h-48 object-cover">
                        <button class="absolute top-3 right-3 w-8 h-8 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-white/30 transition-colors">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    <div class="p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-medium text-white">{{ $product->name ?? 'Product' }}</h3>
                                @if(!empty($product->subtitle))
                                    <p class="text-sm text-gray-400">{{ $product->subtitle }}</p>
                                @endif
                            </div>
                            <div class="text-right">
                                <p class="text-pink-400 font-semibold">Rs {{ number_format((float)($product->current_price ?? $product->price ?? 0), 2) }}</p>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="fas fa-star text-yellow-400 text-xs"></i>
                                <span class="text-xs text-white ml-1">4.8</span>
                                <span class="text-xs text-gray-400 ml-1">(—)</span>
                            </div>
                            <button class="btn-add-cart text-xs bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 rounded-lg transition-colors"
                                    data-name="{{ $product->name ?? 'Product' }}"
                                    data-price="{{ (float)($product->current_price ?? $product->price ?? 0) }}"
                                    data-image="{{ $product->image_url ?? $product->image ?? '' }}">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-sm text-gray-400">No product recommendations available.</div>
            @endforelse
        </div>
    </div>
    
    <!-- Special Offers -->
    <div class="glass-effect rounded-2xl p-6 overflow-hidden">
        <div class="relative h-64 rounded-xl overflow-hidden">
            <img src="https://images.unsplash.com/photo-1498557850523-fd3d118b962e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" 
                 alt="Special Offer" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-transparent"></div>
            <div class="absolute inset-0 flex flex-col justify-center p-12 text-white max-w-2xl">
                <span class="text-pink-400 font-medium mb-2">SPECIAL OFFER</span>
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Get 15% Off Your Next Order</h2>
                <p class="text-gray-300 mb-6">Discover our beautiful collection of fresh flowers and event decorations with exclusive discounts.</p>
                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('shop') }}" class="bg-pink-500 hover:bg-pink-600 text-white font-medium py-3 px-6 rounded-lg transition-colors text-center">
                        Shop Now
                    </a>
                    <a href="{{ route('shop') }}" class="border-2 border-white/20 hover:border-white/40 text-white font-medium py-3 px-6 rounded-lg transition-colors text-center">
                        Browse Collection
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recently Viewed -->
    <div class="glass-effect rounded-2xl p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-white">Recently Viewed</h2>
            <a href="#" class="text-sm text-pink-400 hover:text-pink-300 transition-colors">Clear All</a>
        </div>
        
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
            <!-- Recently Viewed Item 1 -->
            <div class="group relative">
                <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-lg bg-white/5 group-hover:opacity-75">
                    <img src="https://images.unsplash.com/photo-1590736706633-25a5f5b3e9b1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" 
                         alt="Pink Peonies" 
                         class="h-full w-full object-cover object-center">
                </div>
                <p class="mt-2 text-sm text-gray-300 group-hover:text-white transition-colors">Pink Peonies</p>
                <p class="text-sm font-medium text-pink-400">$49.99</p>
            </div>
            
            <!-- Recently Viewed Item 2 -->
            <div class="group relative">
                <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-lg bg-white/5 group-hover:opacity-75">
                    <img src="https://images.unsplash.com/photo-1517456806992-8f5e0b56d8a2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1527&q=80" 
                         alt="White Hydrangeas" 
                         class="h-full w-full object-cover object-center">
                </div>
                <p class="mt-2 text-sm text-gray-300 group-hover:text-white transition-colors">White Hydrangeas</p>
                <p class="text-sm font-medium text-pink-400">$44.99</p>
            </div>
            
            <!-- Recently Viewed Item 3 -->
            <div class="group relative">
                <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-lg bg-white/5 group-hover:opacity-75">
                    <img src="https://images.unsplash.com/photo-1447175008436-054170c2e979?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" 
                         alt="Lavender Bouquet" 
                         class="h-full w-full object-cover object-center">
                </div>
                <p class="mt-2 text-sm text-gray-300 group-hover:text-white transition-colors">Lavender Bouquet</p>
                <p class="text-sm font-medium text-pink-400">$39.99</p>
            </div>
            
            <!-- Recently Viewed Item 4 -->
            <div class="group relative">
                <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-lg bg-white/5 group-hover:opacity-75">
                    <img src="https://images.unsplash.com/photo-1582139329536-e7284fece509?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1528&q=80" 
                         alt="Succulent Garden" 
                         class="h-full w-full object-cover object-center">
                </div>
                <p class="mt-2 text-sm text-gray-300 group-hover:text-white transition-colors">Succulent Garden</p>
                <p class="text-sm font-medium text-pink-400">$34.99</p>
            </div>
            
            <!-- Recently Viewed Item 5 -->
            <div class="group relative">
                <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-lg bg-white/5 group-hover:opacity-75">
                    <img src="https://images.unsplash.com/photo-1532009877282-334027079e39?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" 
                         alt="Daisy Bouquet" 
                         class="h-full w-full object-cover object-center">
                </div>
                <p class="mt-2 text-sm text-gray-300 group-hover:text-white transition-colors">Daisy Bouquet</p>
                <p class="text-sm font-medium text-pink-400">$29.99</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Initialize any customer dashboard specific JavaScript here
    document.addEventListener('DOMContentLoaded', function() {
        // Example: Show toast notification on page load (can be removed or modified)
        setTimeout(() => {
            showToast('Welcome back to your dashboard!', 'success');
        }, 1000);
        
        // Add any other interactive elements here
    });
</script>
@endpush
@endsection
