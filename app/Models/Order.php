<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'order_code', 
        'total_amount', 
        'discount_amount', 
        'shipping_fee',
        'tax_amount',
        'final_amount', 
        'status', 
        'payment_method', 
        'payment_status',
        'coupon_id',
        'shipping_address', 
        'note'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    // Alias for details()
    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function getCustomerNameAttribute()
    {
        return $this->user->name ?? 'Khách vãng lai';
    }

    public function getCustomerEmailAttribute()
    {
        return $this->user->email ?? 'N/A';
    }
}
