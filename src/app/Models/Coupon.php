<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable=[
        "shop_id",
        "code",
        "discount",
    ];

    public function shop(){
        return $this->belongsTo(Shop::class,"shop_id");
    }
}
