document.addEventListener('DOMContentLoaded', function() {
    // Cart functionality
    document.querySelectorAll('.quantity-btn').forEach(button => {
        button.addEventListener('click', function() {
            const index = this.dataset.index;
            const action = this.dataset.action;
            updateCartItem(index, action);
        });
    });

    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function() {
            const index = this.dataset.index;
            removeCartItem(index);
        });
    });

    // Bookings functionality
    document.querySelectorAll('.view-booking-details').forEach(button => {
        button.addEventListener('click', function() {
            const bookingId = this.dataset.bookingId;
            viewBookingDetails(bookingId);
        });
    });

    document.querySelectorAll('.cancel-booking').forEach(button => {
        button.addEventListener('click', function() {
            const bookingId = this.dataset.bookingId;
            cancelBooking(bookingId);
        });
    });

    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// Cart functions
async function updateCartItem(index, action) {
    try {
        const response = await fetch(`/cart/update/${index}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ action })
        });
        
        const data = await response.json();
        if (data.success) {
            window.location.reload();
        } else {
            showToast('Failed to update cart', 'error');
        }
    } catch (error) {
        console.error('Error updating cart:', error);
        showToast('An error occurred', 'error');
    }
}

async function removeCartItem(index) {
    if (!confirm('Are you sure you want to remove this item from your cart?')) {
        return;
    }
    
    try {
        const response = await fetch(`/cart/remove/${index}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        if (data.success) {
            window.location.reload();
        } else {
            showToast('Failed to remove item', 'error');
        }
    } catch (error) {
        console.error('Error removing item:', error);
        showToast('An error occurred', 'error');
    }
}

// Bookings functions
function viewBookingDetails(bookingId) {
    // Implement booking details modal or redirect
    console.log('View booking details:', bookingId);
    // You can implement a modal or redirect to a detailed view
}

async function cancelBooking(bookingId) {
    if (!confirm('Are you sure you want to cancel this booking?')) {
        return;
    }
    
    try {
        const response = await fetch(`/bookings/cancel/${bookingId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        if (data.success) {
            showToast('Booking cancelled successfully', 'success');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showToast('Failed to cancel booking', 'error');
        }
    } catch (error) {
        console.error('Error cancelling booking:', error);
        showToast('An error occurred', 'error');
    }
}

// Utility function to show toast notifications
function showToast(message, type = 'info') {
    // You can implement a toast notification system here
    // For now, we'll use a simple alert
    alert(`${type.toUpperCase()}: ${message}`);
}
