<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = ['title', 'director', 'duration', 'age_rating', 'genre_id'];

    public function screenings()
    {
        return $this->hasMany(Screening::class);
    }

    public function genres()
    {
        return $this->belongsToMany(Genre::class);
    }
}
