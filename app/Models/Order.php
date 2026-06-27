<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['total_amount'];

    // ဘောင်ချာတစ်ခုမှာ ပစ္စည်းအများကြီး ပါနိုင်ပါတယ်
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}