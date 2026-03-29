<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class bill extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'address',
        'total_price',
    ];

    public function billItems()
    {
        return $this->hasMany(bill_items::class);
    }
}
