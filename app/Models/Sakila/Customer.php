<?php

namespace App\Models\Sakila;

use Illuminate\Database\Eloquent\Model;
use App\Models\Sakila\Address;
use App\Models\Sakila\Rental;
use App\Models\User;

class Customer extends Model
{
    protected $table = 'customer';
    protected $primaryKey = 'customer_id';
    public $timestamps = false; // Sakila usa last_update
    const UPDATED_AT = 'last_update';
    const CREATED_AT = 'create_date';

    protected $fillable = [
        'store_id',
        'first_name',
        'last_name',
        'email',
        'address_id',
        'active',
        'user_id',
    ];
    protected $attributes = [
        'address_id' => '1',
    ];
    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'create_date' => 'datetime',
            'last_update' => 'datetime',
        ];
    }

    // Relaciones
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
        return $this->hasOne(User::class, 'customer_id', 'customer_id');
    }

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id', 'store_id');
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id', 'address_id');
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class, 'customer_id', 'customer_id');
    }

    public function payments()
    {
        // return $this->hasMany(Payment::class, 'customer_id', 'customer_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeByStore($query, $storeId)
    {
        return $query->where('store_id', $storeId);
    }

    // Métodos auxiliares
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function hasUser()
    {
        return !is_null($this->user_id);
    }
    public function scopeWithUser($query)
    {
        return $query->whereNotNull('user_id');
    }

    public function scopeWithoutUser($query)
    {
        return $query->whereNull('user_id');
    }
}