<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TamuController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\KeperluanController;
use App\Http\Controllers\BertemuController;
use App\Http\Controllers\UnitController;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return view('tamu.index');
});



Route::get('dashboard', function () {
    return view('admin.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login'); // Arahkan ke route login
})->name('logout');




Route::get('/export-tamu-pdf', [ExportController::class, 'tamuPDF'])->name('export.tamu.pdf');

Route::resource('tamu', TamuController::class)->only([
    'index', 'create', 'store', 'edit', 'update', 'destroy', 'show'
    , 'history'
]);
Route::resource('tamu', TamuController::class)->parameters([
    'tamu' => 'id'
]);

Route::post('/tamu/rate', [TamuController::class, 'rate'])->name('tamu.rate');


Route::get('/admin/tamudata', [AdminController::class, 'tamudata'])->name('admin.tamudata');

Route::get('/admin/datakepuasan', [AdminController::class, 'datakepuasan'])
     ->name('admin.datakepuasan');


Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');


Route::resource('keperluan', KeperluanController::class);
Route::resource('bertemu', BertemuController::class)->except(['show']);

Route::get('/dashboard', [AdminController::class, 'dashContent'])->name('dashboard');

Route::get('/export/tamu', [ExportController::class, 'exportTamu'])->name('export.tamu');

Route::resource('unit', UnitController::class);
Route::post('/tamu/{id}/checkout', [TamuController::class, 'checkout'])->name('tamu.checkout');
Route::post('/tamu/checkout-all', [TamuController::class, 'checkoutAll'])->name('tamu.checkoutAll');