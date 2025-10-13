<?php

namespace App\Models\Sakila;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $table = 'rental';
    protected $primaryKey = 'rental_id';
    public $timestamps = false;

    protected $casts = [
        'rental_date' => 'datetime',
        'return_date' => 'datetime',
    ];

    public function customer(){ return $this->belongsTo(Customer::class,'customer_id','customer_id'); }
    public function inventory(){ return $this->belongsTo(Inventory::class,'inventory_id','inventory_id'); }
    public function payments(){ return $this->hasMany(Payment::class,'rental_id','rental_id'); }
}
