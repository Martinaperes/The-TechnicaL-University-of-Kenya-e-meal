@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary">Share</button>
            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle">
            <i class="bi bi-calendar"></i> This week
        </button>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3 dashboard-card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Total Users</h5>
                        <p class="card-text display-4">{{ $usersCount }}</p>
                    </div>
                    <div>
                        <i class="bi bi-people display-4 opacity-50"></i>
                    </div>
                </div>
                <a href="{{ route('admin.users.index') }}" class="text-white small">View Details <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3 dashboard-card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Menu Items</h5>
                        <p class="card-text display-4">{{ $menuItemsCount }}</p>
                    </div>
                    <div>
                        <i class="bi bi-menu-button display-4 opacity-50"></i>
                    </div>
                </div>
                <a href="{{ route('admin.menu.index') }}" class="text-white small">View Details <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3 dashboard-card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Total Orders</h5>
                        <p class="card-text display-4">{{ $ordersCount }}</p>
                    </div>
                    <div>
                        <i class="bi bi-cart display-4 opacity-50"></i>
                    </div>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="text-white small">View Details <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3 dashboard-card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Pending Orders</h5>
                        <p class="card-text display-4">{{ $pendingOrdersCount }}</p>
                    </div>
                    <div>
                        <i class="bi bi-clock-history display-4 opacity-50"></i>
                    </div>
                </div>
                <a href="{{ route('admin.orders.index') }}?status=pending" class="text-white small">View Details <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Recent Orders</h5>
            </div>
            <div class="card-body">
                @if($recentOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                    <tr>
                                        <td>#{{ $order->id }}</td>
                                        <td>{{ $order->user->name }}</td>
                                        <td>KSh {{ number_format($order->total_amount, 2) }}</td>
                                        <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : 'info') }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p>No recent orders found.</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.menu.create') }}" class="btn btn-primary mb-2">
                        <i class="bi bi-plus-circle"></i> Add Menu Item
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-success mb-2">
                        <i class="bi bi-cart-check"></i> Process Orders
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-info mb-2">
                        <i class="bi bi-graph-up"></i> Generate Reports
                    </a>
                    <a href="{{ route('admin.complaints.index') }}" class="btn btn-warning">
                        <i class="bi bi-exclamation-triangle"></i> View Complaints
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5>System Status</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <span class="fw-bold">Users Online:</span> 
                    <span class="badge bg-success">15</span>
                </div>
                <div class="mb-3">
                    <span class="fw-bold">System Load:</span> 
                    <span class="badge bg-success">Normal</span>
                </div>
                <div>
                    <span class="fw-bold">Last Updated:</span> 
                    <span>{{ now()->format('M d, Y H:i') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection