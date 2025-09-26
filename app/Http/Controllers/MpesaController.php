<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class MpesaController extends Controller
{
    private $initiateUrl = 'https://tuk.onenetwork-system.com/mpesa/v1/initiate.php';
    private $statusCheckUrl = 'https://tuk.onenetwork-system.com/mpesa/v1/statuscheck.php';

    public function initiatePayment(Request $request)
    {
        $request->validate([
    'phone' => 'required|string|min:10|max:12', // CORRECT (use colons)
    'order_id' => 'required|exists:orders,id'
]);

        $order = Order::findOrFail($request->order_id);
        $user = auth()->user();

        // Format phone number (ensure it starts with 254)
        $phone = $this->formatPhoneNumber($request->phone);

        $payload = [
            'name' => $user->name,
            'phone' => $phone,
            'amount' => $order->total_amount // Add amount to payload
        ];

        Log::info('MPesa Initiate Request:', $payload);

        try {
            $response = Http::timeout(30)->post($this->initiateUrl, $payload);
            
            Log::info('MPesa Initiate Response:', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                // Check if the API returned success
                if (isset($data['CheckoutRequestID'])) {
                    // Save checkout request ID to order
                    $order->update([
                        'checkout_request_id' => $data['CheckoutRequestID'],
                        'merchant_request_id' => $data['MerchantRequestID'] ?? null,
                        'mpesa_response_code' => $data['ResponseCode'] ?? null
                    ]);

                    return response()->json([
                        'success' => true,
                        'message' => 'Payment initiated successfully. Check your phone to complete payment.',
                        'checkout_request_id' => $data['CheckoutRequestID']
                    ]);
                } else {
                    throw new \Exception($data['errorMessage'] ?? 'Invalid response from payment gateway');
                }
            } else {
                $errorBody = $response->body();
                throw new \Exception('HTTP Error: ' . $response->status() . ' - ' . $errorBody);
            }
        } catch (\Exception $e) {
            Log::error('MPesa Initiate Error:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Payment service error: ' . $e->getMessage()
            ], 500);
        }
    }
public function checkPaymentStatus(Request $request)
{
    $request->validate([
        'checkout_request_id' => 'required|string'
    ]);

    Log::info('MPesa Status Check Request:', ['checkout_request_id' => $request->checkout_request_id]);

    try {
        $payload = [
            'CheckoutRequestID' => $request->checkout_request_id
        ];

        $response = Http::timeout(30)->post($this->statusCheckUrl, $payload);
        
        Log::info('MPesa Status Check Full Response:', [
            'status_code' => $response->status(),
            'headers' => $response->headers(),
            'body' => $response->body()
        ]);

        if ($response->successful()) {
            $data = $response->json();
            
            Log::info('MPesa Status Check Parsed Data:', $data);
            
            // Find order by checkout request ID
            $order = Order::where('checkout_request_id', $request->checkout_request_id)->first();
            
            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found.'
                ], 404);
            }

            // **DEBUG: Log the entire response structure**
            Log::info('Full API Response Structure:', [
                'full_response' => $data,
                'status_key_exists' => isset($data['status']),
                'result_code_exists' => isset($data['data']['ResultCode']),
                'result_code_value' => $data['data']['ResultCode'] ?? 'not_set'
            ]);

            // **IMPROVED STATUS CHECK LOGIC**
            if (isset($data['status']) && $data['status'] === 'success') {
                
                // Check if payment was successful
                if (isset($data['data']['ResponseCode']) && $data['data']['ResponseCode'] == 0) {
                    // PAYMENT SUCCESSFUL
                    $order->update([
                        'status' => 'completed',
                        'payment_status' => 'paid',
                        'mpesa_response_code' => $data['data']['ResponseCode'],
                        'mpesa_transaction_id' => $data['data']['MpesaReceiptNumber'] ?? null,
                        'phone' => $data['data']['PhoneNumber'] ?? $order->phone,
                        'amount_paid' => $data['data']['Amount'] ?? $order->total_amount,
                        'transaction_date' => $data['data']['TransactionDate'] ?? now()
                    ]);

                    // Clear cart
                    session()->forget('cart');
                    session()->forget('current_order_id');

                    return response()->json([
                        'success' => true,
                        'status' => 'success',
                        'message' => 'Payment completed successfully!',
                        'redirect_url' => route('payment.success', $order->id)
                    ]);
                    
                } else {
                    // PAYMENT FAILED
                    $resultCode = $data['data']['ResultCode'] ?? 'unknown';
                    $resultDesc = $data['data']['ResultDesc'] ?? 'Payment failed';
                    
                    $order->update([
                        'payment_status' => 'failed',
                        'mpesa_response_code' => $resultCode,
                        'failure_reason' => $resultDesc
                    ]);

                    return response()->json([
                        'success' => true,
                        'status' => 'failed',
                        'message' => 'Payment failed: ' . $resultDesc
                    ]);
                }
            } else {
                // STILL PENDING OR API ERROR
                return response()->json([
                    'success' => true,
                    'status' => 'pending',
                    'message' => 'Payment still pending. Please complete on your phone.',
                    'debug' => $data // Include debug info
                ]);
            }
        } else {
            throw new \Exception('HTTP Error: ' . $response->status() . ' - ' . $response->body());
        }
    } catch (\Exception $e) {
        Log::error('MPesa Status Check Error:', ['error' => $e->getMessage()]);
        return response()->json([
            'success' => false,
            'message' => 'Error checking payment status: ' . $e->getMessage()
        ], 500);
    }
}

    private function formatPhoneNumber($phone)
    {
        // Remove any non-digit characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Convert to 254 format if needed
        if (strlen($phone) === 9 && substr($phone, 0, 1) === '7') {
            return '254' . $phone;
        } elseif (strlen($phone) === 10 && substr($phone, 0, 1) === '0') {
            return '254' . substr($phone, 1);
        }
        
        return $phone;
    }

    public function paymentSuccess($orderId = null)
{
    // If order ID is provided via route parameter
    if ($orderId) {
        $order = Order::where('id', $orderId)
                     ->where('user_id', auth()->id())
                     ->firstOrFail();
    } else {
        // Fallback: get latest order for the user
        $order = Order::where('user_id', auth()->id())
                     ->latest()
                     ->first();
    }
    
    if (!$order) {
        return redirect()->route('home')->with('error', 'Order not found');
    }
    
    return view('payment.success', compact('order'));
}

    public function paymentCancel()
    {
        return view('payment.cancel');
    }
    
}