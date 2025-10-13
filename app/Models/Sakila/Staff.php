<?php


namespace App\Models\Sakila;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Staff extends Model
{
    protected $table = 'staff';
    protected $primaryKey = 'staff_id';
    public $timestamps = false; // Sakila usa last_update
    const UPDATED_AT = 'last_update';
    const CREATED_AT = 'create_date';

    protected $fillable = [
        'first_name',
        'last_name',
        'address_id',
        'email',
        'store_id',
        'active',
        'username',
        'password',
        'user_id',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'last_update' => 'datetime',
        ];
    }

    // Relaciones
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
        return $this->hasOne(User::class, 'staff_id', 'staff_id');
    }

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id', 'store_id');
    }

    public function managedStore()
    {
        return $this->hasOne(Store::class, 'manager_staff_id', 'staff_id');
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id', 'address_id');
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class, 'staff_id', 'staff_id');
    }

    public function payments()
    {
        // return $this->hasMany(Payment::class, 'staff_id', 'staff_id');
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

    public function isManager()
    {
        // Verificar si es manager de alguna tienda
        return Store::where('manager_staff_id', $this->staff_id)->exists();
    }
}