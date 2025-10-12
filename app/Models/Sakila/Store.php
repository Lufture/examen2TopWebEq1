<?php
// app/Models/Sakila/Store.php
namespace App\Models\Sakila;

use App\Models\Sakila\Staff;
use App\Models\Sakila\Customer;
use App\Models\Sakila\Inventory;
use App\Models\Address;

class Store extends SakilaModel
{
    protected $table = 'store';
    protected $primaryKey = 'store_id';
    public $timestamps = false;
    protected $fillable = [
        'manager_staff_id',
        'address_id',
    ];

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id', 'address_id');
    }

    public function manager()
    {
        return $this->belongsTo(Staff::class, 'manager_staff_id', 'staff_id');
    }

    protected function casts(): array
    {
        return [
            'last_update' => 'datetime',
        ];
    }

    public function staff()
    {
        return $this->hasMany(Staff::class, 'store_id', 'store_id');
    }

    public function customers()
    {
        return $this->hasMany(Customer::class, 'store_id', 'store_id');
    }

    public function inventory()
    {
        return $this->hasMany(Inventory::class, 'store_id', 'store_id');
    }
}
