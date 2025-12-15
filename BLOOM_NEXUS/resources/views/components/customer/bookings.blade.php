<div class="mb-8">
    <h1 class="text-4xl font-bold text-white mb-2">My <span class="text-gradient">Event Bookings</span></h1>
    <p class="text-gray-300 text-lg">Manage your floral event arrangements</p>
</div>

@php($bookings = session('bookings.items', []))
@if(count($bookings) === 0)
    <div class="glass-effect rounded-3xl p-10 text-center">
        <div class="text-5xl mb-3">📅</div>
        <h3 class="text-white text-2xl font-semibold mb-2">No bookings yet</h3>
        <p class="text-gray-300 mb-6">Book our floral services for your next event</p>
        <a href="/#services" class="inline-block bg-gradient-to-r from-pink-500 to-purple-600 text-white px-6 py-3 rounded-full hover:scale-105 transition-transform">View Services</a>
    </div>
@else
    <div class="grid md:grid-cols-2 lg:grid-cols-2 gap-6">
        @foreach($bookings as $index => $booking)
            <div class="glass-effect rounded-2xl p-5 hover-lift">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-white">{{ $booking['name'] }}</h3>
                        <p class="text-gray-400">Booked on {{ $booking['date'] ?? 'N/A' }}</p>
                    </div>
                    <span class="status-badge px-3 py-1 rounded-full text-sm font-medium {{ $booking['status'] === 'confirmed' ? 'bg-green-500/20 text-green-400' : 'bg-yellow-500/20 text-yellow-400' }}">
                        {{ ucfirst($booking['status'] ?? 'pending') }}
                    </span>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <p class="text-gray-400 text-sm">Event Date</p>
                        <p class="text-white font-medium">{{ $booking['event_date'] ?? 'Not specified' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">Total</p>
                        <p class="text-white font-medium">LKR {{ number_format($booking['price'] ?? 0, 2) }}</p>
                    </div>
                </div>

                <div class="flex space-x-3 mt-4">
                    <button class="view-booking-details bg-gradient-to-r from-pink-500 to-purple-600 text-white px-4 py-2 rounded-full text-sm font-medium hover:scale-105 transition-transform" data-booking-id="{{ $index }}">
                        View Details
                    </button>
                    <button class="cancel-booking glass-effect border border-white/20 text-white px-4 py-2 rounded-full text-sm font-medium hover:bg-white/10 transition-colors" data-booking-id="{{ $index }}">
                        Cancel
                    </button>
                </div>
            </div>
        @endforeach
    </div>
@endif
