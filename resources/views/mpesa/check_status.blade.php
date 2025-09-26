@extends('layout')

@section('content')
<div class="container mx-auto px-6 py-12">
    <div class="max-w-md mx-auto bg-white rounded-xl shadow-lg p-6">
        <!-- Header -->
        <div class="text-center mb-6">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-blue-100 flex items-center justify-center">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">Payment Status</h1>
            <p class="text-gray-600 mt-2">Checking your M-Pesa payment</p>
        </div>

        <!-- Status Display -->
        <div id="statusContainer" class="text-center">
            <!-- Loading State -->
            <div id="loadingState" class="py-6">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
                <p class="text-gray-700 font-medium">Checking payment status...</p>
                <p class="text-sm text-gray-500 mt-2">Please wait while we verify your payment</p>
            </div>

            <!-- Success State -->
            <div id="successState" class="hidden py-6">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-green-100 flex items-center justify-center">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-green-600 mb-2">Payment Successful!</h3>
                <p class="text-gray-700 mb-4">Your payment has been confirmed successfully.</p>
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4 text-left">
                    <div class="grid grid-cols-2 gap-2 text-sm">
                        <span class="font-medium">Transaction ID:</span>
                        <span id="transactionId" class="font-mono">-</span>
                        
                        <span class="font-medium">Amount:</span>
                        <span id="transactionAmount">-</span>
                        
                        <span class="font-medium">Phone Number:</span>
                        <span id="transactionPhone">-</span>
                        
                        <span class="font-medium">Time:</span>
                        <span id="transactionTime">-</span>
                    </div>
                </div>
                <a href="{{ route('orders.show', '') }}/" id="orderLink" 
                   class="bg-green-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-green-700 inline-block">
                    View Order Details
                </a>
            </div>

            <!-- Pending State -->
            <div id="pendingState" class="hidden py-6">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-yellow-100 flex items-center justify-center">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-yellow-600 mb-2">Payment Pending</h3>
                <p class="text-gray-700 mb-4">Please complete the payment on your phone.</p>
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                    <ul class="text-sm text-yellow-800 space-y-2">
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z" clip-rule="evenodd"/>
                            </svg>
                            Check your phone for M-Pesa prompt
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z" clip-rule="evenodd"/>
                            </svg>
                            Enter your M-Pesa PIN when prompted
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z" clip-rule="evenodd"/>
                            </svg>
                            Wait for confirmation message
                        </li>
                    </ul>
                </div>
                <button id="retryCheck" 
                        class="bg-yellow-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-yellow-700">
                    Check Again
                </button>
            </div>

            <!-- Failed State -->
            <div id="failedState" class="hidden py-6">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-red-100 flex items-center justify-center">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-red-600 mb-2">Payment Failed</h3>
                <p id="errorMessage" class="text-gray-700 mb-4">There was an issue with your payment.</p>
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                    <p class="text-sm text-red-800">Please try again or contact support if the problem persists.</p>
                </div>
                <div class="space-y-3">
                    <button id="tryAgain" 
                            class="bg-red-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-red-700 w-full">
                        Try Payment Again
                    </button>
                    <a href="{{ route('menu.index') }}" 
                       class="bg-gray-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-700 inline-block w-full text-center">
                        Back to Menu
                    </a>
                </div>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="mt-8">
            <div class="flex justify-between text-sm text-gray-500 mb-2">
                <span>Payment Initiated</span>
                <span>Processing</span>
                <span>Completed</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div id="progressBar" class="bg-blue-600 h-2 rounded-full transition-all duration-500" style="width: 33%"></div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const checkoutRequestId = urlParams.get('checkout_request_id');
    const orderId = urlParams.get('order_id');
    
    const loadingState = document.getElementById('loadingState');
    const successState = document.getElementById('successState');
    const pendingState = document.getElementById('pendingState');
    const failedState = document.getElementById('failedState');
    const progressBar = document.getElementById('progressBar');
    const retryCheck = document.getElementById('retryCheck');
    const tryAgain = document.getElementById('tryAgain');
    
    let checkInterval;
    let checkCount = 0;
    const maxChecks = 30; // 5 minutes (30 checks * 10 seconds)

    function checkPaymentStatus() {
        if (checkCount >= maxChecks) {
            clearInterval(checkInterval);
            showFailedState('Payment check timeout. Please contact support.');
            return;
        }

        fetch('{{ route("mpesa.check-status") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                checkout_request_id: checkoutRequestId,
                order_id: orderId
            })
        })
        .then(response => response.json())
        .then(data => {
            checkCount++;
            
            if (data.success) {
                switch (data.status) {
                    case 'success':
                        clearInterval(checkInterval);
                        showSuccessState(data);
                        break;
                    case 'pending':
                        showPendingState();
                        progressBar.style.width = '66%';
                        break;
                    case 'failed':
                        clearInterval(checkInterval);
                        showFailedState(data.message || 'Payment failed');
                        break;
                }
            } else {
                clearInterval(checkInterval);
                showFailedState(data.message || 'Error checking payment status');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (checkCount >= maxChecks) {
                clearInterval(checkInterval);
                showFailedState('Network error. Please check your connection.');
            }
        });
    }

    function showSuccessState(data) {
        loadingState.classList.add('hidden');
        successState.classList.remove('hidden');
        progressBar.style.width = '100%';
        progressBar.classList.remove('bg-blue-600');
        progressBar.classList.add('bg-green-600');
        
        // Update transaction details
        if (data.transaction) {
            document.getElementById('transactionId').textContent = data.transaction.mpesa_receipt_number || '-';
            document.getElementById('transactionAmount').textContent = 'KSh ' + (data.transaction.amount ? data.transaction.amount.toLocaleString() : '0.00');
            document.getElementById('transactionPhone').textContent = data.transaction.phone || '-';
            document.getElementById('transactionTime').textContent = data.transaction.transaction_date ? 
                new Date(data.transaction.transaction_date).toLocaleString() : '-';
        }
        
        // Update order link
        if (data.order_id) {
            const orderLink = document.getElementById('orderLink');
            orderLink.href = '{{ route("orders.show", "") }}/' + data.order_id;
        }
        
        // Redirect to success page after 5 seconds
        setTimeout(() => {
            window.location.href = '{{ route("payment.success") }}?order_id=' + (data.order_id || orderId);
        }, 5000);
    }

    function showPendingState() {
        loadingState.classList.add('hidden');
        pendingState.classList.remove('hidden');
    }

    function showFailedState(message) {
        loadingState.classList.add('hidden');
        failedState.classList.remove('hidden');
        document.getElementById('errorMessage').textContent = message;
        progressBar.classList.remove('bg-blue-600');
        progressBar.classList.add('bg-red-600');
    }

    function hideAllStates() {
        loadingState.classList.add('hidden');
        successState.classList.add('hidden');
        pendingState.classList.add('hidden');
        failedState.classList.add('hidden');
    }

    function showLoadingState() {
        hideAllStates();
        loadingState.classList.remove('hidden');
        progressBar.style.width = '33%';
        progressBar.classList.remove('bg-green-600', 'bg-red-600');
        progressBar.classList.add('bg-blue-600');
    }

    // Event listeners
    retryCheck.addEventListener('click', function() {
        showLoadingState();
        checkPaymentStatus();
        // Continue checking
        checkInterval = setInterval(checkPaymentStatus, 10000);
    });

    tryAgain.addEventListener('click', function() {
        window.location.href = '{{ route("checkout") }}';
    });

    // Start checking on page load
    if (checkoutRequestId) {
        checkInterval = setInterval(checkPaymentStatus, 10000); // Check every 10 seconds
        checkPaymentStatus(); // Initial check
    } else {
        showFailedState('Invalid payment session. Please start over.');
    }
});
</script>
@endsection