<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Bloom Future</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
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
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .text-gradient {
            background: linear-gradient(135deg, #ff6b6b, #4ecdc4, #45b7d1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .sidebar-active {
            background: linear-gradient(135deg, rgba(255, 107, 107, 0.2), rgba(78, 205, 196, 0.2));
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 min-h-screen glass-effect border-r border-gray-700">
            <div class="p-6">
                <div class="text-2xl font-bold text-white mb-8">
                    <span class="text-gradient">Bloom</span> Admin
                </div>

                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 transition-all sidebar-active">
                        <span class="text-xl">📊</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.users') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 transition-all">
                        <span class="text-xl">👥</span>
                        <span>Users</span>
                    </a>
                    <a href="{{ route('admin.products') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 transition-all">
                        <span class="text-xl">🌸</span>
                        <span>Products</span>
                    </a>
                    <a href="{{ route('admin.categories') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 transition-all">
                        <span class="text-xl">🎉</span>
                        <span>Event Decorations</span>
                    </a>
                    <a href="{{ route('admin.orders') }}" class="sidebar-item flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 transition-all">
                        <span class="text-xl">📦</span>
                        <span>Orders</span>
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            <!-- Header -->
            <header class="glass-effect rounded-2xl p-4 mb-6">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-4">
                        <a href="{{ url('/') }}" class="bg-white/10 hover:bg-white/20 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center space-x-2">
                            <i class="fas fa-home"></i>
                            <span>Back to Home</span>
                        </a>
                        <h1 class="text-3xl font-bold text-white">
                            Welcome back, <span class="text-gradient">Admin</span>
                        </h1>
                        <p class="text-gray-300">Manage your flower shop system</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="glass-effect rounded-full p-2">
                            <span class="text-xl">🔔</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="glass-effect rounded-full p-2 text-white hover:bg-white/20">
                                <span class="text-xl">🚪</span>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="glass-effect rounded-xl p-4 mb-6 border-l-4 border-green-500">
                    <div class="flex items-center">
                        <div class="text-green-400 mr-3">✓</div>
                        <p class="text-white">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="glass-effect rounded-xl p-4 mb-6 border-l-4 border-red-500">
                    <div class="flex items-center">
                        <div class="text-red-400 mr-3">✗</div>
                        <p class="text-white">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="glass-effect rounded-2xl p-6 hover-lift">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-gray-300 text-sm">Total Users</p>
                            <p class="text-3xl font-bold text-gradient">{{ number_format($stats['total_users']) }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-400 to-purple-500 rounded-full flex items-center justify-center">
                            👥
                        </div>
                    </div>
                    <div class="text-sm text-gray-400">
                        <span>{{ $stats['suppliers'] }} suppliers, {{ $stats['customers'] }} customers</span>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl p-6 hover-lift">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-gray-300 text-sm">Total Products</p>
                            <p class="text-3xl font-bold text-gradient">{{ number_format($stats['total_products']) }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full flex items-center justify-center">
                            🌸
                        </div>
                    </div>
                    <div class="text-sm text-gray-400">
                        <span>{{ $stats['active_products'] }} active products</span>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl p-6 hover-lift">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-gray-300 text-sm">Total Orders</p>
                            <p class="text-3xl font-bold text-gradient">{{ number_format($stats['total_orders']) }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-green-400 to-blue-500 rounded-full flex items-center justify-center">
                            📦
                        </div>
                    </div>
                    <div class="text-sm text-gray-400">
                        <span>All time orders</span>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl p-6 hover-lift">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-gray-300 text-sm">Total Revenue</p>
                            <p class="text-3xl font-bold text-gradient">LKR {{ number_format($stats['total_revenue']) }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full flex items-center justify-center">
                            💰
                        </div>
                    </div>
                    <div class="text-sm text-gray-400">
                        <span>Completed orders only</span>
                    </div>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="grid lg:grid-cols-2 gap-6 mb-8">
                <!-- Recent Orders -->
                <div class="glass-effect rounded-2xl p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-white">Recent Orders</h3>
                        <a href="{{ route('admin.orders') }}" class="text-blue-400 hover:text-blue-300 text-sm">View All</a>
                    </div>
                    <div class="space-y-4">
                        @forelse($recent_orders as $order)
                            <div class="flex items-center space-x-4 p-3 glass-effect rounded-xl">
                                <div class="w-10 h-10 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full flex items-center justify-center">
                                    📦
                                </div>
                                <div class="flex-1">
                                    <p class="text-white font-medium">Order #{{ $order->id }} - {{ $order->user->name ?? 'Guest' }}</p>
                                    <p class="text-gray-400 text-sm">LKR {{ number_format($order->total_amount) }} • {{ $order->items->count() }} items</p>
                                </div>
                                <span class="text-gray-400 text-sm">{{ $order->created_at->diffForHumans() }}</span>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <div class="text-4xl mb-2">📦</div>
                                <p class="text-gray-300">No orders yet</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Users -->
                <div class="glass-effect rounded-2xl p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-white">Recent Users</h3>
                        <a href="{{ route('admin.users') }}" class="text-blue-400 hover:text-blue-300 text-sm">View All</a>
                    </div>
                    <div class="space-y-4">
                        @forelse($recent_users as $user)
                            <div class="flex items-center space-x-4 p-3 glass-effect rounded-xl">
                                <div class="w-10 h-10 bg-gradient-to-r from-green-400 to-blue-500 rounded-full flex items-center justify-center">
                                    👤
                                </div>
                                <div class="flex-1">
                                    <p class="text-white font-medium">{{ $user->name }}</p>
                                    <p class="text-gray-400 text-sm">{{ $user->email }} • {{ $user->getRoleNames()->first() ?? 'No role' }}</p>
                                </div>
                                <span class="text-gray-400 text-sm">{{ $user->created_at->diffForHumans() }}</span>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <div class="text-4xl mb-2">👥</div>
                                <p class="text-gray-300">No users yet</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Low Stock Alert -->
            @if($low_stock_products->count() > 0)
                <div class="glass-effect rounded-2xl p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-white">⚠️ Low Stock Alert</h3>
                        <a href="{{ route('admin.products') }}" class="text-blue-400 hover:text-blue-300 text-sm">Manage Products</a>
                    </div>
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($low_stock_products as $product)
                            <div class="glass-effect rounded-xl p-4">
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="text-white font-medium">{{ $product->name }}</h4>
                                    <span class="text-red-400 text-sm font-bold">{{ $product->stock_quantity }} left</span>
                                </div>
                                <p class="text-gray-400 text-sm">{{ $product->category->name ?? 'Uncategorized' }}</p>
                                <p class="text-gradient font-bold">LKR {{ number_format($product->price) }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </main>
    </div>
</body>
</html>
