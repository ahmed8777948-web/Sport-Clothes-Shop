<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class bill_items extends Model
{
   
    protected $fillable = [
        'bill_id',
        'jewelry_id',
        'quantity',
        'price'
    ];

    
    public function bill()
{
    return $this->belongsTo(bill::class);
}

public function jewelry()
{
    return $this->belongsTo(Jewelry::class);
}
}
