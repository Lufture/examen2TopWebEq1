@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-3">Gestión de Sesiones</h1>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Sesiones Activas -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-broadcast"></i> Sesiones Activas ({{ $sessions->count() }})</h5>
                </div>
                <div class="card-body p-0">
                    @if($sessions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Usuario</th>
                                        <th>Rol</th>
                                        <th>IP Address</th>
                                        <th>Último Acceso</th>
                                        <th>Duración</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sessions as $session)
                                        <tr>
                                            <td>
                                                <strong>{{ $session->user->name }}</strong><br>
                                                <small class="text-muted">{{ $session->user->email }}</small>
                                            </td>
                                            <td>
                                                <span class="badge
                                                    @if($session->user->role === 'administrador') bg-danger
                                                    @elseif($session->user->role === 'empleado') bg-info
                                                    @else bg-success
                                                    @endif">
                                                    {{ ucfirst($session->user->role) }}
                                                </span>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $session->ip_address }}</small>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $session->last_activity->diffForHumans() }}</small><br>
                                                <small class="text-muted">{{ $session->last_activity->format('d/m/Y H:i:s') }}</small>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $session->duration }} min</small>
                                            </td>
                                            <td>
                                                <form method="POST" action="{{ route('admin.sessions.terminate', $session) }}"
                                                      style="display: inline;"
                                                      onsubmit="return confirm('¿Terminar esta sesión?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="bi bi-stop-circle"></i> Terminar
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info m-0">
                            No hay sesiones activas en este momento
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Sesiones Recientes (Cerradas) -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Sesiones Recientes (últimos 7 días)</h5>
                </div>
                <div class="card-body p-0">
                    @if($recentSessions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Usuario</th>
                                        <th>Rol</th>
                                        <th>IP Address</th>
                                        <th>Login</th>
                                        <th>Logout</th>
                                        <th>Duración</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentSessions as $session)
                                        <tr class="text-muted">
                                            <td>
                                                <small>{{ $session->user->name }}</small><br>
                                                <small>{{ $session->user->email }}</small>
                                            </td>
                                            <td>
                                                <small>
                                                    <span class="badge
                                                        @if($session->user->role === 'administrador') bg-danger
                                                        @elseif($session->user->role === 'empleado') bg-info
                                                        @else bg-success
                                                        @endif">
                                                        {{ ucfirst($session->user->role) }}
                                                    </span>
                                                </small>
                                            </td>
                                            <td>
                                                <small>{{ $session->ip_address }}</small>
                                            </td>
                                            <td>
                                                <small>{{ $session->login_at->format('d/m/Y H:i') }}</small>
                                            </td>
                                            <td>
                                                <small>{{ $session->logout_at?->format('d/m/Y H:i') ?? '-' }}</small>
                                            </td>
                                            <td>
                                                <small>{{ $session->duration }} min</small>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info m-0">
                            No hay sesiones recientes
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection