@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1>Reportes del Sistema</h1>
                <a href="{{ route('admin.reports.export') }}" class="btn btn-success">
                    <i class="bi bi-download"></i> Exportar Logs CSV
                </a>
            </div>
        </div>
    </div>

    <!-- Estadísticas Generales -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Usuarios Totales</h5>
                    <h2 class="mb-0">{{ $stats['total_users'] }}</h2>
                    <small>{{ $stats['active_users'] }} activos</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Logs Totales</h5>
                    <h2 class="mb-0">{{ $stats['total_logs'] }}</h2>
                    <small>{{ $stats['logs_today'] }} hoy</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Sesiones Activas</h5>
                    <h2 class="mb-0">{{ $stats['active_sessions'] }}</h2>
                    <small>En este momento</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Últimos 7 Días</h5>
                    <h2 class="mb-0">{{ $stats['total_logs'] }}</h2>
                    <small>Actividades registradas</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <!-- Logs por Tipo de Acción -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Actividades por Tipo</h5>
                </div>
                <div class="card-body">
                    @if($logsByType->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Tipo de Acción</th>
                                        <th class="text-end">Cantidad</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($logsByType as $log)
                                        <tr>
                                            <td>{{ $log->action_type }}</td>
                                            <td class="text-end">
                                                <span class="badge bg-primary">{{ $log->count }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">No hay datos disponibles</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Usuarios Más Activos -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Usuarios Más Activos</h5>
                </div>
                <div class="card-body">
                    @if($topUsers->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Usuario</th>
                                        <th class="text-end">Actividades</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topUsers as $userLog)
                                        <tr>
                                            <td>
                                                @if($userLog->user)
                                                    <a href="{{ route('users.show', $userLog->user) }}">
                                                        {{ $userLog->user->name }}
                                                    </a>
                                                @else
                                                    Sistema
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <span class="badge bg-info">{{ $userLog->count }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">No hay datos disponibles</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Actividad por Día -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Actividad por Día (Últimos 7 Días)</h5>
                </div>
                <div class="card-body">
                    @if($activityByDay->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Fecha</th>
                                        <th class="text-end">Actividades</th>
                                        <th>Gráfico</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $maxCount = $activityByDay->max('count') ?: 1;
                                    @endphp
                                    @foreach($activityByDay as $day)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($day->date)->format('d/m/Y (l)') }}</td>
                                            <td class="text-end">
                                                <span class="badge bg-primary">{{ $day->count }}</span>
                                            </td>
                                            <td>
                                                <div class="progress" style="height: 25px;">
                                                    <div class="progress-bar" role="progressbar"
                                                         style="width: {{ ($day->count / $maxCount) * 100 }}%;"
                                                         aria-valuenow="{{ $day->count }}"
                                                         aria-valuemin="0"
                                                         aria-valuemax="{{ $maxCount }}">
                                                        {{ $day->count }}
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-muted">No hay datos disponibles</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Formulario de Exportación -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Exportar Datos</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.reports.export') }}">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Desde</label>
                                <input type="date" name="date_from" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Hasta</label>
                                <input type="date" name="date_to" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-download"></i> Exportar CSV
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection