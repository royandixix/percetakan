<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    ProfileController,
    OwnerController,
    StokbarangController,
    BarangmasukController,
    BarangkeluarController
};

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard Redirect (ROLE BASED)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = auth()->user();

    return match ($user->usertype) {
        'admin' => redirect()->route('stokbarang.index'),
        'owner' => redirect()->route('owner.dashboard'),
        default => redirect('/'),
    };
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // STOK BARANG (RESOURCE)
    Route::resource('stokbarang', StokbarangController::class)->middleware('auth');
    Route::get('stokbarang/export-pdf', [StokbarangController::class, 'exportPDF'])
        ->name('stokbarang.export-pdf');

    // BARANG MASUK
    Route::prefix('barangmasuk')->group(function () {
        Route::get('/', [BarangmasukController::class, 'index'])->name('barangmasuk.index');
        Route::get('/create', [BarangmasukController::class, 'create'])->name('barangmasuk.create');
        Route::post('/', [BarangmasukController::class, 'store'])->name('barangmasuk.store');
        Route::get('/{id}/edit', [BarangmasukController::class, 'edit'])->name('barangmasuk.edit');
        Route::patch('/{id}', [BarangmasukController::class, 'update'])->name('barangmasuk.update');
        Route::delete('/{id}', [BarangmasukController::class, 'destroy'])->name('barangmasuk.destroy');
    });

    // BARANG KELUAR
    Route::prefix('barangkeluar')->group(function () {
        Route::get('/', [BarangkeluarController::class, 'index'])->name('barangkeluar.index');
        Route::get('/create', [BarangkeluarController::class, 'create'])->name('barangkeluar.create');
        Route::post('/', [BarangkeluarController::class, 'store'])->name('barangkeluar.store');
        Route::delete('/{id}', [BarangkeluarController::class, 'destroy'])->name('barangkeluar.destroy');
    });

    // OWNER
    Route::get('/owner/dashboard', [OwnerController::class, 'laporan'])->name('owner.dashboard');
    Route::get('/laporan/filter', [OwnerController::class, 'filter'])->name('owner.filter');
    Route::get('/laporan/export-pdf', [OwnerController::class, 'exportPDF'])->name('owner.export-pdf');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
