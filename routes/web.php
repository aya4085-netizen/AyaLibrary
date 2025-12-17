<?php
use App\Http\Controllers\Admin\bookController;
use App\Http\Controllers\Admin\CategoryController;

use App\Http\Controllers\Admin\classificationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\typeController;
use App\Http\Controllers\Auth\authController;
use App\Http\Controllers\homeController;
use App\Http\Controllers\User\cartController;
use App\Http\Controllers\User\userbookController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });





// Route::get('/', function () {
//     return view('welcome');
// });



// Route::get('/', [homeController::class,'index'])->name('home');
// Route::get('about', [homeController::class,'about'])->name('about');
// Route::get('contact', [homeController::class,'contact'])->name('contact');
// Route::post('logout', [authController::class, 'logout'])->name('logout');


// Route::middleware('guest:web')->group(function () {
//      Route::get('user/register', [authController::class, 'register'])->name('user.register');
//      Route::post('user/register', [authController::class, 'userCheckregister'])->name('user.register.submit');
//      Route::get('/login', [authController::class, 'userinLogin'])->name('user.login');
//      Route::post('user/login', [authController::class, 'userCheckLogin'])->name('user.login.submit');

// });

// Route::middleware('auth:web')->prefix('user')->name('user.')->group(function () {

  
//     Route::get('books', [userbookController::class , 'index'])->name('user.books.index');
//     Route::get('books/search', [userbookController::class , 'search'])->name('user.books.search');

//     // Cart
//     Route::get('cart', [cartController::class, 'index'])->name('cart.index');
//     Route::post('cart/store', [cartController::class, 'store'])->name('cart.store');
//     Route::post('cart/update', [cartController::class, 'update'])->name('cart.update');
//     Route::post('cart/remove', [cartController::class, 'remove'])->name('cart.remove');
//     Route::delete('cart/destroy', [cartController::class, 'destroy'])->name('cart.destroy');
// });

    

//     Route::middleware('guest:admin')->group(function () {
//         Route::get('adminLogin', [authController::class,'adminLogin'])->name('admin.login');
//         Route::post('adminCheckLogin', [authController::class,'adminCheckLogin'])->name('admin.CheckLogin');
// });




//     Route::middleware('auth:admin')->group(function () {

//     Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

//     Route::resource('classification', classificationController::class)->names([
//         'index'=>'classification.index',
//         'create'=>'classification.create',
//         'show'=>'classification.show',
//         'edit'=>'classification.edit',
//         'store'=>'classification.store',
//         'update'=>'classification.update',
//         'destroy'=>'classification.destroy',
//     ]);

//     Route::resource('category', CategoryController::class)->names([
//         'index'=>'category.index',
//         'create'=>'category.create',
//         'show'=>'category.show',
//         'edit'=>'category.edit',
//         'store'=>'category.store',
//         'update'=>'category.update',
//         'destroy'=>'category.destroy',
//     ]);

//     Route::resource('type', typeController::class)->names([
//         'index'=>'type.index',
//         'create'=>'type.create',
//         'show'=>'type.show',
//         'edit'=>'type.edit',
//         'store'=>'type.store',
//         'update'=>'type.update',
//         'destroy'=>'type.destroy',
//     ]);

//     Route::resource('book', bookController::class)->names([
//         'index'=>'book.index',
//         'create'=>'book.create',
//         'show'=>'book.show',
//         'edit'=>'book.edit',
//         'store'=>'book.store',
//         'update'=>'book.update',
//         'destroy'=>'book.destroy',
//     ]);
// });


Route::get('cart', [cartController::class, 'index'])->name('cart.index');
Route::post('/store', [cartController::class, 'store'])->name('cart.store');
Route::post('/update', [cartController::class, 'update'])->name('cart.update');
Route::post('/remove', [cartController::class, 'remove'])->name('cart.remove');
Route::delete('/destroy', [cartController::class, 'destroy'])->name('cart.destroy');
Route::resource('classification',classificationController::class)->names([
    'index'=>'classification.index',
    'create'=>'classification.create',
    'show'=>'classification.show',
    'edit'=>'classification.edit',
    'store'=>'classification.store',
    'update'=>'classification.update',
    'destory'=>'classification.destory',

]);



Route::resource('category', CategoryController::class)->names([
    'index'=>'category.index',
    'create'=>'category.create',
    'show'=>'category.show',
    'edit'=>'category.edit',
    'store'=>'category.store',
    'update'=>'category.update',
    'destory'=>'category.destory',

]);


Route::resource('type', typeController::class , [
    'index'=>'type.index',
    'create'=>'type.create',
    'show'=>'type.show',
    'edit'=>'type.edit',
    'store'=>'type.store',
    'update'=>'type.update',
    'destory'=>'type.destory',
]);


Route::resource('book', bookController::class,[
    'index'=>'book.index',
    'create'=>'book.create',
    'show'=>'book.show',
    'edit'=>'book.edit',
    'store'=>'book.store',
    'update'=>'book.update',
    'destory'=>'book.destory',


]);

Route::get('user/books', [userbookController::class , 'index'])->name('user.books.index');
Route::get('user/books/search', [userbookController::class , 'search'])->name('user.books.search');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
Route::get('adminLogin', [authController::class,'adminLogin'])->name('admin.login');
Route::post('adminCheckLogin', [authController::class,'adminCheckLogin'])->name('admin.CheckLogin');
Route::get('/', [homeController::class,'index'])->name('home');
Route::get('about', [homeController::class,'about'])->name('about');
Route::get('contact', [homeController::class,'contact'])->name('contact');
Route::post('logout', [authController::class, 'logout'])->name('logout');

Route::get('user/register', [authController::class, 'register'])->name('user.register');
Route::post('user/register', [authController::class, 'userCheckregister'])->name('user.register.submit');


Route::get('user/login', [authController::class, 'userinLogin'])->name('user.login');
Route::post('user/login', [authController::class, 'userCheckLogin'])->name('user.login.submit');
