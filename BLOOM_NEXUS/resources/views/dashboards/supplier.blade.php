<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bloom Future - Supplier Dashboard</title>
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

        .pulse-dot {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .slide-in {
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 min-h-screen glass-effect border-r border-gray-700">
            <div class="p-6">
                <div class="text-2xl font-bold text-white mb-8">
                    <span class="text-gradient">Bloom</span> Supplier
                </div>

                <nav class="space-y-2">
                    <a href="#" onclick="showSection('dashboard')" class="sidebar-item flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 transition-all sidebar-active">
                        <span class="text-xl">📊</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="#" onclick="showSection('products')" class="sidebar-item flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 transition-all">
                        <span class="text-xl">🌸</span>
                        <span>My Products</span>
                    </a>
                    <a href="#" onclick="showSection('orders')" class="sidebar-item flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 transition-all">
                        <span class="text-xl">📦</span>
                        <span>Orders</span>
                    </a>
                    <a href="#" onclick="showSection('inventory')" class="sidebar-item flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 transition-all">
                        <span class="text-xl">📋</span>
                        <span>Inventory</span>
                    </a>
                    <a href="#" onclick="showSection('analytics')" class="sidebar-item flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 transition-all">
                        <span class="text-xl">📈</span>
                        <span>Analytics</span>
                    </a>
                    <a href="#" onclick="showSection('settings')" class="sidebar-item flex items-center space-x-3 p-3 rounded-xl text-white hover:bg-white hover:bg-opacity-10 transition-all">
                        <span class="text-xl">⚙️</span>
                        <span>Settings</span>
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
                            Welcome back, <span class="text-gradient">Supplier</span>
                        </h1>
                        <p class="text-gray-300">Manage your floral products and orders</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="glass-effect rounded-full p-2">
                            <span class="text-xl">🔔</span>
                            <span class="absolute -mt-1 -mr-1 w-3 h-3 bg-red-500 rounded-full pulse-dot"></span>
                        </div>
                        <div class="glass-effect rounded-full p-2">
                            <span class="text-xl">👤</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Dashboard Section -->
            <section id="dashboard-section" class="section-content">
                <!-- KPI Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="glass-effect rounded-2xl p-6 hover-lift">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-gray-300 text-sm">Total Sales</p>
                                <p class="text-3xl font-bold text-gradient">LKR 1.2M</p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-to-r from-green-400 to-blue-500 rounded-full flex items-center justify-center">
                                💰
                            </div>
                        </div>
                        <div class="flex items-center text-green-400">
                            <span class="text-sm">↗ +15.3%</span>
                            <span class="text-xs text-gray-400 ml-2">from last month</span>
                        </div>
                    </div>

                    <div class="glass-effect rounded-2xl p-6 hover-lift">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-gray-300 text-sm">Orders This Week</p>
                                <p class="text-3xl font-bold text-gradient">45</p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full flex items-center justify-center">
                                📦
                            </div>
                        </div>
                        <div class="flex items-center text-green-400">
                            <span class="text-sm">↗ +8.7%</span>
                            <span class="text-xs text-gray-400 ml-2">from last week</span>
                        </div>
                    </div>

                    <div class="glass-effect rounded-2xl p-6 hover-lift">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-gray-300 text-sm">Products Listed</p>
                                <p class="text-3xl font-bold text-gradient">28</p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full flex items-center justify-center">
                                🌸
                            </div>
                        </div>
                        <div class="flex items-center text-blue-400">
                            <span class="text-sm">3 new this week</span>
                        </div>
                    </div>

                    <div class="glass-effect rounded-2xl p-6 hover-lift">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-gray-300 text-sm">Customer Rating</p>
                                <p class="text-3xl font-bold text-gradient">4.8</p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-to-r from-purple-400 to-pink-500 rounded-full flex items-center justify-center">
                                ⭐
                            </div>
                        </div>
                        <div class="flex items-center text-yellow-400">
                            <span class="text-sm">★★★★★</span>
                            <span class="text-xs text-gray-400 ml-2">Based on 156 reviews</span>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="grid lg:grid-cols-2 gap-6 mb-8">
                    <div class="glass-effect rounded-2xl p-6">
                        <h3 class="text-xl font-bold text-white mb-4">Sales Overview</h3>
                        <canvas id="salesChart" width="400" height="200"></canvas>
                    </div>
                    <div class="glass-effect rounded-2xl p-6">
                        <h3 class="text-xl font-bold text-white mb-4">Top Products</h3>
                        <canvas id="productsChart" width="400" height="200"></canvas>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="glass-effect rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-white mb-6">Recent Orders</h3>
                    <div class="space-y-4">
                        <div class="flex items-center space-x-4 p-3 glass-effect rounded-xl">
                            <div class="w-10 h-10 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full flex items-center justify-center">
                                📦
                            </div>
                            <div class="flex-1">
                                <p class="text-white font-medium">Order #BF-2024-089 - Luxury Rose Collection</p>
                                <p class="text-gray-400 text-sm">Customer: Sarah Johnson • LKR 8,500</p>
                            </div>
                            <span class="text-gray-400 text-sm">2 hours ago</span>
                        </div>
                        <div class="flex items-center space-x-4 p-3 glass-effect rounded-xl">
                            <div class="w-10 h-10 bg-gradient-to-r from-green-400 to-blue-500 rounded-full flex items-center justify-center">
                                ✅
                            </div>
                            <div class="flex-1">
                                <p class="text-white font-medium">Order #BF-2024-088 - Tropical Paradise</p>
                                <p class="text-gray-400 text-sm">Customer: Michael Chen • LKR 12,000</p>
                            </div>
                            <span class="text-gray-400 text-sm">5 hours ago</span>
                        </div>
                        <div class="flex items-center space-x-4 p-3 glass-effect rounded-xl">
                            <div class="w-10 h-10 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full flex items-center justify-center">
                                🚚
                            </div>
                            <div class="flex-1">
                                <p class="text-white font-medium">Order #BF-2024-087 - Spring Garden Mix</p>
                                <p class="text-gray-400 text-sm">Customer: Emma Wilson • LKR 5,500</p>
                            </div>
                            <span class="text-gray-400 text-sm">1 day ago</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Products Section -->
            <section id="products-section" class="section-content hidden">
                <div class="glass-effect rounded-2xl p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-white">Product Management</h2>
                        <div class="flex space-x-3">
                            <a href="{{ route('supplier.products') }}" class="bg-white/10 hover:bg-white/20 text-white px-6 py-2 rounded-xl transition duration-200">
                                View All Products
                            </a>
                            <a href="{{ route('supplier.products.create') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-6 py-2 rounded-xl hover:scale-105 transition-transform inline-block">
                                Add New Product
                            </a>
                        </div>
                    </div>

                    @if(isset($products) && $products->count() > 0)
                        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($products->take(6) as $product)
                                <div class="glass-effect rounded-xl p-4 hover-lift">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" 
                                             alt="{{ $product->name }}"
                                             class="w-full h-32 object-cover rounded-lg mb-3">
                                    @else
                                        <div class="w-full h-32 bg-gradient-to-br from-gray-700 to-gray-800 rounded-lg flex items-center justify-center mb-3">
                                            <span class="text-4xl">🌸</span>
                                        </div>
                                    @endif
                                    <h3 class="text-white font-bold mb-2">{{ $product->name }}</h3>
                                    <p class="text-gray-300 text-sm mb-3">{{ Str::limit($product->description ?? 'No description', 50) }}</p>
                                    <div class="flex justify-between items-center">
                                        @if($product->sale_price)
                                            <span class="text-gradient font-bold">LKR {{ number_format($product->sale_price, 0) }}</span>
                                        @else
                                            <span class="text-gradient font-bold">LKR {{ number_format($product->price, 0) }}</span>
                                        @endif
                                        <div class="flex space-x-2">
                                            <a href="{{ route('supplier.products.edit', $product) }}" class="text-blue-400 hover:text-blue-300">Edit</a>
                                            <span class="text-gray-400">Stock: {{ $product->stock_quantity }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        @if($products->count() > 6)
                            <div class="text-center mt-6">
                                <a href="{{ route('supplier.products') }}" class="text-blue-400 hover:text-blue-300">
                                    View all {{ $products->count() }} products →
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-12">
                            <div class="text-6xl mb-4">🌸</div>
                            <h3 class="text-xl font-bold text-white mb-2">No Products Yet</h3>
                            <p class="text-gray-300 mb-6">Start building your flower catalog by adding your first product.</p>
                            <a href="{{ route('supplier.products.create') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-6 py-3 rounded-xl hover:scale-105 transition-transform inline-block">
                                Add Your First Product
                            </a>
                        </div>
                    @endif
                </div>
            </section>

            <!-- Orders Section -->
            <section id="orders-section" class="section-content hidden">
                <div class="glass-effect rounded-2xl p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-white">Order Management</h2>
                        <div class="flex space-x-3">
                            <select class="glass-effect text-white rounded-xl px-4 py-2 border-0">
                                <option>All Orders</option>
                                <option>Pending</option>
                                <option>Processing</option>
                                <option>Shipped</option>
                            </select>
                            <button class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-6 py-2 rounded-xl hover:scale-105 transition-transform">
                                Export Orders
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-700">
                                    <th class="text-left text-gray-300 pb-3">Order ID</th>
                                    <th class="text-left text-gray-300 pb-3">Customer</th>
                                    <th class="text-left text-gray-300 pb-3">Product</th>
                                    <th class="text-left text-gray-300 pb-3">Amount</th>
                                    <th class="text-left text-gray-300 pb-3">Status</th>
                                    <th class="text-left text-gray-300 pb-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="space-y-2">
                                <tr class="glass-effect">
                                    <td class="p-3 text-white">#BF-2024-089</td>
                                    <td class="p-3 text-white">Sarah Johnson</td>
                                    <td class="p-3 text-gray-300">Luxury Rose Collection</td>
                                    <td class="p-3 text-gradient font-bold">LKR 8,500</td>
                                    <td class="p-3">
                                        <span class="bg-yellow-500 bg-opacity-20 text-yellow-300 px-3 py-1 rounded-full text-sm">Processing</span>
                                    </td>
                                    <td class="p-3">
                                        <button class="text-blue-400 hover:text-blue-300 mr-2">View</button>
                                        <button class="text-green-400 hover:text-green-300">Mark Shipped</button>
                                    </td>
                                </tr>
                                <tr class="glass-effect">
                                    <td class="p-3 text-white">#BF-2024-088</td>
                                    <td class="p-3 text-white">Michael Chen</td>
                                    <td class="p-3 text-gray-300">Tropical Paradise</td>
                                    <td class="p-3 text-gradient font-bold">LKR 12,000</td>
                                    <td class="p-3">
                                        <span class="bg-green-500 bg-opacity-20 text-green-300 px-3 py-1 rounded-full text-sm">Shipped</span>
                                    </td>
                                    <td class="p-3">
                                        <button class="text-blue-400 hover:text-blue-300 mr-2">View</button>
                                        <button class="text-yellow-400 hover:text-yellow-300">Track</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Other sections -->
            <section id="inventory-section" class="section-content hidden">
                <div class="glass-effect rounded-2xl p-6">
                    <h2 class="text-2xl font-bold text-white mb-6">Inventory Management</h2>
                    <p class="text-gray-300">Track your stock levels and manage inventory...</p>
                </div>
            </section>

            <section id="analytics-section" class="section-content hidden">
                <div class="glass-effect rounded-2xl p-6">
                    <h2 class="text-2xl font-bold text-white mb-6">Sales Analytics</h2>
                    <p class="text-gray-300">View detailed reports and analytics...</p>
                </div>
            </section>

            <section id="settings-section" class="section-content hidden">
                <div class="glass-effect rounded-2xl p-6">
                    <h2 class="text-2xl font-bold text-white mb-6">Supplier Settings</h2>
                    <p class="text-gray-300">Manage your profile and preferences...</p>
                </div>
            </section>
        </main>
    </div>

    <script>
        function showSection(sectionName) {
            document.querySelectorAll('.section-content').forEach(section => {
                section.classList.add('hidden');
            });

            document.getElementById(sectionName + '-section').classList.remove('hidden');
            document.getElementById(sectionName + '-section').classList.add('slide-in');

            document.querySelectorAll('.sidebar-item').forEach(item => {
                item.classList.remove('sidebar-active');
            });
            event.target.closest('.sidebar-item').classList.add('sidebar-active');
        }

        function initCharts() {
            const salesCtx = document.getElementById('salesChart').getContext('2d');
            new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Sales (LKR)',
                        data: [120000, 150000, 180000, 200000, 220000, 240000],
                        borderColor: 'rgb(255, 107, 107)',
                        backgroundColor: 'rgba(255, 107, 107, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { labels: { color: 'white' } }
                    },
                    scales: {
                        x: { ticks: { color: 'rgba(255, 255, 255, 0.7)' }, grid: { color: 'rgba(255, 255, 255, 0.1)' } },
                        y: { ticks: { color: 'rgba(255, 255, 255, 0.7)' }, grid: { color: 'rgba(255, 255, 255, 0.1)' } }
                    }
                }
            });

            const productsCtx = document.getElementById('productsChart').getContext('2d');
            new Chart(productsCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Roses', 'Tropical', 'Garden Mix', 'Custom'],
                    datasets: [{
                        data: [40, 30, 20, 10],
                        backgroundColor: [
                            'rgba(255, 107, 107, 0.8)',
                            'rgba(78, 205, 196, 0.8)',
                            'rgba(69, 183, 209, 0.8)',
                            'rgba(255, 195, 113, 0.8)'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: 'white', padding: 20 }
                        }
                    }
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            initCharts();
        });

        document.querySelectorAll('.hover-lift').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px) scale(1.02)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    </script>
</body>
</html>
