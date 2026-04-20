<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['order_id', 'amount_paid', 'status', 'paid_at'];

    protected $casts = ['paid_at' => 'datetime'];

    // A payment belongs to an order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
