<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\View\Composers\MenuComposer;
use App\Models\SystemSetting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.layout', MenuComposer::class);

        View::composer('*', function ($view) {
            $systemSetting = null;
            $headerNotifications = collect();
            $headerNotificationCount = 0;

            try {
                if (Schema::hasTable('system_settings')) {
                    $systemSetting = SystemSetting::query()->first();
                }

                if (Auth::check() && ($systemSetting->notification_enabled ?? true)) {
                    if (Schema::hasTable('products')) {
                        $outOfStock = DB::table('products')->where('stock', '<=', 0)->count();
                        $lowStock = DB::table('products')
                            ->whereColumn('stock', '<=', 'minimum_stock')
                            ->where('stock', '>', 0)
                            ->count();

                        if ($outOfStock > 0) {
                            $headerNotifications->push([
                                'title' => 'Stok Habis',
                                'message' => "{$outOfStock} produk stok habis.",
                                'icon_bg' => 'bg-danger',
                                'icon' => 'typcn typcn-warning-outline',
                                'url' => route('stock.card'),
                            ]);
                            $headerNotificationCount += $outOfStock;
                        }

                        if ($lowStock > 0) {
                            $headerNotifications->push([
                                'title' => 'Stok Menipis',
                                'message' => "{$lowStock} produk di bawah minimum.",
                                'icon_bg' => 'bg-warning',
                                'icon' => 'typcn typcn-info-outline',
                                'url' => route('stock.card'),
                            ]);
                            $headerNotificationCount += $lowStock;
                        }
                    }

                    if (Schema::hasTable('sales')) {
                        $latestSale = DB::table('sales')
                            ->orderByDesc('sale_date')
                            ->first(['invoice_number', 'sale_date', 'total_amount']);

                        if ($latestSale) {
                            $headerNotifications->push([
                                'title' => 'Transaksi Terbaru',
                                'message' => $latestSale->invoice_number . ' - Rp ' . number_format((float) $latestSale->total_amount, 0, ',', '.'),
                                'icon_bg' => 'bg-success',
                                'icon' => 'typcn typcn-shopping-cart',
                                'url' => route('transaction_history'),
                            ]);
                            $headerNotificationCount += 1;
                        }
                    }
                }
            } catch (\Throwable $th) {
                $systemSetting = null;
                $headerNotifications = collect();
                $headerNotificationCount = 0;
            }

            $view->with('systemSetting', $systemSetting);
            $view->with('headerNotifications', $headerNotifications->take(5));
            $view->with('headerNotificationCount', min(99, $headerNotificationCount));
        });
    }
}
