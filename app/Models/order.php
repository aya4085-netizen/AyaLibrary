<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class order extends Model
{
       protected $fillable = [
        'user_id',
        'phoneNumber',
        'location',
        'total',
        'note',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function items()
    {
        return $this->hasMany(orderitem::class, 'order_id');
    }
}
