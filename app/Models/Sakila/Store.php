<?php
// app/Models/Sakila/Store.php
namespace App\Models\Sakila;

class Store extends SakilaModel
{
    protected $table = 'store';
    protected $primaryKey = 'store_id';

    public function address() { return $this->belongsTo(Address::class, 'address_id', 'address_id'); }
}
