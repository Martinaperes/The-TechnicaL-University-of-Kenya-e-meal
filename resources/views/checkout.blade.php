@extends('layout')

@section('content')
<div class="container mx-auto px-6 py-12">
    <h2 class="text-3xl font-bold text-primary mb-8">Checkout</h2>

    @if(session('cart') && count(session('cart')) > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Cart Items -->
            <div>
                <h3 class="text-xl font-semibold mb-4">Your Order</h3>
                <ul class="space-y-4">
                    @php $total = 0; @endphp
                    @foreach(session('cart') as $id => $item)
                        <li class="flex justify-between p-4 bg-white rounded-xl shadow">
                            <span>{{ $item['name'] }} x {{ $item['quantity'] }}</span>
                            <span>KSh {{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                            @php $total += $item['price'] * $item['quantity']; @endphp
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4 font-bold text-lg">
                    Total: KSh {{ number_format($total, 2) }}
                </div>
            </div>

            <!-- Payment Form -->
            <div>
                <h3 class="text-xl font-semibold mb-4">Pay with M-Pesa</h3>
                <form id="paymentForm">
                    @csrf
                    <div class="mb-4">
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                            M-Pesa Phone Number
                        </label>
                        <input type="text" name="phone" placeholder="2547XXXXXXXX or 07XXXXXXXX" required
                            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-primary"
                            pattern="(2547\d{8}|07\d{8}|01\d{8})">
                        <p class="text-sm text-gray-500 mt-1">Enter your M-Pesa registered phone number</p>
                    </div>
                    
                    <button type="submit" id="payButton"
                        class="bg-accent text-white px-6 py-3 rounded-lg font-semibold hover:bg-accent-light w-full disabled:opacity-50">
                        Pay KSh {{ number_format($total, 2) }}
                    </button>
                </form>
                
                <!-- Payment Status -->
                <div id="paymentStatus" class="mt-4 hidden">
                    <div class="p-4 rounded-lg bg-blue-50 border border-blue-200">
                        <p id="statusMessage" class="text-blue-800"></p>
                        <div id="loadingSpinner" class="mt-2 hidden">
                            <div class="flex items-center">
                                <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-800"></div>
                                <span class="ml-2 text-blue-800">Checking payment status...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-12">
            <p class="text-lg text-gray-600">Your cart is empty.</p>
            <a href="{{ route('menu.index') }}" class="text-accent hover:underline mt-4 inline-block">
                Continue Shopping
            </a>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('paymentForm');
    const payButton = document.getElementById('payButton');
    const paymentStatus = document.getElementById('paymentStatus');
    const statusMessage = document.getElementById('statusMessage');
    const loadingSpinner = document.getElementById('loadingSpinner');
    let checkoutRequestId = null;
    let statusCheckInterval = null;

    // Check if the route is defined (fallback to direct URL if not)
    function getStatusCheckUrl() {
        try {
            // Try to use the named route
            return '{{ route("mpesa.check-status") }}';
        } catch (error) {
            // Fallback to direct URL if route is not defined
            console.warn('Route mpesa.check-status not defined, using direct URL');
            return '/mpesa/check-status';
        }
    }

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const phone = form.phone.value;
        
        // Disable button and show loading
        payButton.disabled = true;
        payButton.textContent = 'Processing...';

        try {
            // First create order
            const orderResponse = await fetch('{{ route("checkout.process") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({phone: phone})
            });

            // Check if response is JSON
            const contentType = orderResponse.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                const textResponse = await orderResponse.text();
                console.error('Non-JSON response:', textResponse);
                throw new Error('Server returned an invalid response. Please try again.');
            }

            const orderData = await orderResponse.json();
            
            if (!orderData.success) {
                throw new Error(orderData.message || 'Failed to create order');
            }

            // Then initiate payment
            const paymentResponse = await fetch('{{ route("mpesa.initiate") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    phone: phone,
                    order_id: orderData.order_id
                })
            });

            // Check if payment response is JSON
            const paymentContentType = paymentResponse.headers.get('content-type');
            if (!paymentContentType || !paymentContentType.includes('application/json')) {
                const textResponse = await paymentResponse.text();
                console.error('Non-JSON payment response:', textResponse);
                throw new Error('Payment service returned an invalid response.');
            }

            const paymentData = await paymentResponse.json();
            
            if (paymentData.success) {
                checkoutRequestId = paymentData.checkout_request_id;
                showStatus('Payment initiated! Check your phone to complete the payment.', 'info');
                
                // Start checking payment status
                startStatusChecking();
            } else {
                throw new Error(paymentData.message || 'Payment initiation failed');
            }

        } catch (error) {
            console.error('Payment error:', error);
            showStatus('Error: ' + error.message, 'error');
            payButton.disabled = false;
            payButton.textContent = `Pay KSh {{ number_format($total, 2) }}`;
        }
    });

    function showStatus(message, type = 'info') {
        statusMessage.textContent = message;
        paymentStatus.classList.remove('hidden');
        
        // Remove existing color classes
        paymentStatus.classList.remove('bg-blue-50', 'border-blue-200', 'bg-green-50', 'border-green-200', 'bg-red-50', 'border-red-200');
        statusMessage.classList.remove('text-blue-800', 'text-green-800', 'text-red-800');
        
        // Add appropriate color classes
        if (type === 'success') {
            paymentStatus.classList.add('bg-green-50', 'border-green-200');
            statusMessage.classList.add('text-green-800');
        } else if (type === 'error') {
            paymentStatus.classList.add('bg-red-50', 'border-red-200');
            statusMessage.classList.add('text-red-800');
        } else {
            paymentStatus.classList.add('bg-blue-50', 'border-blue-200');
            statusMessage.classList.add('text-blue-800');
        }
    }

    function startStatusChecking() {
        loadingSpinner.classList.remove('hidden');
        
        // Check status every 5 seconds
        statusCheckInterval = setInterval(async () => {
            try {
                const statusCheckUrl = getStatusCheckUrl();
                
                const response = await fetch(statusCheckUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        checkout_request_id: checkoutRequestId
                    })
                });

                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    console.warn('Status check returned non-JSON response');
                    return;
                }

                const data = await response.json();
                
                if (data.success && data.status === 'success') {
                    // Payment successful
                    clearInterval(statusCheckInterval);
                    loadingSpinner.classList.add('hidden');
                    showStatus('Payment completed successfully! Redirecting...', 'success');
                    
                    // Redirect to success page after 2 seconds
                    setTimeout(() => {
                        // Use direct URL as fallback
                        try {
                            window.location.href = '{{ route("payment.success") }}';
                        } catch (error) {
                            window.location.href = '/payment/success';
                        }
                    }, 2000);
                } else if (data.success && data.status === 'pending') {
                    // Still pending, continue checking
                    showStatus('Payment still pending. Please complete on your phone.', 'info');
                } else if (data.success && data.status === 'failed') {
                    // Payment failed
                    clearInterval(statusCheckInterval);
                    loadingSpinner.classList.add('hidden');
                    showStatus('Payment failed: ' + (data.message || 'Unknown error'), 'error');
                    payButton.disabled = false;
                    payButton.textContent = `Pay KSh {{ number_format($total, 2) }}`;
                }
            } catch (error) {
                console.error('Status check error:', error);
                showStatus('Error checking payment status. Please refresh the page.', 'error');
            }
        }, 5000); // Check every 5 seconds
    }

    // Cleanup interval when leaving page
    window.addEventListener('beforeunload', () => {
        if (statusCheckInterval) {
            clearInterval(statusCheckInterval);
        }
    });
});
</script>
@endsection