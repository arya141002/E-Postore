<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $todayStart = Carbon::today();
        $todayEnd = Carbon::today()->endOfDay();

        $omzetToday = (float) DB::table('sales')
            ->whereBetween('sale_date', [$todayStart, $todayEnd])
            ->sum('total_amount');

        $transactionsToday = (int) DB::table('sales')
            ->whereBetween('sale_date', [$todayStart, $todayEnd])
            ->count();

        $itemsSoldToday = (int) DB::table('sale_details')
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->whereBetween('sales.sale_date', [$todayStart, $todayEnd])
            ->sum('sale_details.quantity');

        $latestPurchaseSub = DB::table('purchases as p1')
            ->select('p1.product_id', 'p1.unit_price')
            ->join(
                DB::raw('(SELECT product_id, MAX(id) as max_id FROM purchases GROUP BY product_id) as p2'),
                function ($join) {
                    $join->on('p1.product_id', '=', 'p2.product_id')
                        ->on('p1.id', '=', 'p2.max_id');
                }
            );

        $estimatedGrossProfitToday = (float) DB::table('sale_details')
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->leftJoinSub($latestPurchaseSub, 'lp', function ($join) {
                $join->on('sale_details.product_id', '=', 'lp.product_id');
            })
            ->whereBetween('sales.sale_date', [$todayStart, $todayEnd])
            ->selectRaw('SUM((sale_details.price - COALESCE(lp.unit_price, 0)) * sale_details.quantity) as gross_profit')
            ->value('gross_profit');

        $totalSkuActive = (int) DB::table('products')->where('status', 'active')->count();
        $lowStockCount = (int) DB::table('products')
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->where('stock', '>', 0)
            ->count();
        $outOfStockCount = (int) DB::table('products')
            ->where('stock', '<=', 0)
            ->count();

        $criticalStocks = DB::table('products')
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->orderBy('stock')
            ->limit(10)
            ->get(['sku', 'name', 'stock', 'minimum_stock']);

        $recentTransactions = DB::table('sales')
            ->leftJoin('users', 'sales.user_id', '=', 'users.id')
            ->orderByDesc('sales.sale_date')
            ->limit(8)
            ->get([
                'sales.invoice_number',
                'sales.sale_date',
                'sales.total_amount',
                'sales.payment_method',
                'users.name as cashier_name',
            ]);

        $topProducts = DB::table('sale_details')
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->where('sales.sale_date', '>=', Carbon::now()->subDays(30))
            ->groupBy('sale_details.product_id', 'products.name')
            ->orderByDesc(DB::raw('SUM(sale_details.quantity)'))
            ->limit(10)
            ->get([
                'products.name as product_name',
                DB::raw('SUM(sale_details.quantity) as sold_qty'),
                DB::raw('SUM(sale_details.subtotal) as sold_amount'),
            ]);

        $dailySalesRaw = DB::table('sales')
            ->where('sale_date', '>=', Carbon::today()->subDays(6))
            ->selectRaw('DATE(sale_date) as period, SUM(total_amount) as total')
            ->groupBy(DB::raw('DATE(sale_date)'))
            ->pluck('total', 'period');

        $dailyPurchaseRaw = DB::table('purchases')
            ->where('purchase_date', '>=', Carbon::today()->subDays(6))
            ->selectRaw('DATE(purchase_date) as period, SUM(total_price) as total')
            ->groupBy(DB::raw('DATE(purchase_date)'))
            ->pluck('total', 'period');

        $stockFlowInRaw = DB::table('stock_movements')
            ->where('movement_date', '>=', Carbon::today()->subDays(6))
            ->where('direction', 'in')
            ->selectRaw('DATE(movement_date) as period, SUM(quantity) as total')
            ->groupBy(DB::raw('DATE(movement_date)'))
            ->pluck('total', 'period');

        $stockFlowOutRaw = DB::table('stock_movements')
            ->where('movement_date', '>=', Carbon::today()->subDays(6))
            ->where('direction', 'out')
            ->selectRaw('DATE(movement_date) as period, SUM(quantity) as total')
            ->groupBy(DB::raw('DATE(movement_date)'))
            ->pluck('total', 'period');

        $labels = [];
        $dailySales = [];
        $dailyPurchases = [];
        $stockIn = [];
        $stockOut = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $key = $date->toDateString();
            $labels[] = $date->locale('id')->translatedFormat('d M');
            $dailySales[] = (float) ($dailySalesRaw[$key] ?? 0);
            $dailyPurchases[] = (float) ($dailyPurchaseRaw[$key] ?? 0);
            $stockIn[] = (int) ($stockFlowInRaw[$key] ?? 0);
            $stockOut[] = (int) ($stockFlowOutRaw[$key] ?? 0);
        }

        return view('admin.dashboard', [
            'kpi' => [
                'omzet_today' => $omzetToday,
                'transactions_today' => $transactionsToday,
                'items_sold_today' => $itemsSoldToday,
                'estimated_gross_profit_today' => $estimatedGrossProfitToday,
                'sku_active' => $totalSkuActive,
                'low_stock' => $lowStockCount,
                'out_of_stock' => $outOfStockCount,
            ],
            'charts' => [
                'labels' => $labels,
                'sales' => $dailySales,
                'purchases' => $dailyPurchases,
                'stock_in' => $stockIn,
                'stock_out' => $stockOut,
            ],
            'topProducts' => $topProducts,
            'recentTransactions' => $recentTransactions,
            'criticalStocks' => $criticalStocks,
        ]);
    }
}
