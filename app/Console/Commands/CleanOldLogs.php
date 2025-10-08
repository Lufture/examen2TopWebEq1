<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use Illuminate\Console\Command;

class CleanOldLogs extends Command
{
    protected $signature = 'logs:clean {--days=90 : Número de días a mantener}';
    protected $description = 'Eliminar logs de actividad antiguos';

    public function handle()
    {
        $days = $this->option('days');
        $date = now()->subDays($days);

        $count = ActivityLog::where('created_at', '<', $date)->count();

        if ($count === 0) {
            $this->info('No hay logs antiguos para eliminar.');
            return 0;
        }

        if ($this->confirm("Se eliminarán {$count} logs anteriores a {$date->format('Y-m-d')}. ¿Continuar?")) {
            ActivityLog::where('created_at', '<', $date)->delete();
            $this->info("✓ {$count} logs eliminados exitosamente.");
        } else {
            $this->info('Operación cancelada.');
        }

        return 0;
    }
}