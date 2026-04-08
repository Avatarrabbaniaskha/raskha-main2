<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'order_reference',
        'amount',
        'status',
        'requested_at',
        'message',
        'refund_photo',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
    ];
}
