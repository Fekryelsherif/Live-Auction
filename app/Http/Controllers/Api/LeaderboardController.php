<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Services\LeaderboardServiceInterface;
use App\Http\Controllers\Controller;

class LeaderboardController extends Controller
{

 protected $service;

 public function __construct(LeaderboardServiceInterface $service)
 {
    $this->service=$service;
 }

 public function index()
 {
    //$this->authorize('adminDashboard',User::class);
    $customer = [
        'top_winners'=>$this->service->topWinners(),
        'top_bidders'=>$this->service->topBidders(),
        'top_spenders'=>$this->service->topSpenders()
    ];

    return response()->json([
           'message' => 'قائمة المتصدرين',
           'data' => $customer
       ], 200);
 }

}
