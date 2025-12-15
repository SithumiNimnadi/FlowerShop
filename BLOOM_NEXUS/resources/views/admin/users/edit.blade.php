<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Bloom Future Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Poppins', sans-serif; }
        .glass-effect { backdrop-filter: blur(16px); background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); }
        .text-gradient { background: linear-gradient(135deg, #ff6b6b, #4ecdc4, #45b7d1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .form-input { background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); color: white; backdrop-filter: blur(10px); }
        .form-input:focus { background: rgba(255, 255, 255, 0.15); border-color: rgba(255, 107, 107, 0.5); outline: none; box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.1); }
        .form-input::placeholder { color: rgba(255, 255, 255, 0.6); }
        .form-input option { background: #1f2937; color: white; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900">
    <div class="container mx-auto px-6 py-8">
        <!-- Header -->
        <div class="glass-effect rounded-2xl p-6 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">
                        Edit <span class="text-gradient">User</span>
                    </h1>
                    <p class="text-gray-300">Update user information and role</p>
                </div>
                <a href="{{ route('admin.users') }}" class="bg-white/10 hover:bg-white/20 text-white px-6 py-3 rounded-xl transition duration-200">
                    ← Back to Users
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="glass-effect rounded-2xl p-8">
            <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-white font-medium mb-2">Full Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" 
                               class="form-input w-full px-4 py-3 rounded-xl" placeholder="Enter full name" required>
                        @error('name')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-white font-medium mb-2">Email Address *</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" 
                               class="form-input w-full px-4 py-3 rounded-xl" placeholder="Enter email address" required>
                        @error('email')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="role" class="block text-white font-medium mb-2">User Role *</label>
                    <select id="role" name="role" class="form-input w-full px-4 py-3 rounded-xl" required>
                        <option value="">Select a role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ old('role', $user->getRoleNames()->first()) == $role->name ? 'selected' : '' }}>
                                {{ ucfirst($role->name) }}
                            </option>
                        @endforeach
                    </select>
                    @error('role')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- User Info -->
                <div class="glass-effect rounded-xl p-4">
                    <h3 class="text-white font-medium mb-2">User Information</h3>
                    <div class="grid md:grid-cols-2 gap-4 text-sm text-gray-300">
                        <p><strong>Joined:</strong> {{ $user->created_at->format('M d, Y') }}</p>
                        <p><strong>Email Verified:</strong> {{ $user->email_verified_at ? 'Yes' : 'No' }}</p>
                        <p><strong>Current Role:</strong> {{ $user->getRoleNames()->first() ?? 'No role' }}</p>
                        <p><strong>Last Updated:</strong> {{ $user->updated_at->format('M d, Y') }}</p>
                    </div>
                </div>

                <div class="flex justify-end space-x-4 pt-6">
                    <a href="{{ route('admin.users') }}" 
                       class="px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white rounded-xl transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-8 py-3 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white rounded-xl transition duration-200 font-medium">
                        Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
