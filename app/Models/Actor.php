<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Actor extends Model
{
    use HasFactory;
    protected $fillable = ['nombre'];
    public function peliculas() { return $this->belongsToMany(Pelicula::class); }
}
