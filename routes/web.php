<?php

use App\Http\Controllers\DemoAuctionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/demo/auction', DemoAuctionController::class)->name('demo.auction');
Route::get('/demo/payment-return', DemoAuctionController::class)->name('demo.payment-return');
