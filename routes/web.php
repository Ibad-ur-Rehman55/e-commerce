<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Api\Customer\ProductUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Api\OrderController;

use App\Http\Controllers\Api\Customer\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\Customer\CheckoutController;
use App\Http\Controllers\Api\Customer\ContactController;
use App\Http\Controllers\Api\AdminContactController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

/*
|--------------------------------------------------------------------------
| AUTH DASHBOARD (default redirect handler)
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| ADMIN AREA (FULL ACCESS)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', function () {
            return Inertia::render('admin/Dashboard');
        })->name('admin.Dashboard');


        Route::get('/products/data', [ProductController::class, 'data'])
        ->name('products.data');
        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class);

        Route::get('/user', [UserController::class, 'index'])
        ->name('admin.user.Index');

    Route::get('/user/data', [UserController::class, 'data'])
        ->name('admin.user.data');

        Route::get('/orders/data', [OrderController::class, 'data'])
        ->name('orders.data');

        Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

        Route::get('/contacts', [AdminContactController::class, 'index'])
        ->name('admin.contacts.index');

        Route::get('/admin/contacts/data', [AdminContactController::class, 'data'])
    ->name('admin.contacts.data');
     });



/*
|--------------------------------------------------------------------------
| CUSTOMER AREA
|--------------------------------------------------------------------------
*/

Route::prefix('customer')
    ->middleware(['auth', 'role:customer'])
    ->group(function () {
        Route::get('/home', [ProductUserController::class, 'index'])
    ->name('customer.home');


    Route::get('/products', [ProductUserController::class, 'index'])->name('customer.products');
        Route::get('/cart', function () {
            return Inertia::render('customer/Cart');
        })->name('customer.cart');
Route::get('/products', [ProductUserController::class, 'products'])
    ->name('customer.products.index');
        Route::get('/products/{product}', [ProductUserController::class, 'show'])
    ->name('customer.products.show');
        Route::get('/orders', function () {
            return Inertia::render('customer/Orders');
        })->name('customer.orders');

        Route::post('/cart', [CartController::class,'store'])
    ->name('customer.cart.store');
    Route::get('/cart', [CartController::class, 'index'])
    ->name('customer.cart');

    Route::patch('/cart/{cart}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/cart/{cart}', [CartController::class, 'destroy'])
    ->name('cart.destroy');

    Route::post('/checkout', [CheckoutController::class, 'session'])
    ->name('checkout');

Route::get('/checkout/success', [CheckoutController::class, 'success'])
    ->name('checkout.success');

Route::get('/checkout/success', [CheckoutController::class, 'success'])
    ->name('checkout.success');



    Route::get('/search', [ProductUserController::class, 'search'])
    ->name('customer.search');

Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

    Route::get('/contacts/data', [AdminContactController::class, 'data'])
    ->name('contacts.data');


    });

/*
|--------------------------------------------------------------------------
| PROFILE (ALL LOGGED USERS)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
