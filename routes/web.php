<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN (SOLO admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'tenant', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'));

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('products', AdminProductController::class);
        Route::resource('users', AdminUserController::class)->except('show');
    });

/*
|--------------------------------------------------------------------------
| COMANDAS (admin + comandero)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'tenant', 'role:admin,comandero'])
    ->group(function () {
        Route::get('/comandas', [OrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/comandas/nueva', [OrderController::class, 'create'])
            ->name('orders.create');

        Route::post('/comandas', [OrderController::class, 'store'])
            ->name('orders.store');

        Route::patch('/comandas/{order}/estado', [OrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');
    });

/*
|--------------------------------------------------------------------------
| COCINA (admin + cocinero)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'tenant', 'role:admin,cocinero'])
    ->group(function () {
        Route::get('/cocina', [OrderController::class, 'kitchen'])
            ->name('orders.kitchen');

        Route::patch('/cocina/comandas/{order}/estado', [OrderController::class, 'updateStatus'])
            ->name('orders.updateStatusFromKitchen');
    });

require __DIR__ . '/auth.php';
