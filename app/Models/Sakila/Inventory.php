<?php

namespace App\Models\Sakila;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $table = 'inventory';
    protected $primaryKey = 'inventory_id';
    public $timestamps = false;

    public function film(){ return $this->belongsTo(Film::class,'film_id','film_id'); }
    public function store(){ return $this->belongsTo(Store::class,'store_id','store_id'); }
}
