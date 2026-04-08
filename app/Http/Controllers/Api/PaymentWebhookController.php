<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Services\PaymentServiceInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{

    protected $service;

    public function __construct(PaymentServiceInterface $service)
    {
      $this->service=$service;
    }

    public function webhook(Request $request)
   {
    $webhook=$this->service->webhook($request->all());

    return response()->json(['status' => 'ok',
        'message' => 'تم استلام الويب هوك بنجاح',
        'data' => $webhook
    ], 200);
   }

}
