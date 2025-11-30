<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
protected $fillable = [
    'title',
    'director',
    'genre',
    'year',
    'trailer_url',
    'description',
];
}