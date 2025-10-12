<?php
// app/Models/Sakila/Rental.php
namespace App\Models\Sakila;

use Carbon\Carbon;

class Rental extends SakilaModel
{
    protected $table = 'rental';
    protected $primaryKey = 'rental_id';
    
    protected $fillable = [
        'rental_date',
        'inventory_id',
        'customer_id',
        'return_date',
        'staff_id',
        'last_update'
    ];
    
    protected $casts = [
        'rental_date' => 'datetime',
        'return_date' => 'datetime',
        'last_update' => 'datetime'
    ];
    
    /**
     * Relationship with Customer
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }
    
    /**
     * Relationship with Staff
     */
    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'staff_id');
    }
    
    /**
     * Relationship with Inventory
     */
    public function inventory()
    {
        return $this->belongsTo(Inventory::class, 'inventory_id', 'inventory_id');
    }
    
    /**
     * Scope for active rentals (not returned)
     */
    public function scopeActive($query)
    {
        return $query->whereNull('return_date');
    }
    
    /**
     * Scope for rentals by store
     */
    public function scopeByStore($query, $storeId)
    {
        return $query->whereHas('inventory', function($q) use ($storeId) {
            $q->where('store_id', $storeId);
        });
    }
    
    /**
     * Check if rental is overdue
     */
    public function isOverdue()
    {
        if ($this->return_date) {
            return false;
        }
        
        return $this->rental_date->addDays(3)->isPast();
    }
    
    /**
     * Get status attribute
     */
    public function getStatusAttribute()
    {
        if ($this->return_date) {
            return 'Devuelto';
        }
        
        if ($this->isOverdue()) {
            return 'Vencido';
        }
        
        return 'Activo';
    }
    
    /**
     * Get days rented attribute
     */
    public function getDaysRentedAttribute()
    {
        $endDate = $this->return_date ?: now();
        return $this->rental_date->diffInDays($endDate);
    }
}
