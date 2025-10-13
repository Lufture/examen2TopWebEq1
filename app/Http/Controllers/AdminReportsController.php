<?php

namespace App\Http\Controllers;

use App\Models\Sakila\Rental;
use App\Models\Sakila\Customer;
use App\Models\Sakila\Film;
use App\Models\Sakila\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminReportsController extends Controller
{
    /**
     * Dashboard principal de reportes y estadísticas
     */
    public function index()
    {
        // Estadísticas generales
        $stats = [
            'total_rentals' => Rental::count(),
            'active_rentals' => Rental::active()->count(),
            'total_customers' => Customer::where('active', 1)->count(),
            'total_films' => Film::count(),
            'total_revenue' => Payment::sum('amount'),
            'rentals_today' => Rental::whereDate('rental_date', today())->count(),
            'rentals_this_month' => Rental::whereMonth('rental_date', now()->month)
                                         ->whereYear('rental_date', now()->year)
                                         ->count(),
        ];

        // Rentas por mes (últimos 12 meses)
        $monthlyRentals = Rental::select(
                DB::raw('YEAR(rental_date) as year'),
                DB::raw('MONTH(rental_date) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->where('rental_date', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        // Ingresos por mes (últimos 12 meses)
        $monthlyRevenue = Payment::select(
                DB::raw('YEAR(payment_date) as year'),
                DB::raw('MONTH(payment_date) as month'),
                DB::raw('SUM(amount) as total')
            )
            ->where('payment_date', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        // Top 5 películas más rentadas
        $topMovies = Film::select('film.film_id', 'film.title', DB::raw('COUNT(rental.rental_id) as rental_count'))
            ->join('inventory', 'film.film_id', '=', 'inventory.film_id')
            ->join('rental', 'inventory.inventory_id', '=', 'rental.inventory_id')
            ->groupBy('film.film_id', 'film.title')
            ->orderBy('rental_count', 'desc')
            ->limit(5)
            ->get();

        // Top 5 clientes con más rentas
        $topCustomers = Customer::select(
                'customer.customer_id',
                'customer.first_name',
                'customer.last_name',
                'customer.email',
                DB::raw('COUNT(rental.rental_id) as rental_count')
            )
            ->join('rental', 'customer.customer_id', '=', 'rental.customer_id')
            ->where('customer.active', 1)
            ->groupBy('customer.customer_id', 'customer.first_name', 'customer.last_name', 'customer.email')
            ->orderBy('rental_count', 'desc')
            ->limit(5)
            ->get();

        $this->logActivity('other', 'Visualizó dashboard de reportes administrativos');

        return view('admin.reports.dashboard', compact(
            'stats', 
            'monthlyRentals', 
            'monthlyRevenue', 
            'topMovies', 
            'topCustomers'
        ));
    }

    /**
     * Reportes detallados de ingresos
     */
    public function incomeReports(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->subMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        // Ingresos por día en el rango
        $dailyIncome = Payment::select(
                DB::raw('DATE(payment_date) as date'),
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as transactions')
            )
            ->whereBetween('payment_date', [$dateFrom, $dateTo])
            ->groupBy(DB::raw('DATE(payment_date)'))
            ->orderBy('date', 'desc')
            ->get();

        // Ingresos por tienda
        $incomeByStore = Payment::select(
                'store.store_id',
                'address.address',
                'city.city',
                DB::raw('SUM(payment.amount) as total'),
                DB::raw('COUNT(payment.payment_id) as transactions')
            )
            ->join('rental', 'payment.rental_id', '=', 'rental.rental_id')
            ->join('inventory', 'rental.inventory_id', '=', 'inventory.inventory_id')
            ->join('store', 'inventory.store_id', '=', 'store.store_id')
            ->join('address', 'store.address_id', '=', 'address.address_id')
            ->join('city', 'address.city_id', '=', 'city.city_id')
            ->whereBetween('payment.payment_date', [$dateFrom, $dateTo])
            ->groupBy('store.store_id', 'address.address', 'city.city')
            ->orderBy('total', 'desc')
            ->get();

        // Ingresos por categoría
        $incomeByCategory = Payment::select(
                'category.name as category',
                DB::raw('SUM(payment.amount) as total'),
                DB::raw('COUNT(payment.payment_id) as transactions')
            )
            ->join('rental', 'payment.rental_id', '=', 'rental.rental_id')
            ->join('inventory', 'rental.inventory_id', '=', 'inventory.inventory_id')
            ->join('film', 'inventory.film_id', '=', 'film.film_id')
            ->join('film_category', 'film.film_id', '=', 'film_category.film_id')
            ->join('category', 'film_category.category_id', '=', 'category.category_id')
            ->whereBetween('payment.payment_date', [$dateFrom, $dateTo])
            ->groupBy('category.category_id', 'category.name')
            ->orderBy('total', 'desc')
            ->get();

        $totalIncome = $dailyIncome->sum('total');
        $totalTransactions = $dailyIncome->sum('transactions');

        $this->logActivity('other', 'Generó reporte de ingresos', [
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ]);

        return view('admin.reports.income', compact(
            'dailyIncome',
            'incomeByStore', 
            'incomeByCategory',
            'totalIncome',
            'totalTransactions',
            'dateFrom',
            'dateTo'
        ));
    }

    /**
     * Reporte de películas más rentadas
     */
    public function topMovies(Request $request)
    {
        $limit = $request->get('limit', 20);
        $categoryId = $request->get('category_id');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $query = Film::select(
                'film.film_id',
                'film.title',
                'film.release_year',
                'film.rental_rate',
                'category.name as category',
                DB::raw('COUNT(rental.rental_id) as rental_count'),
                DB::raw('SUM(payment.amount) as total_revenue')
            )
            ->join('inventory', 'film.film_id', '=', 'inventory.film_id')
            ->join('rental', 'inventory.inventory_id', '=', 'rental.inventory_id')
            ->leftJoin('payment', 'rental.rental_id', '=', 'payment.rental_id')
            ->join('film_category', 'film.film_id', '=', 'film_category.film_id')
            ->join('category', 'film_category.category_id', '=', 'category.category_id')
            ->groupBy('film.film_id', 'film.title', 'film.release_year', 'film.rental_rate', 'category.name');

        if ($categoryId) {
            $query->where('category.category_id', $categoryId);
        }

        if ($dateFrom) {
            $query->where('rental.rental_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->where('rental.rental_date', '<=', $dateTo);
        }

        $topMovies = $query->orderBy('rental_count', 'desc')
                          ->limit($limit)
                          ->get();

        // Obtener categorías para el filtro
        $categories = DB::table('category')->orderBy('name')->get();

        $this->logActivity('other', 'Consultó películas más rentadas');

        return view('admin.reports.top-movies', compact(
            'topMovies', 
            'categories',
            'limit',
            'categoryId',
            'dateFrom',
            'dateTo'
        ));
    }

    /**
     * Reporte de clientes con mayor número de rentas
     */
    public function topCustomers(Request $request)
    {
        $limit = $request->get('limit', 20);
        $storeId = $request->get('store_id');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $query = Customer::select(
                'customer.customer_id',
                'customer.first_name',
                'customer.last_name',
                'customer.email',
                'customer.create_date',
                'store.store_id',
                'address.address as store_address',
                DB::raw('COUNT(rental.rental_id) as rental_count'),
                DB::raw('SUM(payment.amount) as total_spent'),
                DB::raw('MAX(rental.rental_date) as last_rental')
            )
            ->join('rental', 'customer.customer_id', '=', 'rental.customer_id')
            ->leftJoin('payment', 'rental.rental_id', '=', 'payment.rental_id')
            ->join('store', 'customer.store_id', '=', 'store.store_id')
            ->join('address', 'store.address_id', '=', 'address.address_id')
            ->where('customer.active', 1)
            ->groupBy(
                'customer.customer_id',
                'customer.first_name', 
                'customer.last_name',
                'customer.email',
                'customer.create_date',
                'store.store_id',
                'address.address'
            );

        if ($storeId) {
            $query->where('customer.store_id', $storeId);
        }

        if ($dateFrom) {
            $query->where('rental.rental_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->where('rental.rental_date', '<=', $dateTo);
        }

        $topCustomers = $query->orderBy('rental_count', 'desc')
                             ->limit($limit)
                             ->get();

        // Obtener tiendas para el filtro
        $stores = DB::table('store')
            ->join('address', 'store.address_id', '=', 'address.address_id')
            ->join('city', 'address.city_id', '=', 'city.city_id')
            ->select('store.store_id', 'address.address', 'city.city')
            ->orderBy('store.store_id')
            ->get();

        $this->logActivity('other', 'Consultó clientes con mayor número de rentas');

        return view('admin.reports.top-customers', compact(
            'topCustomers',
            'stores',
            'limit',
            'storeId',
            'dateFrom',
            'dateTo'
        ));
    }

    /**
     * Registrar actividad en logs
     */
    private function logActivity($type, $name, $properties = [])
    {
        \App\Models\ActivityLog::create([
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'action_type' => $type,
            'action_name' => $name,
            'description' => $name,
            'properties' => json_encode($properties),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'severity' => 'info',
        ]);
    }
}