@extends('layout')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Order Details #{{ $order->id }}</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Order Information</h6>
                            <p><strong>Order ID:</strong> #{{ $order->id }}</p>
                            <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y H:i') }}</p>
                            <p><strong>Status:</strong> 
                                <span class="badge bg-success">{{ $order->status ?? 'Completed' }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6>Payment Information</h6>
                            <p><strong>Amount:</strong> KSh {{ number_format($order->total_amount, 2) }}</p>
                            <p><strong>Transaction ID:</strong> {{ $order->mpesa_transaction_id ?? 'N/A' }}</p>
                            <p><strong>Phone:</strong> {{ $order->phone }}</p>
                        </div>
                    </div>

                    @if($order->items && $order->items->count() > 0)
                    <div class="order-items">
                        <h6>Order Items</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td>{{ $item->product_name ?? 'Product' }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>KSh {{ number_format($item->price, 2) }}</td>
                                            <td>KSh {{ number_format($item->quantity * $item->price, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Total Amount:</strong></td>
                                        <td><strong>KSh {{ number_format($order->total_amount, 2) }}</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    @else
                    <div class="alert alert-info">
                        <p>No order items found.</p>
                    </div>
                    @endif

                    <div class="mt-4">
                        <a href="{{ route('payment.success', $order->id) }}" class="btn btn-success">
                            <i class="fas fa-receipt"></i> View Payment Receipt
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-secondary">
                            <i class="fas fa-home"></i> Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection