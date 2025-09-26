@extends('admin.layout')

@section('content')
@php
    // Calculate current subtotal for comparison
    $currentSubtotal = $order->orderItems->sum(function($item) {
        return ($item->price ?? 0) * ($item->quantity ?? 0);
    });
@endphp

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Order #{{ $order->id }}</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary me-2">
            <i class="bi bi-arrow-left"></i> Back to Order
        </a>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-list"></i> All Orders
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>Please fix the following errors:
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="bi bi-pencil-square me-2"></i>Edit Order Details
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label fw-bold">Order Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>🟡 Pending</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>🔵 Processing</option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>🟢 Completed</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>🔴 Cancelled</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="total_amount" class="form-label fw-bold">Total Amount (KSh)</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="total_amount" 
                                       name="total_amount" value="{{ old('total_amount', $order->total_amount) }}" required>
                                <small class="text-muted">Current calculated subtotal: KSh {{ number_format($currentSubtotal, 2) }}</small>
                            </div>
                        </div>
                    </div>

                    @if($order->cancellation_reason)
                    <div class="mb-3">
                        <label for="cancellation_reason" class="form-label fw-bold">Cancellation Reason</label>
                        <textarea class="form-control" id="cancellation_reason" name="cancellation_reason" 
                                  rows="3" placeholder="Reason for cancellation...">{{ old('cancellation_reason', $order->cancellation_reason) }}</textarea>
                    </div>
                    @endif

                    <div class="border-top pt-3 mt-3">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-check-circle me-2"></i>Update Order
                        </button>
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Order Items Management -->
        <div class="card mt-4">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-cart me-2"></i>Order Items
                    <span class="badge bg-primary ms-2">{{ $order->orderItems->count() }} items</span>
                </h5>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addItemModal">
                    <i class="bi bi-plus-circle me-1"></i>Add Item
                </button>
            </div>
            <div class="card-body p-0">
                @if($order->orderItems->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Item</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Actions</th>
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
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px;">
                                                    <i class="bi bi-egg-fried text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h6 class="mb-0 small">{{ $item->menuItem->name ?? 'Item Not Available' }}</h6>
                                                @if(!isset($item->menuItem->name))
                                                    <small class="text-danger">Menu item deleted</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" min="0" 
                                               class="form-control form-control-sm price-input" 
                                               value="{{ $item->price }}" 
                                               data-item-id="{{ $item->id }}"
                                               style="width: 100px;">
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm" style="width: 120px;">
                                            <button class="btn btn-outline-secondary quantity-decrease" 
                                                    type="button" data-item-id="{{ $item->id }}">-</button>
                                            <input type="number" class="form-control text-center quantity-input" 
                                                   value="{{ $item->quantity }}" min="1" 
                                                   data-item-id="{{ $item->id }}">
                                            <button class="btn btn-outline-secondary quantity-increase" 
                                                    type="button" data-item-id="{{ $item->id }}">+</button>
                                        </div>
                                    </td>
                                    <td class="fw-bold item-total" data-item-id="{{ $item->id }}">
                                        KSh {{ number_format($item->price * $item->quantity, 2) }}
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-danger remove-item" 
                                                data-item-id="{{ $item->id }}"
                                                data-item-name="{{ $item->menuItem->name ?? 'Unknown Item' }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-success update-item d-none" 
                                                data-item-id="{{ $item->id }}">
                                            <i class="bi bi-check"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="bi bi-cart-x text-muted" style="font-size: 3rem;"></i>
                    <h5 class="mt-3 text-muted">No items in this order</h5>
                    <p class="text-muted">Add items using the button above.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Order Summary & Quick Actions -->
    <div class="col-lg-4">
        <!-- Order Summary -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="bi bi-receipt me-2"></i>Order Summary
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-6">
                        <small class="text-muted">Items Count:</small>
                        <div class="fw-bold text-primary">{{ $order->orderItems->count() }}</div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Total Quantity:</small>
                        <div class="fw-bold text-success">{{ $order->orderItems->sum('quantity') }}</div>
                    </div>
                </div>
                
                <div class="border-top pt-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span class="fw-bold" id="summary-subtotal">KSh {{ number_format($currentSubtotal, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax (0%):</span>
                        <span>KSh 0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Delivery Fee:</span>
                        <span>KSh 0.00</span>
                    </div>
                    <div class="d-flex justify-content-between border-top pt-2">
                        <strong>Grand Total:</strong>
                        <strong class="text-primary" id="summary-total">KSh {{ number_format($order->total_amount, 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="bi bi-lightning me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-primary">
                        <i class="bi bi-eye me-2"></i>View Order
                    </a>
                    <button class="btn btn-outline-warning" onclick="recalculateTotal()">
                        <i class="bi bi-calculator me-2"></i>Recalculate Total
                    </button>
                    <button class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#emailCustomerModal">
                        <i class="bi bi-envelope me-2"></i>Email Customer
                    </button>
                    @if($order->status != 'cancelled')
                    <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#cancelOrderModal">
                        <i class="bi bi-x-circle me-2"></i>Cancel Order
                    </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="card mt-4">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="bi bi-clock-history me-2"></i>Recent Activity
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline-small">
                    <div class="activity-item">
                        <small class="text-muted">{{ $order->created_at->format('M d, Y H:i') }}</small>
                        <p class="mb-1 small">Order created</p>
                    </div>
                    <div class="activity-item">
                        <small class="text-muted">{{ $order->updated_at->format('M d, Y H:i') }}</small>
                        <p class="mb-1 small">Last updated</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Item Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Item to Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="menuItemSearch" class="form-label">Search Menu Items</label>
                    <input type="text" class="form-control" id="menuItemSearch" placeholder="Type to search menu items...">
                </div>
                
                <div class="row" id="menuItemsList">
                    <!-- Menu items will be loaded here via AJAX -->
                    <div class="col-12 text-center py-3">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Loading menu items...</p>
                    </div>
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
                <form action="{{ route('admin.orders.cancel', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="alert alert-warning">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Warning:</strong> This action cannot be undone.
                    </div>
                    <div class="mb-3">
                        <label for="cancelReason" class="form-label fw-bold">Reason for cancellation</label>
                        <textarea class="form-control" id="cancelReason" name="reason" rows="3" required></textarea>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-x-circle me-2"></i>Cancel Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Email Customer Modal -->
<div class="modal fade" id="emailCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Email Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    This will open your default email client.
                </div>
                <div class="text-center">
                    <a href="mailto:{{ $order->user->email }}?subject=Regarding your order #{{ $order->id }}&body=Dear {{ $order->user->name }}," 
                       class="btn btn-primary">
                        <i class="bi bi-envelope me-2"></i>Open Email
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .timeline-small .activity-item {
        border-left: 2px solid #dee2e6;
        padding-left: 15px;
        margin-bottom: 15px;
    }
    .timeline-small .activity-item:before {
        content: '';
        width: 8px;
        height: 8px;
        background: #6c757d;
        border-radius: 50%;
        position: absolute;
        left: 0;
        margin-top: 5px;
    }
    .price-input, .quantity-input {
        max-width: 100px;
    }
    .input-group-sm {
        max-width: 120px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quantity controls
    document.querySelectorAll('.quantity-increase').forEach(button => {
        button.addEventListener('click', function() {
            const itemId = this.dataset.itemId;
            const input = document.querySelector(`.quantity-input[data-item-id="${itemId}"]`);
            input.value = parseInt(input.value) + 1;
            updateItemTotal(itemId);
        });
    });

    document.querySelectorAll('.quantity-decrease').forEach(button => {
        button.addEventListener('click', function() {
            const itemId = this.dataset.itemId;
            const input = document.querySelector(`.quantity-input[data-item-id="${itemId}"]`);
            if (input.value > 1) {
                input.value = parseInt(input.value) - 1;
                updateItemTotal(itemId);
            }
        });
    });

    // Price and quantity input changes
    document.querySelectorAll('.price-input, .quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            const itemId = this.dataset.itemId;
            updateItemTotal(itemId);
        });
    });

    // Remove item
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function() {
            const itemId = this.dataset.itemId;
            const itemName = this.dataset.itemName;
            
            if (confirm(`Are you sure you want to remove "${itemName}" from this order?`)) {
                // AJAX call to remove item would go here
                console.log('Remove item:', itemId);
            }
        });
    });

    function updateItemTotal(itemId) {
        const price = parseFloat(document.querySelector(`.price-input[data-item-id="${itemId}"]`).value) || 0;
        const quantity = parseInt(document.querySelector(`.quantity-input[data-item-id="${itemId}"]`).value) || 0;
        const total = price * quantity;
        
        document.querySelector(`.item-total[data-item-id="${itemId}"]`).textContent = 
            'KSh ' + total.toFixed(2);
        
        recalculateSummary();
    }

    function recalculateSummary() {
        let subtotal = 0;
        document.querySelectorAll('.item-total').forEach(element => {
            const totalText = element.textContent.replace('KSh ', '');
            subtotal += parseFloat(totalText) || 0;
        });
        
        document.getElementById('summary-subtotal').textContent = 'KSh ' + subtotal.toFixed(2);
        document.getElementById('summary-total').textContent = 'KSh ' + subtotal.toFixed(2);
        
        // Update the total amount input field
        document.getElementById('total_amount').value = subtotal.toFixed(2);
    }

    window.recalculateTotal = recalculateSummary;

    // Load menu items for add item modal
    $('#addItemModal').on('shown.bs.modal', function () {
        // AJAX call to load menu items would go here
        setTimeout(() => {
            document.getElementById('menuItemsList').innerHTML = `
                <div class="col-12 text-center py-3">
                    <p class="text-muted">Menu items loading functionality would be implemented here.</p>
                    <small class="text-muted">This would typically load available menu items via AJAX.</small>
                </div>
            `;
        }, 1000);
    });
});
</script>
@endsection