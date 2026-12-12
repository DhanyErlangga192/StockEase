<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\StockTransaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Dashboard Statistics
        $totalItems = Item::count();

        $totalCategories = Category::count();

        $totalStock = Item::sum('stock');

        $lowStockItems = Item::where('stock', '<=', 5)->count();

        // Low Stock Items List
        $lowStockItemList = Item::with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        // Recent Transactions
        $recentTransactions = StockTransaction::with(['item', 'user'])
            ->latest()
            ->take(5)
            ->get();

        // Stock Movement: Last 7 Days
        $startDate = Carbon::today()->subDays(6);
        $endDate = Carbon::today()->endOfDay();

        $stockMovements = StockTransaction::select(
                DB::raw('DATE(created_at) as transaction_date'),
                'type',
                DB::raw('SUM(quantity) as total_quantity')
            )
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('transaction_date', 'type')
            ->get();

        // Prepare Chart Labels and Data
        $chartLabels = [];
        $stockInData = [];
        $stockOutData = [];

        for ($i = 0; $i < 7; $i++) {
            $date = Carbon::today()->subDays(6 - $i);
            $dateKey = $date->format('Y-m-d');

            $chartLabels[] = $date->format('d M');

            $stockIn = $stockMovements
                ->where('transaction_date', $dateKey)
                ->where('type', 'in')
                ->sum('total_quantity');

            $stockOut = $stockMovements
                ->where('transaction_date', $dateKey)
                ->where('type', 'out')
                ->sum('total_quantity');

            $stockInData[] = (int) $stockIn;
            $stockOutData[] = (int) $stockOut;
        }

        return view('dashboard', compact(
            'totalItems',
            'totalCategories',
            'totalStock',
            'lowStockItems',
            'lowStockItemList',
            'recentTransactions',
            'chartLabels',
            'stockInData',
            'stockOutData'
        ));
    }
}