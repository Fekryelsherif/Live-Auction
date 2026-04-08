<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Services\PaymentServiceInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller
{

    protected $service;

    public function __construct(
    PaymentServiceInterface $service
    ){
       $this->service=$service;
    }

    public function createDeposit(Request $request)
    {

        $validated= $request->validate([
        'amount'=>'required|numeric|min:10',
        'payment_method'=>'required|in:card,wallet'
        ]);

        $deposit=$this->service
        ->createDeposit($request->user(),
        $validated);

        return response()->json([
        'message'=>'تم الإيداع بنجاح',
        'data'=>$deposit
        ],200);

    }

    // public function withdraw(Request $request)
    // {

    //     $request->validate([
    //     'amount'=>'required|numeric|min:10'
    //     ]);

    //     $withdraw=$this->service
    //     ->withdraw($request->user(),
    //     $request->amount);

    //     return response()->json([
    //     'message'=>'تم السحب بنجاح',
    //     'data'=>$withdraw
    //     ],200);

    // }

    public function holdBid(Request $request)
    {

        $request->validate([
        'amount'=>'required|numeric|min:10'
        ]);

        $hold = $this->service
        ->holdBid($request->user(),
        $request->amount);

        return response()->json([
        'message'=>'تم الحفظ بنجاح',
        'data'=>$hold
        ],200);

    }

    public function refund(Request $request)
    {

        $request->validate([
        'amount'=>'required|numeric|min:10'
        ]);

        $refund=$this->service
        ->refund($request->user(),
        $request->amount);

        return response()->json([
        'message'=>'تم الإرجاع بنجاح',
        'data'=>$refund
        ],200);

    }

    public function transfer(Request $request)
    {

        $request->validate([
        'receiver_id'=>'required|exists:users,id',
        'amount'=>'required|numeric|min:10'
        ]);

        $transfer=$this->service
        ->transfer($request->user()->id,
        $request->receiver_id,
        $request->amount);

        if($transfer){
            return response()->json([
            'message'=>'تم التحويل بنجاح',
            'data'=>$transfer
            ],200);
        }else{
            return response()->json([
            'message'=>'فشل التحويل',
            'data'=>$transfer
            ],400);
        }
    }

}
