<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rental extends Model
{
    use HasFactory;

    protected $table = 'rental';
    protected $primaryKey = 'rental_id';
    public $timestamps = false; // Sakila usa last_update

    protected $fillable = [
        'rental_date',
        'inventory_id',
        'customer_id',
        'return_date',
        'staff_id',
    ];

    protected $casts = [
        'rental_date' => 'datetime',
        'return_date' => 'datetime',
        'last_update' => 'datetime',
    ];

    // Relaciones
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'staff_id');
    }

    // TODO: Uncomment when Inventory and Payment models are created
    // public function inventory()
    // {
    //     return $this->belongsTo(Inventory::class, 'inventory_id', 'inventory_id');
    // }

    // public function payment()
    // {
    //     return $this->hasOne(Payment::class, 'rental_id', 'rental_id');
    // }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereNull('return_date');
    }

    public function scopeReturned($query)
    {
        return $query->whereNotNull('return_date');
    }

    public function scopeByStore($query, $storeId)
    {
        return $query->whereHas('staff', function($q) use ($storeId) {
            $q->where('store_id', $storeId);
        });
    }

    public function scopeToday($query)
    {
        return $query->whereDate('rental_date', today());
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('rental_date', '>=', now()->subDays($days));
    }

    // Métodos auxiliares
    public function isOverdue()
    {
        if ($this->return_date) {
            return false; // Ya fue devuelto
        }

        // Asumiendo 3 días de período de renta
        return $this->rental_date->addDays(3)->isPast();
    }

    public function getDaysRentedAttribute()
    {
        $endDate = $this->return_date ?? now();
        return $this->rental_date->diffInDays($endDate);
    }

    public function getStatusAttribute()
    {
        if ($this->return_date) {
            return 'returned';
        }

        if ($this->isOverdue()) {
            return 'overdue';
        }

        return 'active';
    }
}