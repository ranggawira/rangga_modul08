<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class upload extends Model
{
    protected $fillable = ['filename' , 'filepath' , 'user_id'];

    public function user()
    {
        return $this->belongTo(User::class);
    }
}