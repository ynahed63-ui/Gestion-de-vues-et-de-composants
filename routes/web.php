<?php

use App\Http\Controllers\contollerTps;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

 /*Route::get('/', function () {
    return view('welcome');
});*/

Route::get('/products' , [ProductController::class,"index"])
    ->name("products");

Route::get('/',function(){
    return view("home");
    })->name("home");   
     
Route::get('/about',function(){
    return view("about");
    })->name("about");    