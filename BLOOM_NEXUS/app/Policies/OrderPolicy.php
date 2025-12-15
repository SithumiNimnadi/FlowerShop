<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OrderPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'customer', 'supplier']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Order $order): bool
    {
        // Admins can view any order
        if ($user->hasRole('admin')) {
            return true;
        }
        
        // Customers can view their own orders
        if ($user->hasRole('customer') && $order->user_id === $user->id) {
            return true;
        }
        
        // Suppliers can view orders containing their products
        if ($user->hasRole('supplier')) {
            return $order->items()
                ->whereHas('product', function($query) use ($user) {
                    $query->where('supplier_id', $user->id);
                })
                ->exists();
        }
        
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Only customers can create orders
        return $user->hasRole('customer');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Order $order): bool
    {
        // Only admin can update orders
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can cancel the order.
     */
    public function cancel(User $user, Order $order): bool
    {
        // Only the customer who placed the order can cancel it
        if ($user->hasRole('customer') && $order->user_id === $user->id) {
            return in_array($order->status, ['pending', 'processing']);
        }
        
        // Admin can cancel any order that's not completed or cancelled
        if ($user->hasRole('admin')) {
            return !in_array($order->status, ['completed', 'cancelled', 'refunded']);
        }
        
        return false;
    }

    /**
     * Determine whether the user can update the order status.
     */
    public function updateStatus(User $user): bool
    {
        // Only admin can update order status
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can view order analytics.
     */
    public function viewAnalytics(User $user): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can view order reports.
     */
    public function viewReports(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'manager']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Order $order): bool
    {
        // Only admin can delete orders, and only if they're not completed
        return $user->hasRole('admin') && $order->status !== 'completed';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Order $order): bool
    {
        // Only admin can restore soft deleted orders
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Order $order): bool
    {
        // Only admin can force delete orders
        return $user->hasRole('admin');
    }
}
