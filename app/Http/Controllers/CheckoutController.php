<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'Your cart is empty.');
        }

        return view('checkout', compact('cart'));
    }

   public function process(Request $request)
{
    // Create order first
    $cart = session('cart', []);
    $total = 0;
    
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    function generateOrderNumber() {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $code = '';
    
    for ($i = 0; $i < 3; $i++) {
        $code .= $characters[rand(0, strlen($characters) - 1)];
    }
    
    return 'TC-' . $code;
}

    // Create order with your existing column names
    $order = Order::create([
        'user_id' => auth()->id(),
        'total' => $total, // Use 'total' instead of 'total_amount'
        'status' => 'pending',
        'order_number' => generateOrderNumber(),
    ]);

    // Create order items
    foreach ($cart as $id => $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $id,
            'quantity' => $item['quantity'],
            'price' => $item['price'],
        ]);
    }

    // Store order ID in session for payment processing
    session(['current_order_id' => $order->id]);

    return response()->json([
        'success' => true,
        'order_id' => $order->id,
        'message' => 'Order created successfully. Proceed with payment.'
    ]);
}
}