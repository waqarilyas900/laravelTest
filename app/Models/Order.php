<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    protected $table = 'order';
    protected $fillable = ['customer_id', 'subtotal', 'tax', 'shipping', 'total', 'order_date', 'status', 'shipping_address', 'note'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_product');
    }
}
