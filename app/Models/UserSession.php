<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSession extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'ip_address',
        'user_agent',
        'last_activity',
        'login_at',
        'logout_at',
    ];

    protected function casts(): array
    {
        return [
            'last_activity' => 'datetime',
            'login_at' => 'datetime',
            'logout_at' => 'datetime',
        ];
    }

    // Relaciones
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereNull('logout_at')
                     ->where('last_activity', '>=', now()->subMinutes(120));
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('login_at', '>=', now()->subDays($days));
    }

    // Métodos auxiliares
    public function isActive()
    {
        return is_null($this->logout_at)
               && $this->last_activity->diffInMinutes(now()) < 120;
    }

    public function getDurationAttribute()
    {
        $end = $this->logout_at ?? now();
        return $this->login_at->diffInMinutes($end);
    }

    public function updateActivity()
    {
        $this->update(['last_activity' => now()]);
    }

    public function markAsLoggedOut()
    {
        $this->update(['logout_at' => now()]);
    }

    // Método estático para crear sesión
    public static function createSession($userId)
    {
        return self::create([
            'user_id' => $userId,
            'session_id' => session()->getId(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'last_activity' => now(),
            'login_at' => now(),
        ]);
    }
}