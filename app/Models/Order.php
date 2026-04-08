<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Shipping;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'product_name',
        'resi',
        'status',
        'amount',
        'payment_method',
        'shipping_status',
        'phone',
        'postal',
        'street',
        'detail',
        'shipping_address',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'order_id', 'id');
    }

    public function shipping()
    {
        return $this->hasOne(Shipping::class, 'order_id', 'id');
    }
}
