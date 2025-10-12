<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Country extends Model
{
    use HasFactory;

    protected $table = 'country';
    protected $primaryKey = 'country_id';
    public $timestamps = false; // Sakila usa last_update

    protected $fillable = [
        'country',
    ];

    protected $casts = [
        'last_update' => 'datetime',
    ];

    // Relaciones
    public function cities()
    {
        return $this->hasMany(City::class, 'country_id', 'country_id');
    }
}