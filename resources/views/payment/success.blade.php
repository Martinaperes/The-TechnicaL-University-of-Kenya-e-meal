@extends('layout')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4>Payment Successful!</h4>
                </div>
                <div class="card-body text-center">
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle fa-3x mb-3"></i>
                        <h5>Payment Confirmed</h5>
                        <p>Your payment has been processed successfully.</p>
                    </div>
                    
                    <div class="order-number-section mb-4">
                        <h6>Order Number</h6>
                        <div class="bg-light p-3 rounded">
                            <h3 class="text-primary font-weight-bold">{{ $order->order_number }}</h3>
                        </div>
                        <p class="text-muted mt-2">Use this order number for verification</p>
                    </div>
                    
                    <div class="order-details mt-4">
                        <h6>Order Details:</h6>
                        <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                        <p><strong>Amount:</strong> KSh {{ number_format($order->total, 2) }}</p>
                        <p><strong>Transaction ID:</strong> {{ $order->mpesa_transaction_id }}</p>
                        <p><strong>Phone:</strong> {{ $order->phone }}</p>
                        <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y H:i') }}</p>
                    </div>
                    
                    <div class="mt-4">
                       
                        <a href="{{ route('home') }}" class="btn btn-secondary">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection