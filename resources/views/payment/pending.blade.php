@extends('layout')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Pay with M-Pesa</h4>
                </div>
                <div class="card-body">
                    <p><strong>M-Pesa Phone Number</strong><br>{{ $phone }}</p>
                    <p>Enter your M-Pesa registered phone number</p>
                    <hr>
                    
                    <div id="payment-status">
                        <div class="alert alert-info">
                            <strong>Processing...</strong>
                            <p>Payment still pending. Please complete on your phone.</p>
                            <div class="spinner-border spinner-border-sm" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <span>Checking payment status...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function checkPaymentStatus(checkoutRequestId) {
    fetch('/mpesa/check-status', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            checkout_request_id: checkoutRequestId
        })
    })
    .then(response => response.json())
    .then(data => {
        console.log('Status Check Response:', data);
        
        if (data.success) {
            if (data.status === 'success') {
                // Redirect to success page
                window.location.href = data.redirect_url;
            } else if (data.status === 'failed') {
                // Show failure message
                document.getElementById('statusMessage').innerHTML = 
                    '<div class="alert alert-danger">' + data.message + '</div>';
            } else {
                // Still pending, check again after 5 seconds
                setTimeout(() => {
                    checkPaymentStatus(checkoutRequestId);
                }, 5000);
            }
        } else {
            // API error
            document.getElementById('statusMessage').innerHTML = 
                '<div class="alert alert-danger">' + data.message + '</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('statusMessage').innerHTML = 
            '<div class="alert alert-danger">Network error. Please check your connection.</div>';
    });
}
// Start checking payment status
setTimeout(checkPaymentStatus, 5000);
</script>
@endsection