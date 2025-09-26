@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">User Details</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Users
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>User Information</h5>
            </div>
            <div class="card-body text-center">
                <div class="mb-3">
                    <img src="https://ui-avatars.com/api/?name={{ $user->name }}&background=random&size=100" 
                         class="rounded-circle" alt="{{ $user->name }}">
                </div>
                <h4>{{ $user->name }}</h4>
                <p class="text-muted">{{ $user->email }}</p>
                
                <div class="d-flex justify-content-center mb-3">
                    <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'primary' }} me-2">
                        {{ ucfirst($user->role) }}
                    </span>
                    <span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">
                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                
                <p class="mb-1"><strong>Registered:</strong> {{ $user->created_at->format('M d, Y') }}</p>
                <p><strong>Last Login:</strong> {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Order History</h5>
            </div>
            <div class="card-body">
                @if($user->orders && $user->orders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($user->orders as $order)
                                    <tr>
                                        <td>#{{ $order->id }}</td>
                                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                                        <td>KSh {{ number_format($order->total_amount, 2) }}</td>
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
                    <p class="text-center">No orders found for this user.</p>
                @endif
            </div>
        </div>

        @if($user->complaints && $user->complaints->count() > 0)
        <div class="card mb-4">
            <div class="card-header">
                <h5>Complaint History</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Complaint ID</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->complaints as $complaint)
                                <tr>
                                    <td>#{{ $complaint->id }}</td>
                                    <td>{{ Str::limit($complaint->subject, 30) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $complaint->status == 'resolved' ? 'success' : ($complaint->status == 'in_progress' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($complaint->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $complaint->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
        
        <div class="card">
            <div class="card-header">
                <h5>Account Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2 d-md-flex">
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning me-md-2">
                        <i class="bi bi-pencil"></i> Edit User
                    </a>
                    @if($user->is_active)
                        <button class="btn btn-secondary me-md-2" 
                                data-bs-toggle="modal" 
                                data-bs-target="#statusModal"
                                data-user-id="{{ $user->id }}"
                                data-user-name="{{ $user->name }}"
                                data-action="suspend">
                            <i class="bi bi-lock"></i> Suspend Account
                        </button>
                    @else
                        <button class="btn btn-success me-md-2" 
                                data-bs-toggle="modal" 
                                data-bs-target="#statusModal"
                                data-user-id="{{ $user->id }}"
                                data-user-name="{{ $user->name }}"
                                data-action="activate">
                            <i class="bi bi-unlock"></i> Activate Account
                        </button>
                    @endif
                    <button class="btn btn-danger" 
                            data-bs-toggle="modal" 
                            data-bs-target="#deleteModal"
                            data-user-id="{{ $user->id }}"
                            data-user-name="{{ $user->name }}">
                        <i class="bi bi-trash"></i> Delete Account
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete user: <strong id="userName"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete User</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Status Toggle Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="statusModalLabel">Confirm Status Change</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to <span id="actionText"></span> user: <strong id="statusUserName"></strong>?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="statusForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-warning" id="statusSubmit">Confirm</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Delete Modal Script
    var deleteModal = document.getElementById('deleteModal')
    deleteModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget
        var userId = button.getAttribute('data-user-id')
        var userName = button.getAttribute('data-user-name')
        
        var modalBody = deleteModal.querySelector('.modal-body #userName')
        modalBody.textContent = userName
        
        var form = deleteModal.querySelector('#deleteForm')
        form.action = '{{ url("admin/users") }}/' + userId
    })
    
    // Status Modal Script
    var statusModal = document.getElementById('statusModal')
    statusModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget
        var userId = button.getAttribute('data-user-id')
        var userName = button.getAttribute('data-user-name')
        var action = button.getAttribute('data-action')
        
        var actionText = action === 'suspend' ? 'suspend' : 'activate'
        var modalTitle = statusModal.querySelector('.modal-title')
        var modalBody = statusModal.querySelector('.modal-body #actionText')
        var userNameSpan = statusModal.querySelector('.modal-body #statusUserName')
        var submitBtn = statusModal.querySelector('#statusSubmit')
        
        modalTitle.textContent = 'Confirm ' + actionText.charAt(0).toUpperCase() + actionText.slice(1)
        modalBody.textContent = actionText
        userNameSpan.textContent = userName
        
        if (action === 'suspend') {
            submitBtn.classList.remove('btn-success')
            submitBtn.classList.add('btn-warning')
            submitBtn.textContent = 'Suspend User'
        } else {
            submitBtn.classList.remove('btn-warning')
            submitBtn.classList.add('btn-success')
            submitBtn.textContent = 'Activate User'
        }
        
        var form = statusModal.querySelector('#statusForm')
        form.action = '{{ url("admin/users") }}/' + userId + '/toggle-status'
    })
</script>
@endpush