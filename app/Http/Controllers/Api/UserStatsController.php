<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserStatsService;

class UserStatsController extends Controller
{
    public function stats(UserStatsService $service)
    {
        $this->authorize('customerDashboard',User::class);

        $stats = $service->stats(auth()->id());
        return response()->json(['message' => 'User stats retrieved successfully', 'data' => $stats], 200);
    }
}
