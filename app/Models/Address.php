<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Address extends Model
{
    use HasFactory;

    protected $table = 'address';
    protected $primaryKey = 'address_id';
    public $timestamps = false; // Sakila usa last_update

    protected $fillable = [
        'address',
        'address2',
        'district',
        'city_id',
        'postal_code',
        'phone',
    ];

    protected $casts = [
        'last_update' => 'datetime',
    ];

    // Relaciones
    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'city_id');
    }

    public function customers()
    {
        return $this->hasMany(Customer::class, 'address_id', 'address_id');
    }

    public function staff()
    {
        return $this->hasMany(Staff::class, 'address_id', 'address_id');
    }

    public function stores()
    {
        return $this->hasMany(Store::class, 'address_id', 'address_id');
    }

    // Métodos auxiliares
    public function getFullAddressAttribute()
    {
        $address = $this->address;
        if ($this->address2) {
            $address .= ', ' . $this->address2;
        }
        $address .= ', ' . $this->district;
        if ($this->postal_code) {
            $address .= ' ' . $this->postal_code;
        }
        return $address;
    }

    public function getFormattedAddressAttribute()
    {
        $parts = [];
        $parts[] = $this->address;
        if ($this->address2) $parts[] = $this->address2;
        $parts[] = $this->district;
        if ($this->city) $parts[] = $this->city->city;
        if ($this->postal_code) $parts[] = $this->postal_code;
        return implode(', ', $parts);
    }
}