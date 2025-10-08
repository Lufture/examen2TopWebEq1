<?php

namespace App\Traits;

use App\Models\ActivityLog;

trait Loggable
{
    protected static function bootLoggable()
    {
        // Log cuando se crea un registro
        static::created(function ($model) {
            if (auth()->check()) {
                ActivityLog::createLog([
                    'action_type' => 'other',
                    'action_name' => 'Crear ' . class_basename($model),
                    'description' => 'Creó un nuevo registro de ' . class_basename($model),
                    'loggable_type' => get_class($model),
                    'loggable_id' => $model->getKey(),
                    'properties' => [
                        'attributes' => $model->getAttributes(),
                    ],
                    'severity' => 'info',
                ]);
            }
        });

        // Log cuando se actualiza un registro
        static::updated(function ($model) {
            if (auth()->check()) {
                ActivityLog::createLog([
                    'action_type' => 'other',
                    'action_name' => 'Actualizar ' . class_basename($model),
                    'description' => 'Actualizó un registro de ' . class_basename($model),
                    'loggable_type' => get_class($model),
                    'loggable_id' => $model->getKey(),
                    'properties' => [
                        'old' => $model->getOriginal(),
                        'new' => $model->getChanges(),
                    ],
                    'severity' => 'info',
                ]);
            }
        });

        // Log cuando se elimina un registro
        static::deleted(function ($model) {
            if (auth()->check()) {
                ActivityLog::createLog([
                    'action_type' => 'other',
                    'action_name' => 'Eliminar ' . class_basename($model),
                    'description' => 'Eliminó un registro de ' . class_basename($model),
                    'loggable_type' => get_class($model),
                    'loggable_id' => $model->getKey(),
                    'properties' => [
                        'attributes' => $model->getOriginal(),
                    ],
                    'severity' => 'warning',
                ]);
            }
        });
    }

    // Relación morfológica con ActivityLog
    public function activityLogs()
    {
        return $this->morphMany(ActivityLog::class, 'loggable');
    }

    // Método manual para crear logs personalizados
    public function logActivity(string $actionName, string $description, array $properties = [], string $severity = 'info')
    {
        return ActivityLog::createLog([
            'action_type' => 'other',
            'action_name' => $actionName,
            'description' => $description,
            'loggable_type' => get_class($this),
            'loggable_id' => $this->getKey(),
            'properties' => $properties,
            'severity' => $severity,
        ]);
    }
}