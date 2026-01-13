<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cinema extends Model
{
    protected $fillable = [
        'name',
        'adress',
        'amount_of_halls',
        'price',
    ];

    public function halls()
    {
        return $this->hasMany(Hall::class);
    }
}
