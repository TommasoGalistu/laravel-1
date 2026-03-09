<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Buyer\BuyerController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\Seller\SellerController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\Transaction\TransactionController;
use App\Http\Controllers\User\UserController;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:sanctum')->group(function (){
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::resource('user', UserController::class);

    Route::resource('tasks', TaskController::class);
    Route::resource('buyer', BuyerController::class);
    Route::resource('category', CategoryController::class);
    Route::resource('product', ProductController::class);
    Route::resource('seller', SellerController::class);
    Route::resource('transaction', TransactionController::class);





    Route::get('/prove', [TaskController::class, 'prove']);
});
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::fallback(function(){
    return '404 tommy';
});



// Route::get('/tasks', function(){

// });




// Route::view('/task/create', 'create')->name('task.create');
    // /task/create è l'url che inserisce l'utente
    // create è la pagina blade che va a ricercare
    // name è l'url che viene passato ovunque così cambi solo quello e non il path
// Task::latest()->get();
// Task::latest()->where('completed', true)->get();
// User::where('name', 'Test User')->value('email');
// User::find(2);
// User::pluck('name'); restituisce solo i nomi di tutte le righe
// User::pluck('valore','key');
// User::chunk(100, function ($users) {});
// User::where('is_verified', false)->chunkById(100, function ($users) {});
// User::lazy();
// Illuminate\Support\Facades\DB;

// PRIORITARIO
// integrare sanctum/csrf-cookie per provare il login e il passaggio corretto nel middleware
