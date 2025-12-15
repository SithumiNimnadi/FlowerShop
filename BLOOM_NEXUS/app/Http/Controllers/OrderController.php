<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the orders.
     */
    public function index()
    {
        $orders = Auth::user()->orders()
            ->with(['items.product'])
            ->latest()
            ->paginate(10);

        return view('dashboards.customer', [
            'activeTab' => 'orders',
            'orders' => $orders,
        ]);
    }

    /**
     * Store a newly created order in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $cartItems = $user->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty.',
            ], 400);
        }

        // Validate stock before processing
        foreach ($cartItems as $item) {
            if ($item->product->stock_quantity < $item->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => sprintf(
                        'Insufficient stock for %s. Only %d available.',
                        $item->product->name,
                        $item->product->stock_quantity
                    ),
                ], 400);
            }
        }

        // Calculate totals
        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->current_price * $item->quantity;
        });
        
        $tax = $subtotal * 0.1; // 10% tax
        $shipping = $subtotal > 50 ? 0 : 10; // Free shipping for orders over $50
        $total = $subtotal + $tax + $shipping;

        // Start transaction
        DB::beginTransaction();

        try {
            // Create order
            $order = $user->orders()->create([
                'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                'status' => 'pending',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping_cost' => $shipping,
                'total' => $total,
                'shipping_name' => $request->shipping_name ?? $user->name,
                'shipping_email' => $request->shipping_email ?? $user->email,
                'shipping_phone' => $request->shipping_phone ?? $user->phone,
                'shipping_address' => $request->shipping_address ?? $user->address,
                'shipping_city' => $request->shipping_city ?? $user->city,
                'shipping_state' => $request->shipping_state ?? $user->state,
                'shipping_country' => $request->shipping_country ?? $user->country,
                'shipping_zipcode' => $request->shipping_zipcode ?? $user->zipcode,
                'notes' => $request->notes,
            ]);

            // Create order items and update product stock
            foreach ($cartItems as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'price' => $item->product->current_price,
                    'quantity' => $item->quantity,
                    'options' => $item->options,
                ]);

                // Update product stock
                $item->product->decrement('stock_quantity', $item->quantity);
            }

            // Clear the cart
            $user->cartItems()->delete();

            DB::commit();

            // TODO: Send order confirmation email
            // Mail::to($user->email)->send(new OrderConfirmation($order));

            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'redirect' => route('orders.show', $order->id),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Order creation failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create order. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        $this->authorize('view', $order);

        $order->load(['items.product', 'user']);

        return view('orders.show', [
            'order' => $order,
        ]);
    }

    /**
     * Cancel the specified order.
     */
    public function cancel(Order $order)
    {
        $this->authorize('update', $order);

        if (!in_array($order->status, ['pending', 'processing'])) {
            return response()->json([
                'success' => false,
                'message' => 'Order cannot be cancelled at this stage.',
            ], 400);
        }

        $order->update(['status' => 'cancelled']);

        // TODO: Send cancellation email
        // Mail::to($order->shipping_email)->send(new OrderCancelled($order));

        return response()->json([
            'success' => true,
            'message' => 'Order has been cancelled.',
        ]);
    }

    /**
     * Get order status.
     */
    public function status(Order $order)
    {
        $this->authorize('view', $order);

        return response()->json([
            'status' => $order->status,
            'status_label' => $order->status_label,
            'status_badge_class' => $order->status_badge_class,
            'can_cancel' => in_array($order->status, ['pending', 'processing']),
        ]);
    }
}
