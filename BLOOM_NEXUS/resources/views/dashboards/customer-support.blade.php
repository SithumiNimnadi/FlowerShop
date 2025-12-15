@extends('dashboards.customer-base')

@section('content')
<div class="space-y-8">
    <!-- Support Header -->
    <div class="glass-effect rounded-2xl p-6 md:p-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Customer Support</h1>
                <p class="text-gray-300 mt-2">We're here to help you with any questions or concerns</p>
            </div>
            <div class="mt-4 md:mt-0">
                <div class="flex items-center space-x-2 text-green-400">
                    <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                    <span class="text-sm font-medium">Support Available</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Contact Form -->
        <div class="lg:col-span-2">
            <div class="glass-effect rounded-2xl p-6">
                <h2 class="text-xl font-semibold text-white mb-6">Send us a Message</h2>
                
                <form action="{{ route('customer.support.submit') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-300 mb-2">Subject</label>
                            <select id="subject" name="subject" required
                                    class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                                <option value="">Select a subject</option>
                                <option value="order_inquiry" {{ old('subject') == 'order_inquiry' ? 'selected' : '' }}>Order Inquiry</option>
                                <option value="product_question" {{ old('subject') == 'product_question' ? 'selected' : '' }}>Product Question</option>
                                <option value="delivery_issue" {{ old('subject') == 'delivery_issue' ? 'selected' : '' }}>Delivery Issue</option>
                                <option value="payment_problem" {{ old('subject') == 'payment_problem' ? 'selected' : '' }}>Payment Problem</option>
                                <option value="account_help" {{ old('subject') == 'account_help' ? 'selected' : '' }}>Account Help</option>
                                <option value="complaint" {{ old('subject') == 'complaint' ? 'selected' : '' }}>Complaint</option>
                                <option value="suggestion" {{ old('subject') == 'suggestion' ? 'selected' : '' }}>Suggestion</option>
                                <option value="other" {{ old('subject') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('subject')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="priority" class="block text-sm font-medium text-gray-300 mb-2">Priority</label>
                            <select id="priority" name="priority" required
                                    class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                                <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                            </select>
                            @error('priority')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label for="order_number" class="block text-sm font-medium text-gray-300 mb-2">Order Number (if applicable)</label>
                        <input type="text" id="order_number" name="order_number" value="{{ old('order_number') }}" 
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:ring-2 focus:ring-pink-500 focus:border-transparent"
                               placeholder="e.g., BF-2024-001">
                        @error('order_number')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-300 mb-2">Message</label>
                        <textarea id="message" name="message" rows="6" required
                                  class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:ring-2 focus:ring-pink-500 focus:border-transparent"
                                  placeholder="Please describe your issue or question in detail...">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="flex justify-end">
                        <button type="submit" class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-medium py-3 px-8 rounded-xl transition-colors">
                            Send Message
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Previous Tickets -->
            <div class="glass-effect rounded-2xl p-6 mt-8">
                <h2 class="text-xl font-semibold text-white mb-6">Your Support Tickets</h2>
                
                <div class="space-y-4">
                    @forelse($supportTickets ?? [] as $ticket)
                        <div class="bg-white/5 rounded-xl p-4 hover:bg-white/10 transition-colors">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center space-x-3">
                                    <span class="text-white font-medium">{{ $ticket->subject ?? 'Support Request' }}</span>
                                    <span class="px-2 py-1 text-xs rounded-full {{ $ticket->status_class ?? 'bg-yellow-500/20 text-yellow-300' }}">
                                        {{ ucfirst($ticket->status ?? 'pending') }}
                                    </span>
                                </div>
                                <span class="text-gray-400 text-sm">{{ optional($ticket->created_at ?? now())->format('M d, Y') }}</span>
                            </div>
                            <p class="text-gray-300 text-sm">{{ Str::limit($ticket->message ?? 'No message', 100) }}</p>
                            @if($ticket->response ?? false)
                                <div class="mt-3 pl-4 border-l-2 border-pink-500">
                                    <p class="text-pink-300 text-sm font-medium">Support Response:</p>
                                    <p class="text-gray-300 text-sm">{{ Str::limit($ticket->response, 100) }}</p>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <div class="text-6xl mb-4">💬</div>
                            <h3 class="text-xl font-semibold text-white mb-2">No Support Tickets</h3>
                            <p class="text-gray-400">You haven't submitted any support requests yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        
        <!-- Support Information -->
        <div class="space-y-6">
            <!-- Contact Information -->
            <div class="glass-effect rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Contact Information</h3>
                
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-pink-500/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-phone text-pink-400"></i>
                        </div>
                        <div>
                            <p class="text-white font-medium">Phone Support</p>
                            <p class="text-gray-300 text-sm">+94 11 234 5678</p>
                            <p class="text-gray-400 text-xs">Mon-Fri: 9AM-6PM</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-500/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-envelope text-blue-400"></i>
                        </div>
                        <div>
                            <p class="text-white font-medium">Email Support</p>
                            <p class="text-gray-300 text-sm">support@bloomfuture.lk</p>
                            <p class="text-gray-400 text-xs">Response within 24 hours</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-green-500/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-comments text-green-400"></i>
                        </div>
                        <div>
                            <p class="text-white font-medium">Live Chat</p>
                            <p class="text-gray-300 text-sm">Available 24/7</p>
                            <button onclick="openLiveChat()" class="text-green-400 text-xs hover:text-green-300 transition-colors">Start Chat</button>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-purple-500/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-map-marker-alt text-purple-400"></i>
                        </div>
                        <div>
                            <p class="text-white font-medium">Visit Us</p>
                            <p class="text-gray-300 text-sm">123 Flower Street</p>
                            <p class="text-gray-300 text-sm">Colombo 03, Sri Lanka</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- FAQ Quick Links -->
            <div class="glass-effect rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Frequently Asked Questions</h3>
                
                <div class="space-y-3">
                    <button onclick="toggleFAQ('faq1')" class="w-full text-left p-3 bg-white/5 hover:bg-white/10 rounded-lg transition-colors">
                        <div class="flex items-center justify-between">
                            <span class="text-white text-sm">How do I track my order?</span>
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </div>
                        <div id="faq1" class="hidden mt-2 text-gray-300 text-xs">
                            You can track your order by going to "My Orders" section in your dashboard or using the tracking number sent to your email.
                        </div>
                    </button>
                    
                    <button onclick="toggleFAQ('faq2')" class="w-full text-left p-3 bg-white/5 hover:bg-white/10 rounded-lg transition-colors">
                        <div class="flex items-center justify-between">
                            <span class="text-white text-sm">What is your return policy?</span>
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </div>
                        <div id="faq2" class="hidden mt-2 text-gray-300 text-xs">
                            We offer a 7-day return policy for fresh flowers and 14-day return policy for event decorations, provided they are in original condition.
                        </div>
                    </button>
                    
                    <button onclick="toggleFAQ('faq3')" class="w-full text-left p-3 bg-white/5 hover:bg-white/10 rounded-lg transition-colors">
                        <div class="flex items-center justify-between">
                            <span class="text-white text-sm">How do I change my delivery address?</span>
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </div>
                        <div id="faq3" class="hidden mt-2 text-gray-300 text-xs">
                            You can update your delivery address in your profile settings or contact us at least 24 hours before delivery.
                        </div>
                    </button>
                    
                    <button onclick="toggleFAQ('faq4')" class="w-full text-left p-3 bg-white/5 hover:bg-white/10 rounded-lg transition-colors">
                        <div class="flex items-center justify-between">
                            <span class="text-white text-sm">Do you offer same-day delivery?</span>
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </div>
                        <div id="faq4" class="hidden mt-2 text-gray-300 text-xs">
                            Yes, we offer same-day delivery for orders placed before 2 PM within Colombo area. Additional charges may apply.
                        </div>
                    </button>
                </div>
            </div>
            
            <!-- Emergency Contact -->
            <div class="glass-effect rounded-2xl p-6 border border-red-500/30">
                <h3 class="text-lg font-semibold text-red-400 mb-4">Emergency Contact</h3>
                
                <div class="space-y-3">
                    <p class="text-gray-300 text-sm">For urgent delivery issues or emergencies:</p>
                    
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-red-500/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-phone text-red-400 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-white font-medium">Emergency Hotline</p>
                            <p class="text-red-400 font-bold">+94 77 911 0000</p>
                        </div>
                    </div>
                    
                    <p class="text-gray-400 text-xs">Available 24/7 for urgent matters only</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleFAQ(faqId) {
        const faq = document.getElementById(faqId);
        const icon = faq.parentElement.querySelector('.fa-chevron-down');
        
        if (faq.classList.contains('hidden')) {
            faq.classList.remove('hidden');
            icon.classList.add('rotate-180');
        } else {
            faq.classList.add('hidden');
            icon.classList.remove('rotate-180');
        }
    }
    
    function openLiveChat() {
        // This would integrate with your live chat system
        showToast('Live chat feature coming soon!', 'info');
    }
    
    // Auto-expand FAQ if URL has hash
    document.addEventListener('DOMContentLoaded', function() {
        const hash = window.location.hash;
        if (hash && hash.startsWith('#faq')) {
            const faqId = hash.substring(1);
            toggleFAQ(faqId);
        }
    });
</script>
@endpush
@endsection
