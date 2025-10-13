<?php

namespace App\Models\Sakila;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payment';
    protected $primaryKey = 'payment_id';
    public $timestamps = false;

    protected $casts = [
        'amount'     => 'float',
        'payment_date' => 'datetime',
    ];

    public function rental(){ return $this->belongsTo(Rental::class,'rental_id','rental_id'); }
    public function customer(){ return $this->belongsTo(Customer::class,'customer_id','customer_id'); }
}
