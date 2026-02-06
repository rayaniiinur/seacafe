<?php

use Illuminate\Support\Facades\Route;
use App\Models\Menu;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| PUBLIC PAGES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
});

Route::get('/menu', function () {
    $menus = Menu::all();
    return view('menu', compact('menus'));
});

Route::get('/menu/{menu}', function (Menu $menu) {
    return view('menu-detail', compact('menu'));
});

Route::view('/about', 'about');
Route::view('/contact', 'contact');


/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return redirect('/admin/menu');
})->middleware('auth')->name('dashboard');


/*
|--------------------------------------------------------------------------
| PROFILE (breeze default)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| ADMIN MENU (CRUD)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/admin/menu', [MenuController::class, 'index']);
    Route::get('/admin/menu/create', [MenuController::class, 'create']);
    Route::post('/admin/menu', [MenuController::class, 'store']);
    Route::get('/admin/menu/{menu}/edit', [MenuController::class, 'edit']);
    Route::put('/admin/menu/{menu}', [MenuController::class, 'update']);
    Route::delete('/admin/menu/{menu}', [MenuController::class, 'destroy']);
});


/*
|--------------------------------------------------------------------------
| CART AND ORDER MANAGEMENT
|--------------------------------------------------------------------------
*/

// Route::middleware('auth')->group(function () {
//     Route::post('/cart/add/{menu}', [OrderController::class, 'addToCart']);
//     Route::post('/cart/update', [OrderController::class, 'updateCart']);
//     Route::post('/checkout', [OrderController::class, 'checkout']);
//     Route::get('/admin/orders', [OrderController::class, 'index']);
// });


/*
|--------------------------------------------------------------------------
| AUTH ROUTES (login register logout)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
