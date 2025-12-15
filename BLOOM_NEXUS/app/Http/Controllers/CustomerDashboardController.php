<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Enums\OrderStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class CustomerDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // All user's orders
        $ordersQuery = Order::with('items')
            ->forUser($user->id)
            ->latest();

        $orders = $ordersQuery->get();
        $totalOrders = $orders->count();

        // Active orders: pending, processing, shipped (not yet delivered/cancelled)
        $activeStatuses = [
            OrderStatus::PENDING,
            OrderStatus::PROCESSING,
            OrderStatus::SHIPPED,
        ];
        $activeOrdersCount = $orders->whereIn('status', $activeStatuses)->count();

        // Bloom points (example): 1 point per $1 completed
        $bloomPoints = (int) round(
            $orders->where('status', OrderStatus::COMPLETED)->sum('total')
        );

        // Next delivery: nearest order that is processing or shipped and not delivered
        $nextDelivery = $orders
            ->whereIn('status', [OrderStatus::PROCESSING, OrderStatus::SHIPPED])
            ->sortBy('created_at')
            ->first();

        // Recommended products: active and in stock
        $recommendedProducts = Product::query()
            ->when(method_exists(Product::class, 'active'), function ($q) {
                $q->active();
            })
            ->when(method_exists(Product::class, 'inStock'), function ($q) {
                $q->inStock();
            })
            ->latest()
            ->take(4)
            ->get();

        // Recent orders
        $recentOrders = Order::with('items')
            ->forUser($user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboards.customer', [
            'activeTab' => 'overview',
            'activeOrdersCount' => $activeOrdersCount,
            'totalOrders' => $totalOrders,
            'bloomPoints' => $bloomPoints,
            'nextDelivery' => $nextDelivery,
            'recommendedProducts' => $recommendedProducts,
            'recentOrders' => $recentOrders,
            'totalSpent' => $orders->where('status', OrderStatus::COMPLETED)->sum('total'),
        ]);
    }

    public function profile()
    {
        $user = Auth::user();
        $orders = Order::forUser($user->id)->get();
        
        return view('dashboards.customer-profile', [
            'activeTab' => 'profile',
            'totalOrders' => $orders->count(),
            'totalSpent' => $orders->where('status', OrderStatus::COMPLETED)->sum('total'),
            'bloomPoints' => (int) round($orders->where('status', OrderStatus::COMPLETED)->sum('total')),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update($request->only(['name', 'email', 'phone', 'date_of_birth', 'address']));

        return redirect()->route('customer.profile')->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('customer.profile')->with('success', 'Password updated successfully!');
    }

    public function updatePreferences(Request $request)
    {
        $user = Auth::user();
        
        $user->update([
            'email_notifications' => $request->has('email_notifications'),
            'sms_notifications' => $request->has('sms_notifications'),
            'marketing_emails' => $request->has('marketing_emails'),
        ]);

        return redirect()->route('customer.profile')->with('success', 'Preferences updated successfully!');
    }

    public function deleteAccount(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        // Log out the user
        Auth::logout();
        
        // Delete the user account
        $user->delete();

        return redirect()->route('welcome')->with('success', 'Your account has been deleted successfully.');
    }

    public function support()
    {
        $user = Auth::user();
        
        // In a real application, you would fetch support tickets from database
        $supportTickets = collect(); // Empty collection for now
        
        return view('dashboards.customer-support', [
            'activeTab' => 'support',
            'supportTickets' => $supportTickets,
        ]);
    }

    public function submitSupport(Request $request)
    {
        $request->validate([
            'subject' => ['required', 'string', 'in:order_inquiry,product_question,delivery_issue,payment_problem,account_help,complaint,suggestion,other'],
            'priority' => ['required', 'string', 'in:low,medium,high,urgent'],
            'order_number' => ['nullable', 'string', 'max:50'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        // In a real application, you would save this to a support_tickets table
        // For now, we'll just redirect with a success message
        
        return redirect()->route('customer.support')->with('success', 'Your support request has been submitted successfully! We will get back to you within 24 hours.');
    }
}
