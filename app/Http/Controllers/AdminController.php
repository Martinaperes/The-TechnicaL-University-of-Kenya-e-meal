<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Complaint;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $usersCount = User::count();
        $menuItemsCount = MenuItem::count();
        $ordersCount = Order::count();
        $pendingOrdersCount = Order::where('status', 'pending')->count();
        $pendingComplaintsCount = Complaint::where('status', 'pending')->count();
        
        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $recentComplaints = Complaint::latest()->take(5)->get();
        
        return view('admin.dashboard', compact(
            'usersCount', 
            'menuItemsCount', 
            'ordersCount', 
            'pendingOrdersCount',
            'pendingComplaintsCount',
            'recentOrders',
            'recentComplaints'
        ));
    }
    
    public function users()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }
    
    public function showUser(User $user)
    {
        $user->load('orders.orderItems.menuItem');
        return view('admin.users.show', compact('user'));
    }
    
    public function menuItems()
    {
    $menuItems = MenuItem::with('category')->latest()->paginate(10);
    $categories = Category::all(); // Make sure this line exists
    return view('admin.menu.index', compact('menuItems', 'categories'));
}
    
    
    public function createMenuItem()
    {
        $categories = Category::all();
        return view('admin.menu.create', compact('categories'));
    }
    
    public function storeMenuItem(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'is_available' => 'boolean'
        ]);
        
        MenuItem::create($validated);
        
        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu item created successfully.');
    }
    
    public function editMenuItem(MenuItem $menuItem)
    {
        $categories = Category::all();
        return view('admin.menu.edit', compact('menuItem', 'categories'));
    }
    
    public function updateMenuItem(Request $request, MenuItem $menuItem)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'is_available' => 'boolean'
        ]);
        
        $menuItem->update($validated);
        
        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu item updated successfully.');
    }
    
    public function destroyMenuItem(MenuItem $menuItem)
    {
        $menuItem->delete();
        
        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu item deleted successfully.');
    }
    
    public function orders()
    {
        $orders = Order::with(['user', 'orderItems.menuItem'])
            ->latest()
            ->paginate(10);
            
        return view('admin.orders.index', compact('orders'));
    }
    
    public function showOrder(Order $order)
    {
        $order->load(['user', 'orderItems.menuItem']);
        return view('admin.orders.show', compact('order'));
    }
    
    public function updateOrderStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,paid,completed'
        ]);
        
        $order->update($validated);
        
        return redirect()->back()
            ->with('success', 'Order status updated successfully.');
    }
    
    public function complaints()
    {
        $complaints = Complaint::with('user')->latest()->paginate(10);
        return view('admin.complaints.index', compact('complaints'));
    }
    
    public function updateComplaintStatus(Request $request, Complaint $complaint)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,resolved',
            'admin_notes' => 'nullable|string'
        ]);
        
        if ($request->status === 'resolved') {
            $validated['resolved_at'] = now();
        }
        
        $complaint->update($validated);
        
        return redirect()->back()
            ->with('success', 'Complaint status updated successfully.');
    }
    
    public function reports()
    {
        // Basic reports data
        $ordersByStatus = Order::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->get();
            
        $topMenuItems = MenuItem::withCount('orderItems')
            ->orderBy('order_items_count', 'desc')
            ->take(5)
            ->get();
            
        return view('admin.reports.index', compact('ordersByStatus', 'topMenuItems'));
    }
}         