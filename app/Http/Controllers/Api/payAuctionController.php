<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Services\PayAuctionServiceInterface;
use App\Http\Controllers\Controller;
use App\Models\Auction;
use Illuminate\Http\Request;
use RuntimeException;
class payAuctionController extends Controller
{
    protected $payauctionService;
    public function __construct(PayAuctionServiceInterface $payauctionService)
    {
        $this->payauctionService=$payauctionService;
    }
   public function payAuction($id, Request $request)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:card,wallet',
        ]);

        $auction = Auction::findOrFail($id);

        $this->authorize('pay', $auction);

        try {
            $payment = $this->payauctionService->payAuction(
                $id,
                auth()->id(),
                $validated['payment_method']
            );
        } catch (RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'setup_required' => true,
            ], 503);
        }

        return response()->json([
            'message' => 'تم دفع المزاد بنجاح',
            'data' => $payment
        ], 200);
    }
}
