<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Bloom Future Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Poppins', sans-serif; }
        .glass-effect { backdrop-filter: blur(16px); background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); }
        .text-gradient { background: linear-gradient(135deg, #ff6b6b, #4ecdc4, #45b7d1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900">
    <div class="container mx-auto px-6 py-8">
        <!-- Header -->
        <div class="glass-effect rounded-2xl p-6 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">
                        User <span class="text-gradient">Management</span>
                    </h1>
                    <p class="text-gray-300">Manage system users and their roles</p>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.dashboard') }}" class="bg-white/10 hover:bg-white/20 text-white px-6 py-3 rounded-xl transition duration-200">
                        ← Dashboard
                    </a>
                    <a href="{{ route('admin.users.create') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-6 py-3 rounded-xl transition duration-200">
                        + Add User
                    </a>
                </div>
            </div>
        </div>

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

        <!-- Users Table -->
        <div class="glass-effect rounded-2xl p-6">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-700">
                            <th class="text-left text-gray-300 pb-3 font-medium">User</th>
                            <th class="text-left text-gray-300 pb-3 font-medium">Role</th>
                            <th class="text-left text-gray-300 pb-3 font-medium">Joined</th>
                            <th class="text-left text-gray-300 pb-3 font-medium">Status</th>
                            <th class="text-left text-gray-300 pb-3 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="space-y-2">
                        @forelse($users as $user)
                            <tr class="glass-effect border-b border-gray-800">
                                <td class="p-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full flex items-center justify-center">
                                            <span class="text-white font-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                        </div>
                                        <div>
                                            <p class="text-white font-medium">{{ $user->name }}</p>
                                            <p class="text-gray-400 text-sm">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    @foreach($user->roles as $role)
                                        <span class="inline-block px-2 py-1 rounded-full text-xs font-medium
                                            @if($role->name === 'admin') bg-red-500 bg-opacity-20 text-red-300
                                            @elseif($role->name === 'supplier') bg-blue-500 bg-opacity-20 text-blue-300
                                            @else bg-green-500 bg-opacity-20 text-green-300 @endif">
                                            {{ ucfirst($role->name) }}
                                        </span>
                                    @endforeach
                                </td>
                                <td class="p-4 text-gray-300">{{ $user->created_at->format('M d, Y') }}</td>
                                <td class="p-4">
                                    @if($user->email_verified_at)
                                        <span class="bg-green-500 bg-opacity-20 text-green-300 px-2 py-1 rounded-full text-xs">Verified</span>
                                    @else
                                        <span class="bg-yellow-500 bg-opacity-20 text-yellow-300 px-2 py-1 rounded-full text-xs">Unverified</span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-400 hover:text-blue-300 text-sm">Edit</a>
                                        @if(!$user->hasRole('admin') || \App\Models\User::role('admin')->count() > 1)
                                            <button onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')" class="text-red-400 hover:text-red-300 text-sm">Delete</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-12">
                                    <div class="text-4xl mb-4">👥</div>
                                    <p class="text-gray-300">No users found</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($users->hasPages())
                <div class="mt-6">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="glass-effect rounded-2xl p-8 max-w-md mx-4">
            <div class="text-center">
                <div class="text-red-400 text-4xl mb-4">⚠️</div>
                <h3 class="text-xl font-bold text-white mb-4">Delete User</h3>
                <p class="text-gray-300 mb-6">Are you sure you want to delete "<span id="userName"></span>"? This action cannot be undone.</p>
                <div class="flex space-x-4">
                    <button onclick="closeDeleteModal()" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition duration-200">
                        Cancel
                    </button>
                    <form id="deleteForm" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition duration-200">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(userId, userName) {
            document.getElementById('userName').textContent = userName;
            document.getElementById('deleteForm').action = `/admin/users/${userId}`;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
        }

        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });
    </script>
</body>
</html>
