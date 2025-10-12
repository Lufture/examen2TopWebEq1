<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class City extends Model
{
    use HasFactory;

    protected $table = 'city';
    protected $primaryKey = 'city_id';
    public $timestamps = false; // Sakila usa last_update

    protected $fillable = [
        'city',
        'country_id',
    ];

    protected $casts = [
        'last_update' => 'datetime',
    ];

    // Relaciones
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'country_id');
    }

    public function addresses()
    {
        return $this->hasMany(Address::class, 'city_id', 'city_id');
    }
}