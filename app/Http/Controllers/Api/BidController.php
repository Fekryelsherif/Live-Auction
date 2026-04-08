<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Services\BidServiceInterface;
use App\Http\Controllers\Controller;
use App\Models\Auction;
use Illuminate\Http\Request;

class BidController extends Controller
{

    protected $service;

    public function __construct(BidServiceInterface $service)
    {
        $this->service=$service;
        }

        public function addBid(Request $request)
        {

        $request->validate([
            'auction_id'=>'required',
            'amount'=>'required|numeric|min:1'
        ]);

        $bid=$this->service->placeBid(
            $request->user()->id,
            $request->auction_id,
            $request->amount
        );

        return response()->json([
            'message'=>'تم الحفظ المزايدة بنجاح',
            'data'=>$bid
        ],200);

    }

    public function displayBids($auctionId)
    {
        $auction=Auction::findOrFail($auctionId);
        $this->authorize('view', $auction);
        $bids=$this->service->getBids($auctionId);

        return response()->json([
           'message'=>'تم عرض المزايدات بنجاح',
           'data'=>$bids

       ],200);
    }

    public function userBids($auctionId)
{
    $userId = auth()->id();

    $auction = Auction::findOrFail($auctionId);

    $this->authorize('update', $auction);

    $bids = $this->service->getUserBids($userId, $auctionId);

    return response()->json([
        'message' => 'تم عرض مزايدات المستخدمين بنجاح',
        'data' => $bids
    ], 200);
}

    public function userParticipatedAuctions()
{
    $userId = auth()->id();

    $auctions = $this->service->getUserParticipatedAuctions($userId);

    return response()->json([
        'message' => 'تم عرض المزادات التي شاركت فيها بنجاح',
        'data' => $auctions
    ], 200);

}

}