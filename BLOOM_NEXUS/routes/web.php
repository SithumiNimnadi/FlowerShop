<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Shop route (accessible to all)
Route::get('/', function () {
    $products = \App\Models\Product::with(['category', 'supplier'])
        ->where('is_active', true)
        ->where('stock_quantity', '>', 0)
        ->latest()
        ->get();
    
    $categories = \App\Models\Category::where('is_active', true)
        ->withCount('products')
        ->get();
    
    return view('welcome', compact('products', 'categories'));
})->name('shop');

// Shop with products route (if you want a separate shop page)
Route::get('/shop', function () {
    return view('shop'); // You'll need to create this view
})->name('shop.products');

// Generic dashboard route redirects to the role-specific dashboard
Route::get('/dashboard', function () {
    $user = auth()->user();
    if (!$user) {
        return redirect()->route('login');
    }
    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }
    if ($user->hasRole('supplier')) {
        return redirect()->route('supplier.dashboard');
    }
    return redirect()->route('customer.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Role-specific dashboards
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // User Management
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    
    // Product Management
    Route::get('/admin/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/admin/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create');
    Route::post('/admin/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::get('/admin/products/{product}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::put('/admin/products/{product}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/admin/products/{product}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
    
    // Category Management
    Route::get('/admin/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::get('/admin/categories/create', [AdminController::class, 'createCategory'])->name('admin.categories.create');
    Route::post('/admin/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::get('/admin/categories/{category}/edit', [AdminController::class, 'editCategory'])->name('admin.categories.edit');
    Route::put('/admin/categories/{category}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
    Route::delete('/admin/categories/{category}', [AdminController::class, 'deleteCategory'])->name('admin.categories.delete');
    
    // Order Management
    Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/admin/orders/{order}', [AdminController::class, 'showOrder'])->name('admin.orders.show');
    Route::put('/admin/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.update-status');

    // Convenience redirect
    Route::get('/admin', function () {
        return redirect()->route('admin.dashboard');
    })->name('admin.home');
});

Route::middleware(['auth', 'role:supplier'])->group(function () {
    Route::get('/supplier/dashboard', [SupplierController::class, 'dashboard'])->name('supplier.dashboard');
    
    // Product management routes
    Route::get('/supplier/products', [SupplierController::class, 'products'])->name('supplier.products');
    Route::get('/supplier/products/create', [SupplierController::class, 'createProduct'])->name('supplier.products.create');
    Route::post('/supplier/products', [SupplierController::class, 'storeProduct'])->name('supplier.products.store');
    Route::get('/supplier/products/{product}/edit', [SupplierController::class, 'editProduct'])->name('supplier.products.edit');
    Route::put('/supplier/products/{product}', [SupplierController::class, 'updateProduct'])->name('supplier.products.update');
    Route::delete('/supplier/products/{product}', [SupplierController::class, 'deleteProduct'])->name('supplier.products.delete');
});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/dashboard', [CustomerDashboardController::class, 'index'])->name('customer.dashboard');

    Route::get('/customer/orders', function () {
        return app(CustomerDashboardController::class)->index(request())->with('activeTab', 'orders');
    })->name('customer.orders');

    Route::get('/customer/cart', function () {
        return view('dashboards.customer-with-cart', ['activeTab' => 'cart']);
    })->name('customer.cart');
    
    // Profile Management
    Route::get('/customer/profile', [CustomerDashboardController::class, 'profile'])->name('customer.profile');
    Route::put('/customer/profile', [CustomerDashboardController::class, 'updateProfile'])->name('customer.profile.update');
    Route::put('/customer/password', [CustomerDashboardController::class, 'updatePassword'])->name('customer.password.update');
    Route::put('/customer/preferences', [CustomerDashboardController::class, 'updatePreferences'])->name('customer.preferences.update');
    Route::delete('/customer/account', [CustomerDashboardController::class, 'deleteAccount'])->name('customer.account.delete');
    
    // Support
    Route::get('/customer/support', [CustomerDashboardController::class, 'support'])->name('customer.support');
    Route::post('/customer/support', [CustomerDashboardController::class, 'submitSupport'])->name('customer.support.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Cart Routes
Route::prefix('cart')->group(function () {
    // View cart
    Route::get('/', function () {
        return view('dashboards.customer-with-cart', ['activeTab' => 'cart']);
    })->name('cart.view');

    // Add item to cart
    Route::post('/add', function (Request $request) {
        try {
            $data = $request->validate([
                'id' => ['required', 'string', 'max:255'],
                'name' => ['required', 'string', 'max:255'],
                'price' => ['required', 'numeric', 'min:0'],
                'image' => ['nullable', 'string', 'max:255'],
                'quantity' => ['sometimes', 'integer', 'min:1'],
            ]);
            
            $cart = session()->get('cart', ['items' => []]);
            $itemId = $data['id'];
            $quantity = $data['quantity'] ?? 1;
            
            if (isset($cart['items'][$itemId])) {
                $cart['items'][$itemId]['quantity'] += $quantity;
            } else {
                $cart['items'][$itemId] = [
                    'id' => $itemId,
                    'name' => $data['name'],
                    'price' => (float) $data['price'],
                    'image' => $data['image'] ?? null,
                    'quantity' => $quantity
                ];
            }
            
            session()->put('cart', $cart);
            
            return response()->json([
                'success' => true, 
                'count' => array_sum(array_column($cart['items'], 'quantity')),
                'item' => $cart['items'][$itemId]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error adding to cart: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Could not add to cart: ' . $e->getMessage()
            ], 500);
        }
    })->name('cart.add');
    
    // Update cart item quantity
    Route::post('/update', function (Request $request) {
        try {
            $request->validate([
                'item_id' => 'required|string',
                'quantity_change' => 'required|integer'
            ]);
            
            $cart = session()->get('cart', ['items' => []]);
            $itemId = $request->item_id;
            $quantityChange = (int)$request->quantity_change;
            
            if (isset($cart['items'][$itemId])) {
                $newQuantity = $cart['items'][$itemId]['quantity'] + $quantityChange;
                
                if ($newQuantity < 1) {
                    unset($cart['items'][$itemId]);
                } else {
                    $cart['items'][$itemId]['quantity'] = $newQuantity;
                }
                
                session()->put('cart', $cart);
                
                return response()->json([
                    'success' => true,
                    'count' => array_sum(array_column($cart['items'], 'quantity')),
                    'subtotal' => array_sum(array_map(function($item) {
                        return $item['price'] * $item['quantity'];
                    }, $cart['items']))
                ]);
            }
            
            return response()->json(['success' => false, 'message' => 'Item not found in cart']);
        } catch (\Exception $e) {
            \Log::error('Error updating cart: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Could not update cart: ' . $e->getMessage()
            ], 500);
        }
    })->name('cart.update');
    
    // Remove item from cart
    Route::post('/remove', function (Request $request) {
        try {
            $request->validate(['item_id' => 'required|string']);
            
            $cart = session()->get('cart', ['items' => []]);
            $itemId = $request->item_id;
            
            if (isset($cart['items'][$itemId])) {
                unset($cart['items'][$itemId]);
                session()->put('cart', $cart);
                
                return response()->json([
                    'success' => true,
                    'count' => array_sum(array_column($cart['items'], 'quantity')),
                    'subtotal' => array_sum(array_map(function($item) {
                        return $item['price'] * $item['quantity'];
                    }, $cart['items']))
                ]);
            }
            
            return response()->json(['success' => false, 'message' => 'Item not found in cart']);
        } catch (\Exception $e) {
            \Log::error('Error removing from cart: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Could not remove item from cart: ' . $e->getMessage()
            ], 500);
        }
    })->name('cart.remove');
    
    // Clear cart
    Route::post('/clear', function () {
        try {
            session()->forget('cart');
            return response()->json(['success' => true, 'count' => 0]);
        } catch (\Exception $e) {
            \Log::error('Error clearing cart: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Could not clear cart: ' . $e->getMessage()
            ], 500);
        }
    })->name('cart.clear');
});

Route::post('/booking/add', function (Request $request) {
    $data = $request->validate([
        'name' => ['required','string','max:255'],
        'price' => ['required','numeric','min:0'],
        'image' => ['nullable','string','max:2048'],
    ]);
    $item = [
        'name' => $data['name'],
        'price' => (float) $data['price'],
        'image' => $data['image'] ?? null,
        'requested_at' => now()->toDateTimeString(),
    ];
    $bookings = session()->get('bookings.items', []);
    $bookings[] = $item;
    session()->put('bookings.items', $bookings);
    return response()->json(['ok' => true, 'count' => count($bookings)]);
})->name('booking.add');

// Note: Cart routes are defined above in the cart prefix group

// Remove a single booking by index
Route::post('/booking/remove', function (Request $request) {
    $data = $request->validate(['index' => ['required','integer','min:0']]);
    $bookings = session()->get('bookings.items', []);
    if (array_key_exists($data['index'], $bookings)) {
        unset($bookings[$data['index']]);
        $bookings = array_values($bookings);
        session()->put('bookings.items', $bookings);
    }
    return response()->json(['ok' => true, 'count' => count($bookings)]);
})->name('booking.remove');

// Clear bookings
Route::post('/booking/clear', function () {
    session()->forget('bookings.items');
    return response()->json(['ok' => true, 'count' => 0]);
})->name('booking.clear');
