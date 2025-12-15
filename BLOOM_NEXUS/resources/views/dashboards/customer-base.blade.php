<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'BloomNexus') }} - Customer Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    @stack('styles')
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .text-gradient {
            background: linear-gradient(90deg, #ec4899 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .sidebar-item {
            transition: all 0.3s ease;
        }
        .sidebar-item:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        .sidebar-item.active {
            background: linear-gradient(90deg, #ec4899 0%, #8b5cf6 100%);
        }
        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .hover-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900">
    @php
        $active = $activeTab ?? 'overview';
        $user = auth()->user();
    @endphp
    
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 glass-effect">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center">
                        <span class="text-2xl font-bold text-white">BloomNexus</span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ url('/') }}" class="bg-white/10 hover:bg-white/20 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center space-x-2">
                        <i class="fas fa-home"></i>
                        <span>Back to Home</span>
                    </a>
                    <div class="relative">
                        <button class="text-white hover:text-pink-300 transition-colors">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute -top-1 -right-1 bg-pink-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">3</span>
                        </button>
                    </div>
                    <div class="relative group">
                        <button class="flex items-center space-x-2 focus:outline-none">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-500 to-purple-600 flex items-center justify-center text-white font-semibold">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span class="text-white font-medium">{{ $user->name }}</span>
                            <i class="fas fa-chevron-down text-gray-300 text-xs"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10 hidden group-hover:block">
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Your Profile</a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Settings</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex min-h-screen pt-20">
        <!-- Sidebar -->
        <div class="w-64 glass-effect border-r border-gray-700 p-6 fixed left-0 top-20 bottom-0 overflow-y-auto">
            <div class="space-y-2">
                <a href="{{ route('customer.dashboard') }}" class="block sidebar-item px-4 py-3 rounded-xl {{ $active === 'overview' ? 'active' : '' }}">
                    <div class="flex items-center space-x-3">
                        <span class="text-xl">📊</span>
                        <span class="text-white font-medium">Overview</span>
                    </div>
                </a>
                
                <a href="{{ route('customer.orders') }}" class="block sidebar-item px-4 py-3 rounded-xl {{ $active === 'orders' ? 'active' : '' }}">
                    <div class="flex items-center space-x-3">
                        <span class="text-xl">📦</span>
                        <span class="text-white font-medium">My Orders</span>
                        <span class="bg-gradient-to-r from-pink-500 to-purple-600 text-white text-xs px-2 py-1 rounded-full">3</span>
                    </div>
                </a>

                <a href="{{ route('cart.view') }}" class="block sidebar-item px-4 py-3 rounded-xl {{ $active === 'cart' ? 'active' : '' }}">
                    <div class="flex items-center space-x-3">
                        <span class="text-xl">🛒</span>
                        <span class="text-white font-medium">My Cart</span>
                        @php
                            $cartData = session('cart', ['items' => []]);
                            $cartItems = $cartData['items'] ?? [];
                            $cartCount = array_sum(array_column($cartItems, 'quantity'));
                        @endphp
                        @if($cartCount > 0)
                            <span class="bg-gradient-to-r from-pink-500 to-purple-600 text-white text-xs px-2 py-1 rounded-full cart-count">{{ $cartCount }}</span>
                        @endif
                    </div>
                </a>

                
                <a href="{{ route('customer.profile') }}" class="block sidebar-item px-4 py-3 rounded-xl {{ $active === 'profile' ? 'active' : '' }}">
                    <div class="flex items-center space-x-3">
                        <span class="text-xl">👤</span>
                        <span class="text-white font-medium">Profile</span>
                    </div>
                </a>
                
                <a href="{{ route('customer.support') }}" class="block sidebar-item px-4 py-3 rounded-xl {{ $active === 'support' ? 'active' : '' }}">
                    <div class="flex items-center space-x-3">
                        <span class="text-xl">💬</span>
                        <span class="text-white font-medium">Support</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 ml-64 p-8">
            @yield('content')
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="fixed top-4 right-4 z-[9999] hidden">
        <div class="glass-effect border border-white/20 text-white px-5 py-3 rounded-xl shadow-lg flex items-center gap-3">
            <div class="toast-icon">
                <i class="fas fa-check-circle text-green-400"></i>
            </div>
            <div class="toast-message">Operation completed successfully</div>
            <button class="toast-close ml-4 text-white/60 hover:text-white">&times;</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Simple tab switching
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.add('hidden');
            });
            
            // Show the selected tab content
            const tabToShow = document.getElementById(tabName);
            if (tabToShow) {
                tabToShow.classList.remove('hidden');
            }
        }

        // Toast notification functions
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastIcon = toast.querySelector('.toast-icon');
            const toastMessage = toast.querySelector('.toast-message');
            
            // Set icon and message
            let icon = '';
            switch(type) {
                case 'success':
                    icon = '<i class="fas fa-check-circle text-green-400"></i>';
                    break;
                case 'error':
                    icon = '<i class="fas fa-times-circle text-red-400"></i>';
                    break;
                case 'warning':
                    icon = '<i class="fas fa-exclamation-triangle text-yellow-400"></i>';
                    break;
                default:
                    icon = '<i class="fas fa-info-circle text-blue-400"></i>';
            }
            
            toastIcon.innerHTML = icon;
            toastMessage.textContent = message;
            
            // Show toast
            toast.classList.remove('hidden');
            
            // Auto-hide after 5 seconds
            setTimeout(() => {
                hideToast();
            }, 5000);
        }
        
        function hideToast() {
            const toast = document.getElementById('toast');
            toast.classList.add('hidden');
        }
        
        // Close button for toast
        document.querySelector('.toast-close')?.addEventListener('click', hideToast);
        
        // Initialize tooltips
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        });
    </script>
    @stack('scripts')
</body>
</html>
