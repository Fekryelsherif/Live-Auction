<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\AdminDashboardController;
use App\Http\Controllers\Api\AuctionController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BidController;
use App\Http\Controllers\Api\CustomerManagementController;
use App\Http\Controllers\Api\LeaderboardController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\payAuctionController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PaymentWebhookController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\UserStatsController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\WatchlistController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;












/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class,'register']);
    Route::post('/login', [AuthController::class,'login']);

    Route::middleware('auth:sanctum')->group(function(){
        Route::get('/me', [AuthController::class,'me']);
        Route::post('/logout', [AuthController::class,'logout']);
        Route::post('/refresh-token', [AuthController::class,'refresh_token']);

    });

});

Route::middleware('auth:sanctum')->group(function(){

    // Route::get('/wallet-balance', [WalletController::class,'balance']);
    // Route::post('/wallet/deposit', [WalletController::class,'deposit']);
    // Route::post('/wallet/withdraw', [WalletController::class,'withdraw']);
    // Route::post('/wallet/transfer', [WalletController::class,'transfer']);

    Route::get('/wallet/transactions', [WalletController::class,'transactions']);
    Route::get('/wallet-get', [WalletController::class,'getWallet']);
    Route::post('/wallet', [WalletController::class,'create']);
    Route::delete('/wallet', [WalletController::class,'delete']);
    Route::put('/wallet', [WalletController::class,'update']);
});

Route::prefix('/payments')->middleware('auth:sanctum')->group(function(){
    Route::post('/deposit',[PaymentController::class,'createDeposit']);
    //Route::post('/withdraw', [PaymentController::class,'withdraw']);
    Route::post('/transfer', [PaymentController::class,'transfer']);
    //Route::post('/hold-bid', [PaymentController::class,'holdBid']);
    //Route::post('/refund', [PaymentController::class,'refund']);
});


Route::post('/payments/webhook',[PaymentWebhookController::class,'Webhook']);


Route::prefix('auctions')->middleware('auth:sanctum')->group(function () {

    Route::get('/search', [AuctionController::class, 'search']);
    Route::get('/filter', [AuctionController::class, 'filter']);
    Route::get('/active', [AuctionController::class, 'active']);
    Route::get('/upcoming', [AuctionController::class, 'upcoming']);
    Route::get('/closed', [AuctionController::class, 'closed']);
    Route::get('/reposted', [AuctionController::class, 'reposted']);
    Route::get('/paid', [AuctionController::class, 'paid']);

    Route::post('/join/{id}', [AuctionController::class, 'join']);

    Route::get('/', [AuctionController::class, 'index']);
    Route::post('/', [AuctionController::class, 'store']);

    Route::get('/{id}', [AuctionController::class, 'show']);
    Route::post('/{id}', [AuctionController::class, 'update']);
    Route::delete('/{id}', [AuctionController::class, 'destroy']);

});

Route::middleware('auth:sanctum')->group(function(){

    Route::post('/watchlist',[WatchlistController::class,'store']);
    Route::delete('/watchlist',[WatchlistController::class,'destroy']);
    Route::get('/watchlist',[WatchlistController::class,'index']);

});

Route::middleware('auth:sanctum')->group(function(){

    Route::post('/bids',[BidController::class,'addBid']);
    Route::get('/auctions/{id}/bids',[BidController::class,'displayBids']);
    Route::get('/auctions/{auctionId}/user-bids', [BidController::class, 'userBids']);
    Route::get('/user/participated-auctions', [BidController::class, 'userParticipatedAuctions']);


});



Route::middleware('auth:sanctum')->group(function(){

    Route::post('/auctions/{id}/pay',[payAuctionController::class,'payAuction']);
});

// statistics

Route::middleware(['auth:sanctum'])->group(function(){


    Route::get('/leaderboard',[LeaderboardController::class,'index']);

    Route::get('/admin/dashboard',[AdminDashboardController::class,'index']);

    Route::get('/user-stats',[UserStatsController::class,'stats']);

});


Route::middleware(['auth:sanctum'])->group(function(){

  Route::post('/admin/users',[CustomerManagementController::class,'store']);
  Route::get('/admin/users',[CustomerManagementController::class,'index']);
  Route::get('/admin/users/{id}',[CustomerManagementController::class,'show']);
  Route::post('/admin/users/{id}',[CustomerManagementController::class,'update']);
  Route::delete('/admin/users/{id}',[CustomerManagementController::class,'destroy']);

});

Route::middleware('auth:sanctum')->prefix('notifications')->group(function(){

    Route::get('/', [NotificationController::class,'index']);

    Route::get('/unread', [NotificationController::class,'unread']);

    Route::post('/{id}/read', [NotificationController::class,'mark']);

    Route::post('/read-all', [NotificationController::class,'markAll']);

    Route::delete('/{id}', [NotificationController::class,'destroy']);

});

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/profile',[ProfileController::class,'me']);
    Route::post('/profile',[ProfileController::class,'update']);
    Route::post('/profile/change-password',[ProfileController::class,'changePassword']);
});