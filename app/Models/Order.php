<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'total_amount', // changed from 'total'
        'payment_status',
        'checkout_request_id',
        'merchant_request_id',
        'mpesa_response_code',
        'mpesa_result_code',
        'phone',
        'mpesa_result_code',
        'failure_reason', 
        'amount_paid',
        'transaction_date',
        'mpesa_transaction_id'
    ];

    protected $attributes = [
        'status' => 'pending',
        'payment_status' => 'pending',
        'total_amount' => 0,
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Automatically generate order number before creating
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ORD' . time() . auth()->id();
            }
        });
    }
}