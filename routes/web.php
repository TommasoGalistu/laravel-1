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

