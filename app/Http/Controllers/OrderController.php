<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function show(Order $order)
    {
        // Add authorization if needed (e.g., user can only view their own orders)
        if (auth()->id() !== $order->user_id) {
           abort(403);
         }
        
        return view('orders.show', compact('order'));
    }
     public function index()
    {
        $orders = Order::with(['user', 'orderItems'])
            ->latest()
            ->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Display the specified order (admin view)
     */
    public function adminshow(Order $order)
{
    // Eager load relationships to avoid N+1 queries
    $order->load(['orderItems.menuItem', 'user']);
    
    // Debug information - remove this after testing
    \Log::info('Order Debug:', [
        'order_id' => $order->id,
        'total_amount' => $order->total_amount,
        'order_items_count' => $order->orderItems->count(),
        'order_items' => $order->orderItems->map(function($item) {
            return [
                'name' => $item->menuItem->name ?? 'N/A',
                'price' => $item->price,
                'quantity' => $item->quantity,
                'subtotal' => $item->price * $item->quantity
            ];
        }),
        'calculated_total' => $order->orderItems->sum(function($item) {
            return $item->price * $item->quantity;
        })
    ]);
    
    return view('admin.orders.show', compact('order'));
}
    /**
     * Update order status
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Order status updated successfully.');
    }

    /**
     * Cancel order
     */
    public function cancel(Request $request, Order $order)
    {
        $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        $order->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->reason
        ]);

        return redirect()->back()->with('success', 'Order has been cancelled.');
    }

    /**
     * Show the form for editing the specified order
     */
    public function edit(Order $order)
    {
        $order->load(['orderItems.menuItem', 'user']);
        return view('admin.orders.edit', compact('order'));
    }

    /**
     * Update the specified order
     */
    public function update(Request $request, Order $order)
{
    $request->validate([
        'status' => 'required|in:pending,processing,completed,cancelled',
        'total_amount' => 'required|numeric|min:0',
        'cancellation_reason' => 'nullable|string|max:500'
    ]);

    $updateData = [
        'status' => $request->status,
        'total_amount' => $request->total_amount
    ];

    if ($request->has('cancellation_reason')) {
        $updateData['cancellation_reason'] = $request->cancellation_reason;
    }

    $order->update($updateData);

    return redirect()->route('admin.orders.show', $order)
        ->with('success', 'Order updated successfully.');
}

    /**
     * Remove the specified order
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order deleted successfully.');
    }
}