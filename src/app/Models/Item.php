<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable=[
        "shop_id",
        "name",
        "price",
    ];

    public function shop(){
        return $this->belongsTo(Shop::class,"shop_id");
    }
}
