<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'menu_item_id', 'quantity', 'price'];
    
    protected static function booted()
    {
        static::creating(function ($orderItem) {
            // Automatically calculate price based on menu item
            if ($orderItem->menu_item_id && !$orderItem->price) {
                $menuItem = \App\Models\MenuItem::find($orderItem->menu_item_id);
                if ($menuItem) {
                    $orderItem->price = $menuItem->price * $orderItem->quantity;
                }
            }
        });
    }
    
    // Relationships
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    
    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }
}