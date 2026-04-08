<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Services\AnalyticsServiceInterface;
use App\Http\Controllers\Controller;
use App\Models\User;

class AdminDashboardController extends Controller
{

    public function index(AnalyticsServiceInterface $service)
    {
        $this->authorize('adminDashboard', User::class);
        $dashboard=$service->dashboard();
         return  response()->json(['message'=>'بيانات لوحة التحكم',
            'data'=>$dashboard
        ],200);
    }

}
