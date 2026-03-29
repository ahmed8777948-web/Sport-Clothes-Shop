<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class jewelry extends Model
{
    protected $fillable = ['category_id', 'name', 'description', 'price', 'image'];
    public function category() {
    return $this->belongsTo(Category::class);
}
}
