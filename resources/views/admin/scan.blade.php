@extends('layout')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Scan Order QR Code</h4>
                </div>
                <div class="card-body text-center">
                    <div id="reader" width="400px"></div>
                    <div id="result" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
function onScanSuccess(decodedText, decodedResult) {
    // Handle the scanned data
    const orderData = JSON.parse(decodedText);
    
    fetch(`/admin/orders/${orderData.order_id}/verify`)
        .then(response => response.json())
        .then(data => {
            if (data.valid) {
                document.getElementById('result').innerHTML = `
                    <div class="alert alert-success">
                        <h5>Order Verified Successfully!</h5>
                        <p><strong>Order ID:</strong> #${data.order.id}</p>
                        <p><strong>Customer:</strong> ${data.order.phone}</p>
                        <p><strong>Amount Paid:</strong> KSh ${data.order.total_amount}</p>
                        <p><strong>Status:</strong> ${data.order.payment_status}</p>
                    </div>
                `;
            } else {
                document.getElementById('result').innerHTML = `
                    <div class="alert alert-danger">
                        <h5>Invalid Order</h5>
                        <p>${data.message}</p>
                    </div>
                `;
            }
        });
}

let html5QrcodeScanner = new Html5QrcodeScanner(
    "reader", { fps: 10, qrbox: 250 });
html5QrcodeScanner.render(onScanSuccess);
</script>
@endsection