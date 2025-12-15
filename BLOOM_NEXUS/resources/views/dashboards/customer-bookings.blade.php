@php
    $bookings = session('bookings.items', []);
    $bookingsCount = count($bookings);
@endphp

@extends('dashboards.customer-base')

@section('content')
<div class="space-y-6">
    <!-- Bookings Header -->
    <div class="glass-effect rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">My Bookings & Queue</h1>
                <p class="text-gray-300 mt-2">Manage your event decoration bookings and service requests.</p>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold text-pink-400">{{ $bookingsCount }}</div>
                <div class="text-sm text-gray-400">{{ Str::plural('Booking', $bookingsCount) }}</div>
            </div>
        </div>
    </div>

    <!-- Bookings List -->
    <div class="glass-effect rounded-2xl p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-white">Recent Bookings</h2>
            @if($bookingsCount > 0)
                <button id="clear-bookings" class="text-sm text-red-400 hover:text-red-300 transition-colors">
                    Clear All Bookings
                </button>
            @endif
        </div>

        <div class="space-y-4">
            @forelse($bookings as $index => $booking)
                <div class="bg-white/5 rounded-xl p-4 hover:bg-white/10 transition-colors" data-booking-index="{{ $index }}">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-calendar-alt text-2xl text-white"></i>
                            </div>
                            <div>
                                <h3 class="font-medium text-white">{{ $booking['name'] ?? 'Service Booking' }}</h3>
                                <p class="text-sm text-gray-400">Requested on {{ \Carbon\Carbon::parse($booking['requested_at'])->format('M d, Y \a\t g:i A') }}</p>
                                <div class="flex items-center mt-1">
                                    <span class="px-2 py-0.5 bg-yellow-500/20 text-yellow-400 text-xs rounded-full">Pending</span>
                                    <span class="ml-2 text-xs text-gray-400">Awaiting confirmation</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-white">Rs {{ number_format((float)($booking['price'] ?? 0), 2) }}</p>
                            <div class="mt-2 flex space-x-2">
                                <button class="text-xs text-pink-400 hover:text-pink-300 transition-colors">
                                    <i class="fas fa-eye mr-1"></i> View Details
                                </button>
                                <button class="remove-booking text-xs text-red-400 hover:text-red-300 transition-colors" 
                                        data-index="{{ $index }}">
                                    <i class="fas fa-trash mr-1"></i> Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    @if(!empty($booking['image']))
                        <div class="mt-4">
                            <img src="{{ $booking['image'] }}" 
                                 alt="{{ $booking['name'] ?? 'Service' }}" 
                                 class="w-full h-32 object-cover rounded-lg">
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center py-12">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-purple-500/10 flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-3xl text-purple-400"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No bookings yet</h3>
                    <p class="text-gray-400 mb-6">You haven't made any event decoration bookings yet.</p>
                    <a href="{{ url('/') }}#decorations" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-600 text-white font-medium rounded-lg hover:opacity-90 transition-opacity">
                        <i class="fas fa-plus mr-2"></i> Browse Services
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Booking Status Guide -->
    @if($bookingsCount > 0)
    <div class="glass-effect rounded-2xl p-6">
        <h3 class="text-lg font-semibold text-white mb-4">Booking Status Guide</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="flex items-center space-x-3">
                <span class="px-2 py-0.5 bg-yellow-500/20 text-yellow-400 text-xs rounded-full">Pending</span>
                <span class="text-sm text-gray-300">Awaiting our confirmation</span>
            </div>
            <div class="flex items-center space-x-3">
                <span class="px-2 py-0.5 bg-blue-500/20 text-blue-400 text-xs rounded-full">Confirmed</span>
                <span class="text-sm text-gray-300">Booking confirmed, preparing</span>
            </div>
            <div class="flex items-center space-x-3">
                <span class="px-2 py-0.5 bg-green-500/20 text-green-400 text-xs rounded-full">Completed</span>
                <span class="text-sm text-gray-300">Service delivered successfully</span>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Remove individual booking
    document.querySelectorAll('.remove-booking').forEach(button => {
        button.addEventListener('click', function() {
            const index = this.getAttribute('data-index');
            if (confirm('Are you sure you want to cancel this booking?')) {
                removeBooking(index);
            }
        });
    });

    // Clear all bookings
    const clearBookingsBtn = document.getElementById('clear-bookings');
    if (clearBookingsBtn) {
        clearBookingsBtn.addEventListener('click', function() {
            if (confirm('Are you sure you want to clear all bookings?')) {
                fetch('{{ route("booking.clear") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.ok) {
                        window.location.reload();
                    } else {
                        showToast('Failed to clear bookings', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('An error occurred', 'error');
                });
            }
        });
    }

    function removeBooking(index) {
        fetch('{{ route("booking.remove") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                index: parseInt(index)
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.ok) {
                const bookingElement = document.querySelector(`[data-booking-index="${index}"]`);
                if (bookingElement) {
                    bookingElement.style.opacity = '0';
                    setTimeout(() => {
                        bookingElement.remove();
                        // Check if no more bookings
                        if (document.querySelectorAll('[data-booking-index]').length === 0) {
                            window.location.reload();
                        }
                    }, 300);
                }
                showToast('Booking cancelled successfully', 'success');
            } else {
                showToast('Failed to cancel booking', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred', 'error');
        });
    }

    // Toast notification function
    function showToast(message, type = 'info') {
        // Check if toast container exists, if not create it
        let toastContainer = document.getElementById('toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toast-container';
            toastContainer.className = 'fixed bottom-6 right-6 space-y-2 z-50';
            document.body.appendChild(toastContainer);
        }
        
        const toast = document.createElement('div');
        toast.className = `px-6 py-3 rounded-lg shadow-lg text-white flex items-center ${
            type === 'error' ? 'bg-red-500' : 
            type === 'success' ? 'bg-green-500' : 'bg-blue-500'
        }`;
        
        // Add icon based on type
        let icon = '';
        if (type === 'success') {
            icon = '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
        } else if (type === 'error') {
            icon = '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';
        } else {
            icon = '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
        }
        
        toast.innerHTML = `${icon}${message}`;
        
        // Add to container
        toastContainer.appendChild(toast);
        
        // Animate in
        setTimeout(() => {
            toast.style.opacity = '1';
            toast.style.transform = 'translateX(0)';
        }, 10);
        
        // Remove toast after 3 seconds
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            toast.style.transition = 'all 0.3s';
            
            // Remove from DOM after animation
            setTimeout(() => {
                toast.remove();
                // Remove container if no more toasts
                if (toastContainer && toastContainer.children.length === 0) {
                    toastContainer.remove();
                }
            }, 300);
        }, 3000);
    }
});
</script>
@endpush
@endsection
