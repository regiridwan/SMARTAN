<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminVerificationController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Petani\StockController as PetaniStockController;
use App\Http\Controllers\Petani\OrderController as PetaniOrderController;
use App\Http\Controllers\Pengantar\ShipmentController as PengantarShipmentController;
use App\Http\Controllers\Pengepul\CatalogController as PengepulCatalogController;
use App\Http\Controllers\Pengepul\OrderController as PengepulOrderController;
use App\Http\Controllers\Pengepul\QcController as PengepulQcController;
use App\Http\Controllers\Admin\DisputeController as AdminDisputeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini didefinisikan seluruh routing aplikasi Sistem Distribusi Hasil Panen.
| Route /login dan /logout ditempatkan di luar middleware verified.account atau
| role tertentu agar tidak terjebak error 403 saat berpindah akun atau mengakses login.
|
*/

Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->role !== 'admin' && !$user->is_verified) {
            return redirect()->route('verification.pending');
        }
        return match ($user->role) {
            'admin' => redirect('/admin/dashboard'),
            'petani' => redirect('/petani/dashboard'),
            'pengantar' => redirect('/pengantar/dashboard'),
            'pengepul' => redirect('/pengepul/dashboard'),
            default => redirect('/dashboard'),
        };
    }
    return redirect('/login');
});

// Guest & Auth Management Routes (Di luar middleware verified.account atau role tertentu)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Route logout memerlukan autentikasi tetapi TIDAK boleh di dalam middleware verified.account
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/menunggu-verifikasi', function () {
        $user = auth()->user();
        if ($user->role === 'admin' || $user->is_verified) {
            return redirect('/');
        }
        return view('auth.pending-approval', compact('user'));
    })->name('verification.pending');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Admin Routes
    Route::middleware('can:access-admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/verifikasi', [AdminVerificationController::class, 'index'])->name('verification.index');
        Route::post('/verifikasi/{user}/approve', [AdminVerificationController::class, 'approve'])->name('verification.approve');
        Route::post('/verifikasi/{user}/reject', [AdminVerificationController::class, 'reject'])->name('verification.reject');
        Route::get('/stock-approvals', [\App\Http\Controllers\Admin\StockApprovalController::class, 'index'])->name('stock-approvals.index');
        Route::patch('/stock-approvals/{stock}/approve', [\App\Http\Controllers\Admin\StockApprovalController::class, 'approve'])->name('stock-approvals.approve');
        Route::patch('/stock-approvals/{stock}/reject', [\App\Http\Controllers\Admin\StockApprovalController::class, 'reject'])->name('stock-approvals.reject');
        Route::get('/disputes', [AdminDisputeController::class, 'index'])->name('disputes.index');
        Route::post('/disputes/{dispute}/resolve', [AdminDisputeController::class, 'resolve'])->name('disputes.resolve');
        Route::get('/accommodations', [\App\Http\Controllers\Admin\AccommodationController::class, 'index'])->name('accommodations.index');
        Route::post('/accommodations', [\App\Http\Controllers\Admin\AccommodationController::class, 'store'])->name('accommodations.store');
        Route::put('/accommodations/{accommodation}', [\App\Http\Controllers\Admin\AccommodationController::class, 'update'])->name('accommodations.update');
        Route::patch('/accommodations/{accommodation}/verify', [\App\Http\Controllers\Admin\AccommodationController::class, 'verify'])->name('accommodations.verify');
        Route::delete('/accommodations/{accommodation}', [\App\Http\Controllers\Admin\AccommodationController::class, 'destroy'])->name('accommodations.destroy');
        Route::get('/monitoring', [\App\Http\Controllers\Admin\MonitoringController::class, 'index'])->name('monitoring.index');
        Route::get('/monitoring/{order}', [\App\Http\Controllers\Admin\MonitoringController::class, 'show'])->name('monitoring.show');
    });



    // Petani Routes (Verified Gate)
    Route::middleware(['verified.account'])->prefix('petani')->name('petani.')->group(function () {
        Route::get('/dashboard', fn() => view('dashboard', ['role' => 'petani']))->name('dashboard');
        Route::get('/stocks', [PetaniStockController::class, 'index'])->name('stocks.index');
        Route::post('/stocks', [PetaniStockController::class, 'store'])->name('stocks.store');
        Route::patch('/stocks/{stock}/toggle', [PetaniStockController::class, 'toggle'])->name('stocks.toggle');
        Route::get('/orders', [PetaniOrderController::class, 'index'])->name('orders.index');
        Route::post('/orders/{order}/respond', [PetaniOrderController::class, 'respond'])->name('orders.respond');
        Route::post('/orders/{order}/pickup', [PetaniOrderController::class, 'requestPickup'])->name('orders.pickup');
    });

    // Pengantar Routes (Verified Gate)
    Route::middleware(['verified.account'])->prefix('pengantar')->name('pengantar.')->group(function () {
        Route::get('/dashboard', fn() => view('dashboard', ['role' => 'pengantar']))->name('dashboard');
        Route::get('/shipments', [PengantarShipmentController::class, 'index'])->name('shipments.index');
        Route::post('/shipments/{shipment}/claim', [PengantarShipmentController::class, 'claim'])->name('shipments.claim');
        Route::patch('/shipments/{shipment}/status', [PengantarShipmentController::class, 'updateStatus'])->name('shipments.status');
    });

    // Pengepul Routes (Verified Gate)
    Route::middleware(['verified.account'])->prefix('pengepul')->name('pengepul.')->group(function () {
        Route::get('/dashboard', fn() => view('dashboard', ['role' => 'pengepul']))->name('dashboard');
        Route::get('/catalog', [PengepulCatalogController::class, 'index'])->name('catalog.index');
        Route::post('/shipping/estimate', [PengepulCatalogController::class, 'estimateShipping'])->name('shipping.estimate');
        Route::post('/catalog/{stock}/order', [PengepulCatalogController::class, 'storeOrder'])->name('catalog.order');
        Route::get('/orders', [PengepulOrderController::class, 'index'])->name('orders.index');
        Route::get('/qc', [PengepulQcController::class, 'index'])->name('qc.index');
        Route::post('/qc/{order}', [PengepulQcController::class, 'store'])->name('qc.store');
    });
});



