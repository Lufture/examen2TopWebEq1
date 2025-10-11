<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Sakila\Customer;
use App\Models\Sakila\Rental;
use App\Models\User;
use App\Models\UserSession;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Dashboard según el rol
        switch ($user->role) {
            case 'administrador':
                return $this->adminDashboard();
            case 'empleado':
                return $this->employeeDashboard();
            case 'cliente':
                return $this->customerDashboard();
            default:
                return view('dashboard');
        }
    }

    protected function adminDashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::active()->count(),
            'total_customers' => Customer::count(),
            'active_sessions' => UserSession::active()->count(),
            'logs_today' => ActivityLog::today()->count(),
            'logs_week' => ActivityLog::recent(7)->count(),
        ];

        $recentLogs = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $activeSessions = UserSession::with('user')
            ->active()
            ->orderBy('last_activity', 'desc')
            ->limit(5)
            ->get();

        return view('dashboards.admin', compact('stats', 'recentLogs', 'activeSessions'));
    }

    protected function employeeDashboard()
    {
        $user = auth()->user();

        // $stats = [
        //     'my_rentals' => Rental::where('staff_id', $user->staff_id)
        //         ->whereNull('return_date')
        //         ->count(),
        //     'store_customers' => Customer::where('store_id', $user->store_id)
        //         ->where('active', true)
        //         ->count(),
        //     'my_actions_today' => ActivityLog::where('user_id', $user->id)
        //         ->today()
        //         ->count(),
        // ];

        $recentActivity = ActivityLog::with('user')
            ->whereHas('user', function ($q) use ($user) {
                $q->where('store_id', $user->store_id);
            })
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboards.employee', compact(
            // 'stats',
        'recentActivity'));
    }

    protected function customerDashboard()
    {
        $user = auth()->user();

        // $stats = [
        //     'active_rentals' => Rental::where('customer_id', $user->customer_id)
        //         ->whereNull('return_date')
        //         ->count(),
        //     'total_rentals' => Rental::where('customer_id', $user->customer_id)
        //         ->count(),
        // ];

        // $myRentals = Rental::with(['inventory.film', 'staff'])
        //     ->where('customer_id', $user->customer_id)
        //     ->orderBy('rental_date', 'desc')
        //     ->limit(10)
        //     ->get();

        $myActivity = ActivityLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboards.customer', compact(
            // 'stats',
            // 'myRentals',
            'myActivity'));
    }
}
