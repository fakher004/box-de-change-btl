<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AchatController;
use App\Http\Controllers\VenteController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Api\ExchangeRateController;

// Routes publiques (login)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::get('/', function () {
    return redirect()->route('login');
});

// Routes protégées par authentification
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/achat', [AchatController::class, 'form'])->name('achat.form');
    Route::post('/achat', [AchatController::class, 'store'])->name('achat.store');
    Route::get('/vente', [VenteController::class, 'form'])->name('vente.form');
    Route::post('/vente', [VenteController::class, 'store'])->name('vente.store');
    Route::get('/transactions', [TransactionController::class, 'list'])->name('transactions.list');
    Route::get('/transactions/{type}/{id}/pdf', [TransactionController::class, 'generatePDF'])->name('transactions.pdf');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');



    Route::get('/download-ofs/achat/{filename}', function ($filename) {
        $path = public_path('MSG_OFS/achat/' . $filename);

        if (!file_exists($path)) {
            abort(404, 'Fichier non trouvé');
        }

        return response()->download($path);
    })->name('download.ofs.achat');
    Route::get('/download-ofs/vente/{filename}', function ($filename) {
        $path = public_path('MSG_OFS/vente/' . $filename);

        if (!file_exists($path)) {
            abort(404, 'Fichier non trouvé');
        }

        return response()->download($path);
    })->name('download.ofs.vente');


});

// Routes admin **non protégées** (accessible sans connexion)
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');

Route::prefix('admin')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('admin.dashboard');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');
});

// Routes API internes
Route::prefix('api')->middleware('api')->group(function () {
    Route::prefix('exchange-rates')->group(function () {
        Route::get('/', [ExchangeRateController::class, 'getRates']);
        Route::get('/convert', [ExchangeRateController::class, 'getRate']);
        Route::get('/index', [ExchangeRateController::class, 'index']);
    });
});



