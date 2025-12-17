<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cart extends Model
{
    
    protected $fillable = [
        'user_id',
        'book_id',
        'quntity',   
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    protected $appends=['total'];

    public function getTotalAttribute(){
        return $this->quntity * $this->book->price;
    }
    public function decrease(){
        return $this->book()->update([
            'quntity'=>$this->book->quantity - $this->quntity
        ]);
    }
}
