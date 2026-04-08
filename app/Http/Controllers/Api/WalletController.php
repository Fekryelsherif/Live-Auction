<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Services\WalletServiceInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WalletController extends Controller
{

    protected $walletService;

    public function __construct(WalletServiceInterface $walletService)
    {
        $this->walletService = $walletService;
    }

    // public function balance(Request $request)
    // {
    //     $wallet = $this->walletService
    //         ->getWallet($request->user()->id);

    //     return response()->json([
    //         'message' => 'بيانات المحفظة',
    //         'data' => $wallet
    //     ], 200);
    // }

    // public function deposit(Request $request)
    // {

    //     $request->validate([
    //         'amount' => 'required|numeric|min:1'
    //     ]);

    //     $wallet = $this->walletService->deposit(
    //         $request->user()->id,
    //         $request->amount
    //     );

    //     return response()->json([
    //         'message' => 'تم الإيداع بنجاح',
    //         'data' => $wallet
    //     ], 200);

    // }

    // public function withdraw(Request $request)
    // {

    //     $request->validate([
    //         'amount' => 'required|numeric|min:1'
    //     ]);

    //     $wallet = $this->walletService->withdraw(
    //         $request->user()->id,
    //         $request->amount
    //     );

    //     return response()->json([
    //         'message' => 'تم السحب بنجاح',
    //         'data' => $wallet
    //     ], 200);

    // }

    // public function transfer(Request $request)
    // {

    //     $request->validate([
    //         'receiver_id' => 'required|exists:users,id',
    //         'amount' => 'required|numeric|min:1'
    //     ]);

    //     $wallet = $this->walletService->transfer(
    //         $request->user()->id,
    //         $request->receiver_id,
    //         $request->amount
    //     );

    //     return response()->json([
    //         'message' => 'تم التحويل بنجاح',
    //         'data' => $wallet
    //     ], 200);

    // }

    public function transactions(Request $request)
    {

        $transactions = $this->walletService
            ->transactions($request->user()->id);

        return response()->json([
            'message' => 'بيانات المعاملات',
            'data' => $transactions
             ], 200);

    }

    public function getWallet(Request $request)
    {
        $wallet = $this->walletService
            ->getWallet($request->user()->id);

        return response()->json([
            'message' => 'بيانات المحفظة',
            'data' => $wallet
        ], 200);
    }

    public function create(Request $request)
    {
        $user_id=$request->user()->id;
        $wallet = $this->walletService->create([
            'user_id' => $user_id,
        ]);

        return response()->json([
            'message' => 'تم الإنشاء بنجاح',
            'data' => $wallet ],
        200);
    }

    public function delete(Request $request)
    {
        $wallet = $this->walletService->destroy($request->user()->id);

        return response()->json([
            'message' => 'تم الحذف بنجاح'
        ], 200);
    }

    public function update(Request $request)
    {
        $user_id=$request->user()->id;
        $wallet = $this->walletService->update($user_id,[
            'balance' => $request->balance
        ]);

        return response()->json([
            'message' => 'تم التحديث بنجاح',
            'data' => $wallet
        ], 200);
    }
}
