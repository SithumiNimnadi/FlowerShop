<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

// Inheritance → CartController extends Laravel's base Controller class
class CartController extends Controller
{
    /**
     * Display the shopping cart.
     */
    public function index()
    {
        $cartItems = Auth::user()->cartItems()
            ->with('product')
            ->get();

         // Encapsulation → subtotal calculation hidden inside this method    
        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->current_price * $item->quantity;
        });
        
        $tax = $subtotal * 0.1; // 10% tax
        $total = $subtotal + $tax;
        
        return view('dashboards.customer-with-cart', [
            'activeTab' => 'cart',
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'recommendedProducts' => Product::active()
                ->inStock()
                ->whereNotIn('id', $cartItems->pluck('product_id'))
                ->inRandomOrder()
                ->take(4)
                ->get(),
        ]);
    }

    /**
     * Add an item to the cart.
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'sometimes|integer|min:1',
            'options' => 'sometimes|array',
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = $request->quantity ?? 1;
        
        // Check if product is already in cart
        $cartItem = Auth::user()->cartItems()
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            // Update quantity if already in cart
            $cartItem->increment('quantity', $quantity);
        } else {
            // Add new item to cart
            $cartItem = new CartItem([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'options' => $request->options ?? [],
            ]);
            
            Auth::user()->cartItems()->save($cartItem);
        }

        return response()->json([
            'success' => true,
            'cart_count' => Auth::user()->cart_count,
            'item' => $cartItem->load('product'),
        ]);
    }

    /**
     * Update the specified cart item.
     */
    public function update(Request $request, CartItem $cartItem)
    {
       // Polymorphism → authorize() uses policy classes that behave differently
        $this->authorize('update', $cartItem);
        
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem->update([
            'quantity' => $request->quantity,
        ]);

        return response()->json([
            'success' => true,
            'cart_count' => Auth::user()->cart_count,
            'item' => $cartItem->load('product'),
        ]);
    }

    /**
     * Remove the specified cart item.
     */
    public function remove(CartItem $cartItem)
    {
        $this->authorize('delete', $cartItem);
        
        $cartItem->delete();

        return response()->json([
            'success' => true,
            'cart_count' => Auth::user()->cart_count,
        ]);
    }

    /**
     * Clear the cart.
     */
    public function clear()
    {
        Auth::user()->cartItems()->delete();
        
        return response()->json([
            'success' => true,
            'cart_count' => 0,
        ]);
    }

    /**
     * Get cart count.
     */
    public function count()
    {
        return response()->json([
            'count' => Auth::user()->cart_count,
        ]);
    }
}
