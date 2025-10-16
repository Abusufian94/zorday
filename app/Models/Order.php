<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
      'user_id','customer_name','customer_phone','subtotal','tax','total',
      'payment_method','status','razorpay_order_id','razorpay_payment_id','payment_details'
    ];
    
    protected $casts = ['payment_details' => 'array'];

   public function items()
    {
        return $this->belongsToMany(Item::class, 'order_items')
                    ->withPivot(['quantity','price','total'])
                    ->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
