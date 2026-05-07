<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\SystemManagementController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    //
    Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
    Route::get('/menus/data', [MenuController::class, 'data'])->name('menus.data');
    Route::post('/menus', [MenuController::class, 'store'])->name('menus.store');
    Route::get('/menus/{id}', [MenuController::class, 'filter'])->name('menus.filter');
    Route::put('/menus/{id}', [MenuController::class, 'update'])->name('menus.update');
    Route::delete('/menus/{id}', [MenuController::class, 'destroy'])->name('menus.destroy');

    // POS
    Route::get('/point-of-sales', [SaleController::class, 'pos'])->name('point_of_sales');

    Route::get('/produk', [ProdukController::class, 'index'])->name('produk');
    Route::get('/produk/data', [ProdukController::class, 'data'])->name('produk.data');
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/{id}', [ProdukController::class, 'filter'])->name('produk.filter');
    Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    Route::post('/produk/barcode', [ProdukController::class, 'getByBarcode'])->name('produk.barcode');

    //Categories
    Route::get('/categories', [CategoriesController::class, 'index'])->name('categories');
    Route::get('/categories/data', [CategoriesController::class, 'data'])->name('categories.data');
    Route::post('/categories', [CategoriesController::class, 'store'])->name('categories.store');
    Route::get('/categories/{id}', [CategoriesController::class, 'filter'])->name('categories.filter');
    Route::put('/categories/{id}', [CategoriesController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategoriesController::class, 'destroy'])->name('categories.destroy');


    //Penjualan
    Route::get('/sales', [SaleController::class, 'index'])->name('sales');
    Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');
    Route::get('/sales/data', [SaleController::class, 'data'])->name('sales.data');
    Route::get('/sales/print', [SaleController::class, 'print'])->name('sales.print');
    Route::get('/transaction-history', [SaleController::class, 'history'])->name('transaction_history');
    Route::get('/transaction-history/data', [SaleController::class, 'historyData'])->name('transaction_history.data');

    //Purchase
    Route::get('/purchase', [PurchaseController::class, 'index'])->name('purchase');
    Route::post('/purchase', [PurchaseController::class, 'store'])->name('purchase.store');
    Route::get('/purchase/data', [PurchaseController::class, 'data'])->name('purchase.data');

    //Stock
    Route::get('/stock-card', [StockController::class, 'card'])->name('stock.card');
    Route::get('/stock-card/data', [StockController::class, 'cardData'])->name('stock.card.data');
    Route::get('/stock-opname', [StockController::class, 'opname'])->name('stock.opname');
    Route::post('/stock-opname', [StockController::class, 'storeOpname'])->name('stock.opname.store');

    //Member
    Route::get('/member', [MemberController::class, 'index'])->name('member');
    Route::get('/member/data', [MemberController::class, 'data'])->name('member.data');
    Route::post('/member', [MemberController::class, 'store'])->name('member.store');
    Route::get('/member/{id}', [MemberController::class, 'filter'])->name('member.filter');
    Route::put('/member/{id}', [MemberController::class, 'update'])->name('member.update');
    Route::delete('/member/{id}', [MemberController::class, 'destroy'])->name('member.destroy');
    Route::get('/member-lookup', [MemberController::class, 'lookup'])->name('member.lookup');

    //User Management
    Route::get('/user-management', [UserManagementController::class, 'index'])->name('user_management');
    Route::get('/user-management/data', [UserManagementController::class, 'data'])->name('user_management.data');
    Route::post('/user-management', [UserManagementController::class, 'store'])->name('user_management.store');
    Route::get('/user-management/{id}', [UserManagementController::class, 'filter'])->name('user_management.filter');
    Route::put('/user-management/{id}', [UserManagementController::class, 'update'])->name('user_management.update');
    Route::delete('/user-management/{id}', [UserManagementController::class, 'destroy'])->name('user_management.destroy');

    //System Management
    Route::get('/system-management', [SystemManagementController::class, 'index'])->name('system_management');
    Route::put('/system-management', [SystemManagementController::class, 'update'])->name('system_management.update');
});

require __DIR__.'/auth.php';
