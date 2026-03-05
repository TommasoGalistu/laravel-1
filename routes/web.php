<?php

use App\Http\Controllers\TaskController;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hello', function () {
    return 'hello';
})->name('hello');

Route::get('/hallo', function (){
    return redirect()->route('hello');
});

Route::get('/greet/{name}', function($name){
    return $name;
});

Route::fallback(function(){
    return '404 tommy';
});


Route::get('/tasks', [TaskController::class, 'index']);
Route::post('/tasks', [TaskController::class, 'store'])->name('task.store');
Route::put('/tasks/{id}', [TaskController::class, 'update']);
Route::delete('/tasks/{task}', [TaskController::class, 'delete']);
Route::get('/prove', [TaskController::class, 'vediCancellati']);
// Route::get('/tasks', function(){

// });

Route::view('/task/create', 'create')->name('task.create');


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
