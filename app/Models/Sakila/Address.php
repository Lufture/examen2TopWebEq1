<?php

namespace App\Models\Sakila;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $table = 'address';
    protected $primaryKey = 'address_id';
    public $timestamps = false;

    protected $fillable = [
        'address',
        'address2',
        'district',
        'city_id',
        'postal_code',
        'phone',
        'last_update',
        // 'location' // si se necesita asignar desde código, usar DB::raw(POINT...)
    ];
}
