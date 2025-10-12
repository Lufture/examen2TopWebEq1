<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventory';
    protected $primaryKey = 'inventory_id';
    public $timestamps = false; // Sakila usa last_update

    protected $fillable = [
        'film_id',
        'store_id',
    ];

    protected $casts = [
        'last_update' => 'datetime',
    ];

    // Relaciones
    public function film()
    {
        return $this->belongsTo(Film::class, 'film_id', 'film_id');
    }

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id', 'store_id');
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class, 'inventory_id', 'inventory_id');
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->whereDoesntHave('rentals', function($q) {
            $q->whereNull('return_date');
        });
    }

    public function scopeRented($query)
    {
        return $query->whereHas('rentals', function($q) {
            $q->whereNull('return_date');
        });
    }

    public function scopeByStore($query, $storeId)
    {
        return $query->where('store_id', $storeId);
    }

    // Métodos auxiliares
    public function isAvailable()
    {
        return !$this->rentals()->whereNull('return_date')->exists();
    }

    public function getCurrentRental()
    {
        return $this->rentals()->whereNull('return_date')->first();
    }

    public function getStatusAttribute()
    {
        return $this->isAvailable() ? 'available' : 'rented';
    }
}