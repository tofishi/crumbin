<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

protected $fillable = [
    'user_id',
    'session_id',
    'name',
    'email',
    'phone',
    'address_id',
    'billing_address',
    'shipping_address',
    'city',
    'state',
    'zip_code',
    'total',
    'payment_method',
    'payment_status',
    'status',
];


    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }
}
