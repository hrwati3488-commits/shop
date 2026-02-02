<?php

use Illuminate\Support\Facades\Route;
use App\Models\Team;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\RipotController;
use App\Http\Controllers\ProfilController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\AdminPesananController;
use App\Http\Controllers\Admin\RipotController as AdminRipotController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\TeamController;
use App\Http\Controllers\SuperAdmin\UserController as SuperAdminUserController;

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');


Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index']);

    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::post('/profil/update', [ProfilController::class, 'updateProfil'])->name('profil.update');
    Route::post('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');

    Route::get('/ripot', [RipotController::class, 'index']);
    Route::post('/ripot', [RipotController::class, 'store']);
    Route::delete('/ripot/{ripot}', [RipotController::class, 'destroy']);

    Route::get('/team', function () {
        return view('user.team', [
            'teams' => Team::orderBy('nama')->get()
        ]);
    });
});


Route::middleware(['auth', 'user.active'])->group(function () {

    Route::get('/produk', [CartController::class, 'produk']);
    Route::get('/keranjang', [CartController::class, 'keranjang']);
    Route::post('/cart/add/{id}', [CartController::class, 'add']);
    Route::post('/cart/remove/{id}', [CartController::class, 'remove']);

    Route::post('/checkout', [PesananController::class, 'checkout']);
    Route::get('/pesanan', [PesananController::class, 'index']);
    Route::post('/pesanan/batal/{id}', [PesananController::class, 'batal']);
    Route::delete('/pesanan/{id}', [PesananController::class, 'destroy']);
});


Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/', [AdminDashboardController::class, 'index']);

        Route::get('/produk', [ProductController::class, 'index']);
        Route::get('/produk/create', [ProductController::class, 'create']);
        Route::post('/produk', [ProductController::class, 'store']);
        Route::get('/produk/{id}/edit', [ProductController::class, 'edit']);
        Route::put('/produk/{id}', [ProductController::class, 'update']);
        Route::delete('/produk/{id}', [ProductController::class, 'destroy']);

        Route::get('/pesanan', [AdminPesananController::class, 'index']);
        Route::post('/pesanan/{id}/status', [AdminPesananController::class, 'updateStatus']);
        Route::delete('/pesanan/{id}', [AdminPesananController::class, 'destroy']);

        Route::get('/ripot', [AdminRipotController::class, 'index']);
        Route::post('/ripot/{id}', [AdminRipotController::class, 'balas']);
        Route::delete('/ripot/{id}', [AdminRipotController::class, 'destroy']);

        Route::get('/users', [AdminUserController::class, 'index']);
        Route::post('/users/{id}/toggle-status', [AdminUserController::class, 'toggleStatus']);
    });


Route::middleware(['auth', 'role:superadmin'])
    ->prefix('superadmin')
    ->group(function () {

        Route::get('/', [SuperAdminDashboardController::class, 'index']);

        Route::get('/users', [SuperAdminUserController::class, 'index']);
        Route::post('/users/{id}/role', [SuperAdminUserController::class, 'updateRole']);

        Route::get('/teams', [TeamController::class, 'index']);
        Route::post('/teams', [TeamController::class, 'store']);
        Route::put('/teams/{id}', [TeamController::class, 'update']);
        Route::delete('/teams/{id}', [TeamController::class, 'destroy']);
    });
