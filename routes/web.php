<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\MidtransController;

// Landing page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Menu
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{slug}', [MenuController::class, 'show'])->name('menu.show');

// Keranjang
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::patch('/update/{rowId}', [CartController::class, 'update'])->name('update');
    Route::delete('/remove/{rowId}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/clear', [CartController::class, 'clear'])->name('clear');
});

// Checkout
Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::post('/voucher', [CheckoutController::class, 'applyVoucher'])->name('checkout.voucher');
    Route::get('/', [CheckoutController::class, 'index'])->name('index');
    Route::post('/process', [CheckoutController::class, 'process'])->name('process');
    Route::get('/success/{orderNumber}', [CheckoutController::class, 'success'])->name('success');
});

// Lacak pesanan
Route::get('/track', [OrderController::class, 'track'])->name('order.track');
Route::post('/track', [OrderController::class, 'trackResult'])->name('order.track.result');
Route::get('/order/{orderNumber}/print', [OrderController::class, 'printReceipt'])->name('order.print');

// Reservasi & kontak
Route::get('/reservation', [ReservationController::class, 'index'])->name('reservation.index');
Route::post('/reservation', [ReservationController::class, 'store'])->name('reservation.store');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Midtrans
Route::post('/midtrans/notification', [MidtransController::class, 'notification'])
    ->name('midtrans.notification')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

Route::get('/midtrans/finish', [MidtransController::class, 'finish'])
    ->name('midtrans.finish');

Route::get('/checkout/{orderNumber}/payment-token',
    [CheckoutController::class, 'getMidtransToken'])
    ->name('checkout.payment-token');

Route::get('/table/{number}/qr', function (string $number) {
    $table = \App\Models\Table::where('number', $number)->firstOrFail();
    $url   = route('menu.index') . '?table=' . $table->number;

    return view('table.qr', compact('table', 'url'));
})->name('table.qr');
