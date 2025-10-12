<?php
// app/Models/Sakila/Inventory.php
namespace App\Models\Sakila;

class Inventory extends SakilaModel
{
    protected $table = 'inventory';
    protected $primaryKey = 'inventory_id';

    public function rentals()     { return $this->hasMany(Rental::class, 'inventory_id', 'inventory_id'); }
    public function openRentals() { return $this->hasMany(Rental::class, 'inventory_id', 'inventory_id')->whereNull('return_date'); }
    public function store()       { return $this->belongsTo(Store::class, 'store_id', 'store_id'); }
}
