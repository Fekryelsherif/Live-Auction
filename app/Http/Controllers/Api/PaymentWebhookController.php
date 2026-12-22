<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Services\PaymentServiceInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function __construct(private PaymentServiceInterface $service)
    {
    }

    public function webhook(Request $request)
    {
        $result = $this->service->webhook(
            $request->all(),
            $request->query('hmac')
        );

        return response()->json([
            'status' => $result['status'],
        ], $result['http_status']);
    }
}
