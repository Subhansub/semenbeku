<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{
    AuthController,
    DashboardController,
    ProductController,
    OrderController,
    UserController,
    StockController,
    ReportController,
    ShippingController,
    SettingsController,
    NotificationController
};

/* ADMIN ROUTES */

Route::prefix('admin')->name('admin.')->group(function () {
    /* PROTECTED ADMIN */
    Route::middleware(['auth', 'admin'])->group(function () {

        // DASHBOARD
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // PRODUCTS
        Route::resource('products', ProductController::class);

        Route::patch('products/{product}/stock', [ProductController::class, 'updateStock'])
            ->name('products.update-stock');

        // ORDERS (ADMIN ONLY)
        Route::resource('orders', OrderController::class)
            ->except(['create', 'store']);

        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.update-status');

        // CUSTOMERS
        Route::resource('customers', UserController::class);

        // STOCK
        Route::prefix('stock')->name('stock.')->group(function () {
            Route::get('/', [StockController::class, 'index'])->name('index');
            Route::post('/adjust', [StockController::class, 'adjust'])->name('adjust');
            Route::get('/history', [StockController::class, 'history'])->name('history');
            Route::get('/low-alerts', [StockController::class, 'lowAlerts'])->name('low-alerts');
        });

        // REPORTS
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/sales', [ReportController::class, 'sales'])->name('sales');
            Route::get('/export', [ReportController::class, 'export'])->name('export');
        });

        // SHIPPING
        Route::resource('shipping', ShippingController::class)->except(['destroy']);

        Route::patch('shipping/{shipping}/track', [ShippingController::class, 'updateTracking'])
            ->name('shipping.track');

        Route::delete('shipping/{shipping}', [ShippingController::class, 'destroy'])
            ->name('shipping.destroy');

        // SETTINGS
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingsController::class, 'index'])->name('index');
            Route::put('/general', [SettingsController::class, 'updateGeneral'])->name('general');
            Route::put('/password', [SettingsController::class, 'updatePassword'])->name('password');
            Route::put('/categories', [SettingsController::class, 'updateCategories'])->name('categories');
        });

        Route::get('/payment/{id}', function ($id) {
            $order = \App\Models\Order::findOrFail($id);
            return view('user.payment', compact('order'));
        })->name('payment.page');
    });

Route::middleware('auth')->group(function () {

    Route::get('/payment', function () {

        $checkout = session('pending_checkout');

        if (!$checkout) {
            return redirect('/katalog')->with('error', 'Tidak ada checkout');
        }

        $order = Order::where('user_id', auth()->id())
            ->latest()
            ->first();

        return view('user.payment', compact('order'));
    })->name('payment.page');

    Route::post('/payment/{id}', [PaymentController::class, 'submit'])
        ->name('payment.submit');
});

});

Route::get('/admin/notifications/read/{id}', [NotificationController::class, 'read']
    )->name('admin.notifications.read');