<?php

use Illuminate\Support\Facades\Route;

//CONTROLLERS
use App\Http\Controllers\User\ProductController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\TrackingController;
use App\Models\Order;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\UserOrderController;
use App\Http\Controllers\User\FasilitasController;


// USER ROUTES

// HOME
Route::get('/', [ProductController::class, 'index']);

// KATALOG
Route::get('/katalog', [ProductController::class, 'allProducts'])->name('katalog');

// DASHBOARD
Route::get('/dashboard', function () { 
    return view('dashboard'); })->middleware(['auth'])->name('dashboard');

// CART (AUTH REQUIRED)
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::post('/checkout-selected', [CartController::class, 'checkoutSelected'])->middleware('auth')->name('cart.checkout.selected');
});

// ORDER (CHECKOUT)
Route::middleware('auth')->group(function () {
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
});

// PAYMENT
Route::get('/payment', [PaymentController::class, 'index'])
    ->name('payment.page');

Route::post('/payment', [PaymentController::class, 'submit'])
    ->name('payment.submit');


Route::post('/buy-now', [PaymentController::class, 'buyNow'])
    ->middleware('auth')
    ->name('buy.now');

//PROFILE
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// AUTH ROUTES
require __DIR__.'/auth.php';

//ADMIN ROUTES
Route::prefix('admin') ->middleware(['auth', 'admin']) ->name('admin.') ->group(function () {

// PAYMENT APPROVAL
Route::post('/payment/{id}/approve', [OrderController::class, 'approvePayment']) ->name('payment.approve');
Route::post('/payment/{id}/reject', [OrderController::class, 'rejectPayment']) ->name('payment.reject');

// ORDERS
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
//Route::get('/orders/{id}/approve', [OrderController::class, 'approve'])->name('orders.approve');
//Route::get('/orders/{id}/reject', [OrderController::class, 'reject'])->name('orders.reject');

// NOTIFICATIONS
Route::get('/notifications', function () {
    return view('admin.notifications.index'); })->name('notifications.index');
});

//notifikasi
Route::prefix('admin') ->middleware(['auth', 'admin']) ->name('admin.') ->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index']) ->name('notifications.index');
    Route::post('/notifications/read/{id}', [NotificationController::class, 'read']) ->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll']) ->name('notifications.readAll');
    Route::delete('/notifications/delete/{id}', [NotificationController::class, 'destroy']) ->name('notifications.destroy');
    Route::delete('/notifications/delete-all', [NotificationController::class, 'deleteAll']) ->name('notifications.deleteAll');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit']) ->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update']) ->name('profile.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/my-orders', [TrackingController::class, 'myOrders']) ->name('my.orders');
});


Route::get('/tracking', [OrderController::class, 'tracking'])
    ->name('tracking.check');

    //Route::get('/checkout/{product}', function ($product) { $product = \App\Models\Product::findOrFail($product);
        //return view('user.checkout', compact('product'));})->middleware('auth')->name('checkout');


//hapsu kai pesan user
Route::delete('/my-orders/{id}', [UserOrderController::class, 'destroy'])
    ->name('my.orders.destroy')
    ->middleware('auth');

Route::get('/tracking', [OrderController::class, 'trackingIndex'])
    ->name('tracking.index');
Route::get('/tracking/check', [OrderController::class, 'tracking'])
    ->name('tracking.check');

    
Route::get('/fasilitas/laboratorium', [FasilitasController::class, 'laboratorium']);
Route::get('/fasilitas/kandang', [FasilitasController::class, 'kandang']);
Route::get('/fasilitas/cold-storage', [FasilitasController::class, 'coldStorage']);

Route::get('/fasilitas', [FasilitasController::class, 'index'])
    ->name('fasilitas.index');

// Halaman detail fasilitas berdasarkan slug
Route::get('/fasilitas/{slug}', function ($slug) {
    $allowed = [
        'ebv',
        'sapi-mastitis',
        'danpak',
        'evaluasi',
        'Milk-Fever-Pada-Sapi',
        'mengenal-heritabilitas',
        'pengaruh',
        'persilangan-sapi',
        'semen',
    ];

    // Jika slug tidak ada, tampilkan 404
    if (!in_array($slug, $allowed)) {
        abort(404);
    }

    return view('user.fasilitas.' . $slug);})->name('fasilitas.show');

/*layanan*/
Route::get('/layanan', function () {return view('user.layanan.index');})
    ->name('layanan.index');

// Halaman detail layanan
Route::get('/layanan/{slug}', function ($slug) {
    $allowed = [
        'penjualan-semen-beku',
        'bimtek',
        'laboratorium-uji-mutu',
        'eduwisata',
        'instruktur-juri',
        'tuk',
        'jasa-teknis',
        'pakan-benih',
        'sewa-aset',
        'bank-sperma',
        'konsultasi'
    ];
    // Jika slug tidak ada, tampilkan 404
    if (!in_array($slug, $allowed)) { abort(404); }
        return view('user.layanan.' . $slug);})->name('layanan.show');

Route::get('/pakan', function () {
    return view('user.layanan.pakan');})->name('pakan');

Route::get('/eduwisata', function () {
    return view('user.layanan.eduwisata');})->name('eduwisata');

Route::get('/pakan', function () {
    return view('user.layanan.bimtek');})->name('bimtek');
    
Route::get('/bimtek', function () {
    return view('user.layanan.pakan');})->name('pakan');