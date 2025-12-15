@extends('dashboards.customer-base')

@section('content')
<div class="space-y-8">
    <!-- Profile Header -->
    <div class="glass-effect rounded-2xl p-6 md:p-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Profile Settings</h1>
                <p class="text-gray-300 mt-2">Manage your account information and preferences</p>
            </div>
            <div class="mt-4 md:mt-0">
                <div class="w-20 h-20 rounded-full bg-gradient-to-r from-pink-500 to-purple-600 flex items-center justify-center text-white text-2xl font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Form -->
        <div class="lg:col-span-2">
            <div class="glass-effect rounded-2xl p-6">
                <h2 class="text-xl font-semibold text-white mb-6">Personal Information</h2>
                
                <form action="{{ route('customer.profile.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Full Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" 
                                   class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                            @error('name')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email Address</label>
                            <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" 
                                   class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                            @error('email')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-300 mb-2">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" 
                                   class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:ring-2 focus:ring-pink-500 focus:border-transparent"
                                   placeholder="+94 77 123 4567">
                            @error('phone')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="date_of_birth" class="block text-sm font-medium text-gray-300 mb-2">Date of Birth</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', auth()->user()->date_of_birth ?? '') }}" 
                                   class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                            @error('date_of_birth')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-300 mb-2">Address</label>
                        <textarea id="address" name="address" rows="3" 
                                  class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:ring-2 focus:ring-pink-500 focus:border-transparent"
                                  placeholder="Enter your full address">{{ old('address', auth()->user()->address ?? '') }}</textarea>
                        @error('address')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="flex justify-end">
                        <button type="submit" class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-medium py-3 px-8 rounded-xl transition-colors">
                            Update Profile
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Change Password -->
            <div class="glass-effect rounded-2xl p-6 mt-8">
                <h2 class="text-xl font-semibold text-white mb-6">Change Password</h2>
                
                <form action="{{ route('customer.password.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-300 mb-2">Current Password</label>
                        <input type="password" id="current_password" name="current_password" 
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                        @error('current_password')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-300 mb-2">New Password</label>
                            <input type="password" id="password" name="password" 
                                   class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                            @error('password')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">Confirm New Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" 
                                   class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                        </div>
                    </div>
                    
                    <div class="flex justify-end">
                        <button type="submit" class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-medium py-3 px-8 rounded-xl transition-colors">
                            Change Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Profile Stats & Actions -->
        <div class="space-y-6">
            <!-- Account Stats -->
            <div class="glass-effect rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Account Statistics</h3>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-300">Member Since</span>
                        <span class="text-white font-medium">{{ auth()->user()->created_at->format('M Y') }}</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-gray-300">Total Orders</span>
                        <span class="text-white font-medium">{{ $totalOrders ?? 0 }}</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-gray-300">Total Spent</span>
                        <span class="text-white font-medium">LKR {{ number_format($totalSpent ?? 0) }}</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-gray-300">Bloom Points</span>
                        <span class="text-pink-400 font-medium">{{ number_format($bloomPoints ?? 0) }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Preferences -->
            <div class="glass-effect rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Preferences</h3>
                
                <form action="{{ route('customer.preferences.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div class="flex items-center justify-between">
                        <span class="text-gray-300">Email Notifications</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="email_notifications" value="1" class="sr-only peer" 
                                   {{ (auth()->user()->email_notifications ?? true) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-pink-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pink-500"></div>
                        </label>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-gray-300">SMS Notifications</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="sms_notifications" value="1" class="sr-only peer" 
                                   {{ (auth()->user()->sms_notifications ?? false) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-pink-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pink-500"></div>
                        </label>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-gray-300">Marketing Emails</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="marketing_emails" value="1" class="sr-only peer" 
                                   {{ (auth()->user()->marketing_emails ?? true) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-pink-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pink-500"></div>
                        </label>
                    </div>
                    
                    <button type="submit" class="w-full bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                        Save Preferences
                    </button>
                </form>
            </div>
            
            <!-- Danger Zone -->
            <div class="glass-effect rounded-2xl p-6 border border-red-500/30">
                <h3 class="text-lg font-semibold text-red-400 mb-4">Danger Zone</h3>
                
                <div class="space-y-3">
                    <p class="text-gray-300 text-sm">Once you delete your account, all of your data will be permanently removed.</p>
                    
                    <button onclick="confirmAccountDeletion()" class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                        Delete Account
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div id="deleteAccountModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="glass-effect rounded-2xl p-8 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-white mb-4">Delete Account</h3>
        <p class="text-gray-300 mb-6">Are you sure you want to delete your account? This action cannot be undone.</p>
        
        <form action="{{ route('customer.account.delete') }}" method="POST">
            @csrf
            @method('DELETE')
            
            <div class="mb-4">
                <label for="delete_password" class="block text-sm font-medium text-gray-300 mb-2">Enter your password to confirm</label>
                <input type="password" id="delete_password" name="password" required
                       class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:ring-2 focus:ring-red-500 focus:border-transparent">
            </div>
            
            <div class="flex space-x-4">
                <button type="button" onclick="closeDeleteModal()" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white font-medium py-3 px-4 rounded-xl transition-colors">
                    Cancel
                </button>
                <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-medium py-3 px-4 rounded-xl transition-colors">
                    Delete Account
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function confirmAccountDeletion() {
        document.getElementById('deleteAccountModal').classList.remove('hidden');
        document.getElementById('deleteAccountModal').classList.add('flex');
    }
    
    function closeDeleteModal() {
        document.getElementById('deleteAccountModal').classList.add('hidden');
        document.getElementById('deleteAccountModal').classList.remove('flex');
    }
    
    // Close modal when clicking outside
    document.getElementById('deleteAccountModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
</script>
@endpush
@endsection
