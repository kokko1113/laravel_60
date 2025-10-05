<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    
    protected $fillable=[
        "item_id",
        "code",
        "address",
        "price",
    ];

    public function item(){
        return $this->belongsTo(Item::class,"item_id");
    }
}
