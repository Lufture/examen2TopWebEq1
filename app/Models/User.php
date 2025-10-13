<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Sakila\Customer;
use App\Models\Sakila\Staff;
use App\Models\Sakila\Store;
use Illuminate\Database\Eloquent\Model;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'customer_id',
        'staff_id',
        'store_id',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    // Relaciones
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'staff_id');
    }

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id', 'store_id');
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function sessions()
    {
        return $this->hasMany(UserSession::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    // Métodos de roles
    public function isCliente()
    {
        return $this->role === 'cliente';
    }

    public function isEmpleado()
    {
        return $this->role === 'empleado';
    }

    public function isAdministrador()
    {
        return $this->role === 'administrador';
    }

    public function hasRole($role)
    {
        return $this->role === $role;
    }

    public function hasAnyRole(array $roles)
    {
        return in_array($this->role, $roles);
    }

    // Actualizar último login
    public function updateLastLogin()
    {
        $this->update(['last_login_at' => now()]);
    }

    // Obtener nombre completo según el rol
    public function getFullNameAttribute()
    {
        if ($this->customer) {
            return $this->customer->first_name . ' ' . $this->customer->last_name;
        }

        if ($this->staff) {
            return $this->staff->first_name . ' ' . $this->staff->last_name;
        }

        return $this->name;
    }

    // IMPORTANTE: Crear cliente o empleado según el rol
    public function createSakilaRecord(array $data)
    {
        if ($this->role === 'cliente') {
            return $this->createCustomer($data);
        } elseif ($this->role === 'empleado') {
            return $this->createStaff($data);
        }

        return null;
    }

    // Crear registro en tabla customer
    private function createCustomer(array $data)
    {
        $customer = Customer::create([
            'first_name' => $data['first_name'] ?? explode(' ', $this->name)[0] ?? 'Customer',
            'last_name' => $data['last_name'] ?? explode(' ', $this->name)[1] ?? '',
            'email' => $this->email,
            'address_id' => $data['address_id'] ?? null,
            'active' => $data['active'] ?? 1,
        ]);

        // Actualizar el user con el customer_id
        $this->update(['customer_id' => $customer->customer_id]);

        return $customer;
    }

    // Crear registro en tabla staff
    private function createStaff(array $data)
    {
        $staff = Staff::create([
            'first_name' => $data['first_name'] ?? explode(' ', $this->name)[0] ?? 'Staff',
            'last_name' => $data['last_name'] ?? explode(' ', $this->name)[1] ?? '',
            'address_id' => $data['address_id'] ?? null,
            'email' => $this->email,
            'store_id' => $data['store_id'] ?? $this->store_id ?? 1,
            'active' => $data['active'] ?? 1,
            'username' => $data['username'] ?? $this->email,
            'password' => $data['password'] ?? null,
        ]);

        // Actualizar el user con el staff_id
        $this->update(['staff_id' => $staff->staff_id]);

        return $staff;
    }

    // Observer hook - se ejecuta después de crear el usuario
    protected static function booted()
    {
        static::created(function (Model $user) {
            // Aquí puedes agregar lógica adicional si es necesario
        });
    }

    // IMPORTANTE: Enviar notificación de verificación personalizada
    public function sendEmailVerificationNotification()
    {
        $this->notify(new \App\Notifications\VerifyEmailNotification());
    }

    // IMPORTANTE: Enviar notificación de reset de contraseña personalizada
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new \App\Notifications\ResetPasswordNotification($token));
    }
}