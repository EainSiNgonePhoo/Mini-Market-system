<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['product_id', 'quantity', 'total_price'];

    // Sale တစ်ခုချင်းစီမှာ ဘယ် Product ပါလဲဆိုတာ သိအောင် ချိတ်ဆက်တာပါ
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}