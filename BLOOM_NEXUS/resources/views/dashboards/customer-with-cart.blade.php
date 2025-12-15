@php
    $cart = session('cart', ['items' => []]);
    $cartItems = $cart['items'] ?? [];
    $cartCount = array_sum(array_column($cartItems, 'quantity'));
    $cartSubtotal = array_sum(array_map(function($item) { 
        return ($item['price'] ?? 0) * ($item['quantity'] ?? 1); 
    }, $cartItems));
@endphp

@extends('dashboards.customer-base')

@section('content')
<div class="flex flex-col lg:flex-row gap-6">
    <!-- Main Content -->
    <div class="lg:flex-1">
        <!-- Cart Header -->
        <div class="glass-effect rounded-2xl p-6 mb-6">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-white">Your Shopping Cart</h1>
                <span class="text-gray-300">{{ $cartCount }} {{ Str::plural('Item', $cartCount) }}</span>
            </div>
            <div class="mt-2 flex items-center text-sm text-gray-400">
                <a href="{{ route('shop') }}" class="text-pink-400 hover:text-pink-300 transition-colors flex items-center">
                    <i class="fas fa-arrow-left mr-1"></i> Continue Shopping
                </a>
                <span class="mx-2">•</span>
                <button id="clear-cart" class="text-gray-400 hover:text-white transition-colors">
                    Clear Cart
                </button>
            </div>
        </div>

        <!-- Cart Items -->
        <div class="space-y-4">
            @forelse($cartItems as $id => $item)
            <div class="glass-effect rounded-xl p-4 flex flex-col sm:flex-row items-start sm:items-center gap-4" data-item-id="{{ $id }}">
                <div class="w-full sm:w-32 h-32 bg-white/5 rounded-lg overflow-hidden flex-shrink-0">
                    <img src="{{ $item['image'] ?? 'https://images.unsplash.com/photo-1490750967868-88aa4486cd94?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80' }}" 
                         alt="{{ $item['name'] }}" 
                         class="w-full h-full object-cover">
                </div>
                <div class="flex-1 w-full">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-medium text-white">{{ $item['name'] }}</h3>
                            <p class="text-sm text-gray-400">{{ $item['variant'] ?? 'Standard' }}</p>
                            <div class="mt-2 flex items-center">
                                <button class="decrease-qty text-gray-400 hover:text-white w-6 h-6 flex items-center justify-center border border-gray-600 rounded-l-md" 
                                        data-id="{{ $id }}">
                                    <i class="fas fa-minus text-xs"></i>
                                </button>
                                <input type="number" 
                                       class="w-12 h-6 text-center bg-white/5 text-white border-t border-b border-gray-600 focus:outline-none" 
                                       value="{{ $item['quantity'] }}" 
                                       min="1" 
                                       data-id="{{ $id }}">
                                <button class="increase-qty text-gray-400 hover:text-white w-6 h-6 flex items-center justify-center border border-gray-600 rounded-r-md"
                                        data-id="{{ $id }}">
                                    <i class="fas fa-plus text-xs"></i>
                                </button>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-semibold text-pink-400">Rs {{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                            <p class="text-sm text-gray-400">Rs {{ number_format($item['price'], 2) }} each</p>
                            <button class="remove-item mt-2 text-xs text-red-400 hover:text-red-300 transition-colors" 
                                    data-id="{{ $id }}">
                                <i class="fas fa-trash mr-1"></i> Remove
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="glass-effect rounded-2xl p-8 text-center">
                <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-pink-500/10 flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-3xl text-pink-400"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">Your cart is empty</h3>
                <p class="text-gray-400 mb-6">Looks like you haven't added anything to your cart yet.</p>
                <a href="{{ route('shop') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-pink-500 to-purple-600 text-white font-medium rounded-lg hover:opacity-90 transition-opacity">
                    <i class="fas fa-shopping-bag mr-2"></i> Start Shopping
                </a>
            </div>
            @endforelse

            <!-- Gift Card / Promo Code -->
            @if($cartCount > 0)
            <div class="glass-effect rounded-2xl p-6 mt-6">
                <h3 class="text-lg font-semibold text-white mb-4">Gift Card or Promo Code</h3>
                <div class="flex">
                    <input type="text" 
                           placeholder="Enter code" 
                           class="flex-1 bg-white/5 border-0 text-white placeholder-gray-400 rounded-l-lg px-4 py-3 focus:ring-2 focus:ring-pink-500 focus:outline-none">
                    <button class="bg-gradient-to-r from-pink-500 to-purple-600 text-white font-medium px-6 rounded-r-lg hover:opacity-90 transition-opacity">
                        Apply
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Order Summary -->
    @if($cartCount > 0)
    <div class="lg:w-96 flex-shrink-0">
        <div class="glass-effect rounded-2xl p-6 sticky top-28">
            <h2 class="text-xl font-semibold text-white mb-6">Order Summary</h2>
            
            <div class="space-y-4">
                <div class="flex justify-between text-gray-300">
                    <span>Subtotal ({{ $cartCount }} {{ Str::plural('item', $cartCount) }})</span>
                    <span>Rs {{ number_format($cartSubtotal, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-300">
                    <span>Shipping</span>
                    <span class="text-green-400">Free</span>
                </div>
                <div class="flex justify-between text-gray-300">
                    <span>Tax</span>
                    <span>Calculated at checkout</span>
                </div>
                
                <div class="border-t border-gray-700 my-4"></div>
                
                <div class="flex justify-between items-center">
                    <span class="text-lg font-semibold text-white">Total</span>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-pink-400">
                            Rs {{ number_format($cartSubtotal, 2) }}
                        </p>
                        <p class="text-xs text-gray-400">or 4 interest-free payments of 
                            Rs {{ number_format($cartSubtotal / 4, 2) }} with
                        </p>
                    </div>
                </div>
                
                <button class="w-full bg-gradient-to-r from-pink-500 to-purple-600 text-white py-3 rounded-lg font-medium hover:opacity-90 transition-opacity mt-4">
                    Proceed to Checkout
                </button>
                
                <div class="flex items-center justify-center mt-4">
                    <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/apple/apple-original.svg" class="h-6 w-6 mr-2" alt="Apple Pay">
                    <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/google/google-original.svg" class="h-5 w-5 mr-2" alt="Google Pay">
                    <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/paypal/paypal-original.svg" class="h-5 w-5 mr-2" alt="PayPal">
                    <i class="fab fa-cc-visa text-xl text-blue-500 mr-2"></i>
                    <i class="fab fa-cc-mastercard text-xl text-orange-500"></i>
                </div>
                
                <p class="text-xs text-gray-400 text-center mt-4">
                    By placing your order, you agree to our <a href="#" class="text-pink-400 hover:underline">Terms of Service</a> and <a href="#" class="text-pink-400 hover:underline">Privacy Policy</a>.
                </p>
            </div>
        </div>
        
        <!-- Secure Checkout -->
        <div class="glass-effect rounded-2xl p-4 mt-4 flex items-center justify-center space-x-2">
            <i class="fas fa-lock text-green-400"></i>
            <span class="text-sm text-gray-300">Secure Checkout</span>
            <div class="flex items-center space-x-1 ml-2">
                <i class="fas fa-shield-alt text-blue-400"></i>
                <span class="text-xs text-gray-400">SSL Encrypted</span>
            </div>
        </div>
        
        <!-- Continue Shopping -->
        <div class="mt-6 text-center">
            <a href="{{ route('shop') }}" class="inline-flex items-center text-pink-400 hover:text-pink-300 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Continue Shopping
            </a>
        </div>
    </div>
    @else
    <!-- Empty Cart Recommendations -->
    <div class="lg:w-96 flex-shrink-0">
        <div class="glass-effect rounded-2xl p-6 sticky top-28">
            <h3 class="text-lg font-semibold text-white mb-4">You might like</h3>
            <div class="space-y-4">
                <!-- Recommended Item 1 -->
                <div class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white/5 transition-colors">
                    <div class="w-16 h-16 bg-white/5 rounded-lg overflow-hidden flex-shrink-0">
                        <img src="https://images.unsplash.com/photo-1526047932273-341f86a6db9a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" 
                             alt="Spring Bouquet" 
                             class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1">
                        <h4 class="text-sm font-medium text-white">Spring Garden Bouquet</h4>
                        <p class="text-sm text-pink-400">Rs 39.99</p>
                    </div>
                    <button class="w-8 h-8 rounded-full bg-pink-500/20 text-pink-400 hover:bg-pink-500/30 transition-colors">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                
                <!-- Recommended Item 2 -->
                <div class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white/5 transition-colors">
                    <div class="w-16 h-16 bg-white/5 rounded-lg overflow-hidden flex-shrink-0">
                        <img src="https://images.unsplash.com/photo-1490750967868-88aa4486cd94?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" 
                             alt="Sunflower Bouquet" 
                             class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1">
                        <h4 class="text-sm font-medium text-white">Sunny Day Bouquet</h4>
                        <p class="text-sm text-pink-400">Rs 34.99</p>
                    </div>
                    <button class="w-8 h-8 rounded-full bg-pink-500/20 text-pink-400 hover:bg-pink-500/30 transition-colors">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
            
            <div class="mt-6 pt-6 border-t border-gray-700">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm text-gray-400">Subtotal</span>
                    <span class="text-white font-medium">Rs 0.00</span>
                </div>
                <p class="text-xs text-gray-500 text-center">Shipping, taxes, and discount codes calculated at checkout.</p>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quantity controls
    document.querySelectorAll('.increase-qty').forEach(button => {
        button.addEventListener('click', function() {
            const itemId = this.getAttribute('data-id');
            updateQuantity(itemId, 1);
        });
    });

    document.querySelectorAll('.decrease-qty').forEach(button => {
        button.addEventListener('click', function() {
            const itemId = this.getAttribute('data-id');
            updateQuantity(itemId, -1);
        });
    });

    // Remove item
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function() {
            const itemId = this.getAttribute('data-id');
            console.log('Remove button clicked for item:', itemId);
            if (confirm('Are you sure you want to remove this item from your cart?')) {
                removeItem(itemId);
            }
        });
    });

    // Clear cart
    const clearCartBtn = document.getElementById('clear-cart');
    if (clearCartBtn) {
        clearCartBtn.addEventListener('click', function() {
            if (confirm('Are you sure you want to clear your cart?')) {
                fetch('{{ route("cart.clear") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.reload();
                    } else {
                        showToast('Failed to clear cart', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('An error occurred', 'error');
                });
            }
        });
    }

    function updateQuantity(itemId, change) {
        fetch('{{ route("cart.update") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                item_id: itemId,
                quantity_change: change
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update the quantity in the UI
                const quantityInput = document.querySelector(`input[data-id="${itemId}"]`);
                if (quantityInput) {
                    const newQuantity = parseInt(quantityInput.value) + change;
                    if (newQuantity < 1) {
                        // If quantity becomes 0, remove the item
                        removeItem(itemId);
                    } else {
                        quantityInput.value = newQuantity;
                        updateCartTotals(data.count, data.subtotal);
                        showToast('Cart updated', 'success');
                    }
                }
            } else {
                showToast(data.message || 'Failed to update quantity', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred', 'error');
        });
    }

    function removeItem(itemId) {
        console.log('Removing item with ID:', itemId);
        fetch('{{ route("cart.remove") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                item_id: itemId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const itemElement = document.querySelector(`[data-item-id="${itemId}"]`);
                if (itemElement) {
                    itemElement.style.opacity = '0';
                    setTimeout(() => {
                        itemElement.remove();
                        // Check if cart is empty after removal
                        if (document.querySelectorAll('[data-item-id]').length === 0) {
                            window.location.reload();
                        }
                        updateCartTotals(data.count || 0, data.subtotal || 0);
                    }, 300);
                }
                showToast('Item removed from cart', 'success');
            } else {
                showToast(data.message || 'Failed to remove item', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred', 'error');
        });
    }

    function updateCartTotals(count, subtotal) {
        // Update cart count in header if it exists
        const cartCountElements = document.querySelectorAll('.cart-count');
        cartCountElements.forEach(el => {
            el.textContent = count;
            el.style.display = count > 0 ? 'flex' : 'none';
        });
        
        // Update subtotal in the order summary
        const subtotalElement = document.querySelector('.cart-subtotal');
        if (subtotalElement) {
            subtotalElement.textContent = `Rs ${parseFloat(subtotal).toFixed(2)}`;
        }
        
        // Update item count in the order summary
        const itemCountElement = document.querySelector('.cart-item-count');
        if (itemCountElement) {
            itemCountElement.textContent = `${count} ${count === 1 ? 'item' : 'items'}`;
        }
    }
    
    // Toast notification function
    function showToast(message, type = 'info') {
        // Check if toast container exists, if not create it
        let toastContainer = document.getElementById('toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toast-container';
            toastContainer.className = 'fixed bottom-6 right-6 space-y-2 z-50';
            document.body.appendChild(toastContainer);
        }
        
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
});
</script>
@endpush
@endsection
