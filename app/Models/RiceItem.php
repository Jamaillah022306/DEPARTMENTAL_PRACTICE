<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiceItem extends Model
{
    protected $fillable = ['name', 'price_per_kg', 'stock_quantity', 'description'];

    // A rice item can have many orders
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
