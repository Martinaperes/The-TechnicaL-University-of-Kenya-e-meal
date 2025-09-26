<?php

namespace App\Http\Controllers;

use App\Models\Order;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function checkStatus($orderId)
    {
        $order = Order::findOrFail($orderId);
         // Debug the generated URL
    $redirectUrl = route('payment.success', ['order' => $order->id]);
    \Log::info("Redirect URL: " . $redirectUrl);

        // Check if payment is confirmed
        if ($order->mpesa_response_code === '0' || $order->payment_status === 'completed') {
        return response()->json([
            'status' => 'success',
            'redirect_url' => $redirectUrl,
            'debug_order_id'=> $order->id// Explicit parameter
        ]);
        }
        
        // Check if payment failed
        if ($order->payment_status === 'failed') {
            return response()->json([
                'status' => 'failed',
                'message' => 'Payment failed. Please try again.'
            ]);
        }
        
        // Still pending
        return response()->json([
            'status' => 'pending',
            'message' => 'Payment still pending...'
        ]);
    }
    
    public function showSuccess($orderId)
    {
          $order = Order::findOrFail($orderId);
        // Verify payment is actually successful
        if ($order->mpesa_response_code !== '0' && $order->payment_status !== 'completed') {
            return redirect()->route('payment.pending', $order->id)
                ->with('error', 'Payment not confirmed yet.');
        }
        
        // Generate QR code data
        $qrData = [
            'order_id' => $order->id,
            'customer_phone' => $order->phone,
            'amount' => $order->total_amount,
            'transaction_id' => $order->mpesa_transaction_id,
            'paid_at' => $order->updated_at->toISOString()
        ];
        
        $qrCode = QrCode::size(200)->generate(json_encode($qrData));
        
        return view('payment.success', compact('order', 'qrCode'));
    }
}