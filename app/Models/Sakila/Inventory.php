<?php
// app/Models/Sakila/Inventory.php
namespace App\Models\Sakila;

class Inventory extends SakilaModel
{
    protected $table = 'inventory';
    protected $primaryKey = 'inventory_id';
    
    protected $fillable = [
        'film_id',
        'store_id',
        'last_update'
    ];

    public function rentals()     
    { 
        return $this->hasMany(Rental::class, 'inventory_id', 'inventory_id'); 
    }
    
    public function openRentals() 
    { 
        return $this->hasMany(Rental::class, 'inventory_id', 'inventory_id')->whereNull('return_date'); 
    }
    
    public function store()       
    { 
        return $this->belongsTo(Store::class, 'store_id', 'store_id'); 
    }
    
    public function film()
    {
        return $this->belongsTo(Film::class, 'film_id', 'film_id');
    }
    
    /**
     * Scope for available inventory (not currently rented)
     */
    public function scopeAvailable($query)
    {
        return $query->whereDoesntHave('openRentals');
    }
    
    /**
     * Check if this inventory item is currently available
     */
    public function isAvailable()
    {
        return $this->openRentals()->count() === 0;
    }
}
