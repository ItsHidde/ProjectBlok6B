<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = ['title', 'director', 'duration', 'age_rating', 'price', 'genre_id'];

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    public function screenings()
    {
        return $this->hasMany(Screening::class);
    }
}
