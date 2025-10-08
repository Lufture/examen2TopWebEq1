<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'action_type',
        'action_name',
        'description',
        'loggable_type',
        'loggable_id',
        'properties',
        'ip_address',
        'user_agent',
        'url',
        'method',
        'severity',
    ];

    protected function casts(): array
    {
        return [
            'properties' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    // Relaciones
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function loggable(): MorphTo
    {
        return $this->morphTo();
    }

    // Scopes
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByActionType($query, $actionType)
    {
        return $query->where('action_type', $actionType);
    }

    public function scopeBySeverity($query, $severity)
    {
        return $query->where('severity', $severity);
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    // Método estático para crear log
    public static function createLog(array $data)
    {
        return self::create([
            'user_id' => auth()->id(),
            'action_type' => $data['action_type'],
            'action_name' => $data['action_name'],
            'description' => $data['description'] ?? null,
            'loggable_type' => $data['loggable_type'] ?? null,
            'loggable_id' => $data['loggable_id'] ?? null,
            'properties' => $data['properties'] ?? null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->fullUrl(),
            'method' => request()->method(),
            'severity' => $data['severity'] ?? 'info',
        ]);
    }

    // Método para obtener el nombre del usuario
    public function getUserNameAttribute()
    {
        return $this->user ? $this->user->name : 'Usuario Desconocido';
    }
}