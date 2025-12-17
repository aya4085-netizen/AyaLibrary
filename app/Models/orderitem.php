<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class orderitem extends Model
{
     protected $fillable = [
        'order_id',
        'book_id',   
        'quantity',
    ];

    public function order()
    {
        return $this->belongsTo(order::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class, 'bool_id');
    }
}
