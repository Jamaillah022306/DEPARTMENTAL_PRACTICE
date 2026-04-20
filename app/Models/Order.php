<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['rice_item_id', 'quantity_kg', 'price_per_kg', 'total_amount'];

    // An order belongs to a rice item
    public function riceItem()
    {
        return $this->belongsTo(RiceItem::class);
    }

    // An order has one payment
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
