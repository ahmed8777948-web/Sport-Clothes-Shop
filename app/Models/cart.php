<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cart extends Model
{
    protected $fillable = ['clothes_id', 'category_id', 'price', 'quantity'];
    public function clothes()
    {
        return $this->belongsTo(clothes::class);
    }
    
}
