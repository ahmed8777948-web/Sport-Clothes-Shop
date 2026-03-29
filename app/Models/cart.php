<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cart extends Model
{
    protected $fillable = ['jewelry_id', 'category_id', 'price', 'quantity'];
    public function jewelry()
    {
        return $this->belongsTo(jewelry::class);
    }
    
}
