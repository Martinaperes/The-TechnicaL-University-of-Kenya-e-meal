@extends('admin.layout')

@section('content')
@php
    // Calculate subtotal from order items
    $subtotal = $order->orderItems->sum(function($item) {
        return ($item->price ?? 0) * ($item->quantity ?? 0);
    });
    
    // Use calculated subtotal or fallback to order total_amount
    $displaySubtotal = $subtotal > 0 ? $subtotal : ($order->total_amount ?? 0);
    $displayTotal = ($order->total_amount ?? 0) > 0 ? $order->total_amount : $subtotal;
@endphp

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Order Details</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary me-2">
            <i class="bi bi-arrow-left"></i> Back to Orders
        </a>
        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
            <i class="bi bi-printer"></i> Print
        </button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <!-- Order Information -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="bi bi-receipt me-2"></i>Order #{{ $order->id }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="border-bottom pb-2">Order Information</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="40%"><strong>Order ID:</strong></td>
                                <td>#{{ $order->id }}</td>
                            </tr>
                            <tr>
                                <td><strong>Order Date:</strong></td>
                                <td>{{ $order->created_at->format('M d, Y \a\t H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Last Updated:</strong></td>
                                <td>{{ $order->updated_at->format('M d, Y \a\t H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : ($order->status == 'cancelled' ? 'danger' : 'info')) }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Total Amount:</strong></td>
                                <td class="fw-bold text-primary fs-6">KSh {{ number_format($displayTotal, 2) }}</td>
                            </tr>
                            @if($order->cancellation_reason)
                            <tr>
                                <td><strong>Cancellation Reason:</strong></td>
                                <td class="text-danger">{{ $order->cancellation_reason }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="border-bottom pb-2">Customer Information</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="40%"><strong>Name:</strong></td>
                                <td>{{ $order->user->name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td>{{ $order->user->email ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Phone:</strong></td>
                                <td>{{ $order->user->phone ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Customer Since:</strong></td>
                                <td>{{ $order->user->created_at->format('M d, Y') ?? 'N/A' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="bi bi-cart me-2"></i>Order Items 
                    <span class="badge bg-primary ms-2">{{ $order->orderItems->count() }} items</span>
                </h5>
            </div>
            <div class="card-body p-0">
                @if($order->orderItems->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th width="45%">Item</th>
                                <th width="15%">Unit Price</th>
                                <th width="15%">Quantity</th>
                                <th width="25%">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if(isset($item->menuItem->image) && $item->menuItem->image)
                                                <img src="{{ asset('storage/' . $item->menuItem->image) }}" 
                                                     alt="{{ $item->menuItem->name }}" 
                                                     class="rounded me-3" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                     style="width: 50px; height: 50px;">
                                                    <i class="bi bi-egg-fried text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h6 class="mb-0">{{ $item->menuItem->name ?? 'Item Not Available' }}</h6>
                                                @if(isset($item->menuItem->description) && $item->menuItem->description)
                                                    <small class="text-muted">{{ Str::limit($item->menuItem->description, 50) }}</small>
                                                @endif
                                                @if(!isset($item->menuItem->name))
                                                    <small class="text-danger">Menu item may have been deleted</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-bold">KSh {{ number_format($item->price ?? 0, 2) }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $item->quantity ?? 0 }}</span>
                                    </td>
                                    <td class="fw-bold text-success">
                                        KSh {{ number_format(($item->price ?? 0) * ($item->quantity ?? 0), 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-dark">
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Subtotal:</td>
                                <td class="fw-bold">KSh {{ number_format($displaySubtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Tax (0%):</td>
                                <td class="fw-bold">KSh 0.00</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Delivery Fee:</td>
                                <td class="fw-bold">KSh 0.00</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end fw-bold fs-5">Grand Total:</td>
                                <td class="fw-bold text-primary fs-5">KSh {{ number_format($displayTotal, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="bi bi-cart-x text-muted" style="font-size: 3rem;"></i>
                    <h5 class="mt-3 text-muted">No items found in this order</h5>
                    <p class="text-muted">This order doesn't contain any items.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Order Actions & Timeline -->
    <div class="col-lg-4">
        <!-- Order Actions -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="bi bi-gear me-2"></i>Order Actions
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="mb-4">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label for="status" class="form-label fw-bold">Update Order Status</label>
                        <select class="form-select" id="status" name="status" {{ $order->status == 'cancelled' ? 'disabled' : '' }}>
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>🟡 Pending</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>🔵 Processing</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>🟢 Completed</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>🔴 Cancelled</option>
                        </select>
                        @if($order->status == 'cancelled')
                        <small class="text-muted">Cancelled orders cannot be updated.</small>
                        @endif
                    </div>
                    <button type="submit" class="btn btn-primary w-100" {{ $order->status == 'cancelled' ? 'disabled' : '' }}>
                        <i class="bi bi-check-circle me-2"></i>Update Status
                    </button>
                </form>

                <div class="d-grid gap-2">
                    @if($order->status != 'cancelled')
                    <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#cancelOrderModal">
                        <i class="bi bi-x-circle me-2"></i>Cancel Order
                    </button>
                    @endif
                    <a href="mailto:{{ $order->user->email ?? '#' }}" class="btn btn-outline-primary">
                        <i class="bi bi-envelope me-2"></i>Contact Customer
                    </a>
                    <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-outline-warning">
                        <i class="bi bi-pencil me-2"></i>Edit Order
                    </a>
                </div>

                <!-- Quick Stats -->
                <div class="mt-4 pt-3 border-top">
                    <h6 class="fw-bold">Order Summary</h6>
                    <div class="row text-center">
                        <div class="col-6 mb-2">
                            <div class="border rounded p-2 bg-light">
                                <div class="fw-bold text-primary">{{ $order->orderItems->count() }}</div>
                                <small>Total Items</small>
                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="border rounded p-2 bg-light">
                                <div class="fw-bold text-success">{{ $order->orderItems->sum('quantity') }}</div>
                                <small>Total Quantity</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Timeline -->
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="bi bi-clock-history me-2"></i>Order Timeline
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item {{ in_array($order->status, ['pending', 'processing', 'completed', 'cancelled']) ? 'completed' : '' }}">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Order Placed</h6>
                            <small class="text-muted">{{ $order->created_at->format('M d, Y H:i') }}</small>
                        </div>
                    </div>
                    
                    <div class="timeline-item {{ in_array($order->status, ['processing', 'completed']) ? 'completed' : '' }}">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Order Confirmed</h6>
                            <small class="text-muted">
                                @if(in_array($order->status, ['processing', 'completed']))
                                    {{ $order->updated_at->format('M d, Y H:i') }}
                                @else
                                    Pending
                                @endif
                            </small>
                        </div>
                    </div>
                    
                    <div class="timeline-item {{ $order->status == 'completed' ? 'completed' : '' }}">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Order Completed</h6>
                            <small class="text-muted">
                                @if($order->status == 'completed')
                                    {{ $order->updated_at->format('M d, Y H:i') }}
                                @else
                                    Pending
                                @endif
                            </small>
                        </div>
                    </div>

                    @if($order->status == 'cancelled')
                    <div class="timeline-item completed">
                        <div class="timeline-marker bg-danger"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1 text-danger">Order Cancelled</h6>
                            <small class="text-muted">{{ $order->updated_at->format('M d, Y H:i') }}</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

       
    </div>
</div>

<!-- Cancel Order Modal -->
@if($order->status != 'cancelled')
<div class="modal fade" id="cancelOrderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>Cancel Order
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Warning:</strong> This action cannot be undone. The customer will be notified.
                </div>
                <form id="cancelOrderForm" action="{{ route('admin.orders.cancel', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label for="cancelReason" class="form-label fw-bold">Reason for cancellation</label>
                        <textarea class="form-control" id="cancelReason" name="reason" rows="3" 
                                  placeholder="Please provide a reason for cancelling this order..." required></textarea>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="notifyCustomer" name="notify_customer" checked>
                        <label class="form-check-label" for="notifyCustomer">
                            Notify customer via email
                        </label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" form="cancelOrderForm" class="btn btn-danger">
                    <i class="bi bi-x-circle me-2"></i>Cancel Order
                </button>
            </div>
        </div>
    </div>
</div>
@endif

<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }
    .timeline-marker {
        position: absolute;
        left: -30px;
        top: 0;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #dee2e6;
        border: 3px solid white;
        z-index: 2;
    }
    .timeline-item.completed .timeline-marker {
        background: #198754;
    }
    .timeline-item:not(:last-child):after {
        content: '';
        position: absolute;
        left: -21px;
        top: 20px;
        bottom: -20px;
        width: 2px;
        background: #dee2e6;
    }
    .timeline-content h6 {
        font-size: 0.9rem;
        margin-bottom: 5px;
    }
    
    @media print {
        .btn-toolbar, .card-header .btn, .timeline-marker {
            display: none !important;
        }
        .card {
            border: 1px solid #000 !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-focus on cancel reason textarea when modal opens
        $('#cancelOrderModal').on('shown.bs.modal', function () {
            $('#cancelReason').focus();
        });

        // Confirm before deleting
        const deleteForms = document.querySelectorAll('form[action*="destroy"]');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Are you sure you want to delete this order? This action cannot be undone.')) {
                    e.preventDefault();
                }
            });
        });
    });
</script>
@endsection