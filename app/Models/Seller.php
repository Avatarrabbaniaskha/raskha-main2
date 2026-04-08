<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'registered_at',
        'verified',
    ];

    protected $casts = [
        'verified' => 'boolean',
        'registered_at' => 'datetime',
    ];
}
