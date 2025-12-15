<div class="mb-8">
    <h1 class="text-4xl font-bold text-white mb-2">My <span class="text-gradient">Shopping Cart</span></h1>
    <p class="text-gray-300 text-lg">Review your selected items</p>
</div>

@php($cart = session('cart.items', []))
@if(count($cart) === 0)
    <div class="glass-effect rounded-3xl p-10 text-center">
        <div class="text-5xl mb-3">🛒</div>
        <h3 class="text-white text-2xl font-semibold mb-2">Your cart is empty</h3>
        <p class="text-gray-300 mb-6">Add some beautiful flowers to brighten your day</p>
        <a href="/#products" class="inline-block bg-gradient-to-r from-pink-500 to-purple-600 text-white px-6 py-3 rounded-full hover:scale-105 transition-transform">Browse Products</a>
    </div>
@else
    <div class="grid lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2 space-y-4">
            @foreach($cart as $index => $item)
                <div class="glass-effect rounded-2xl p-5 flex gap-4 hover-lift">
                    <div class="w-24 h-24 rounded-xl overflow-hidden flex-shrink-0">
                        @if($item['image'] ?? false)
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-white/10 flex items-center justify-center">
                                <span class="text-white text-2xl">🌹</span>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-start">
                            <h3 class="text-white font-semibold text-lg truncate">{{ $item['name'] }}</h3>
                            <span class="text-white font-bold">LKR {{ number_format($item['price'], 2) }}</span>
                        </div>
                        <p class="text-gray-400 text-sm mt-1">Quantity: {{ $item['qty'] ?? 1 }}</p>
                        <div class="mt-3 flex items-center space-x-2">
                            <button class="quantity-btn glass-effect text-white w-8 h-8 rounded-full flex items-center justify-center hover:bg-white/20" data-index="{{ $index }}" data-action="decrease">-</button>
                            <span class="quantity text-white w-8 text-center">{{ $item['qty'] ?? 1 }}</span>
                            <button class="quantity-btn glass-effect text-white w-8 h-8 rounded-full flex items-center justify-center hover:bg-white/20" data-index="{{ $index }}" data-action="increase">+</button>
                        </div>
                    </div>
                    <button class="remove-item text-gray-400 hover:text-white" data-index="{{ $index }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endforeach
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="glass-effect rounded-2xl p-6 sticky top-24">
                <h3 class="text-xl font-bold text-white mb-4">Order Summary</h3>
                <div class="space-y-3 text-gray-300 mb-6">
                    @php($subtotal = collect($cart)->sum(fn($item) => ($item['price'] * ($item['qty'] ?? 1))))
                    <div class="flex justify-between">
                        <span>Subtotal ({{ count($cart) }} items)</span>
                        <span>LKR {{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Delivery</span>
                        <span class="text-green-400">Free</span>
                    </div>
                    <div class="h-px bg-white/10 my-2"></div>
                    <div class="flex justify-between text-white font-semibold text-lg">
                        <span>Total</span>
                        <span>LKR {{ number_format($subtotal, 2) }}</span>
                    </div>
                </div>
                <button class="w-full bg-gradient-to-r from-pink-500 to-purple-600 text-white py-3 rounded-full font-semibold hover:scale-105 transition-transform">
                    Proceed to Checkout
                </button>
                <p class="text-center text-gray-400 text-xs mt-3">Taxes calculated at checkout</p>
            </div>
        </div>
    </div>
@endif
