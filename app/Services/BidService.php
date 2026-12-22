<?php

namespace App\Services;

use App\Contracts\Repositories\AuctionRepositoryInterface;
use App\Contracts\Repositories\BidRepositoryInterface;
use App\Contracts\Services\BidServiceInterface;
use App\Contracts\Services\PaymentServiceInterface;
use App\Contracts\Services\WalletServiceInterface;
use App\Events\AuctionExtendedEvent;
use App\Events\BidPlacedEvent;
use App\Models\Auction;
use App\Models\AuctionParticipant;
use Exception;
use Illuminate\Support\Facades\DB;

class BidService implements BidServiceInterface
{

    protected $bidRepo;
    protected $auctionRepo;
    protected $walletService;
    protected $paymentService;

    public function __construct(
        BidRepositoryInterface $bidRepo,
        AuctionRepositoryInterface $auctionRepo,
        WalletServiceInterface $walletService,
        PaymentServiceInterface $paymentService,
    ){
        $this->bidRepo=$bidRepo;
        $this->auctionRepo=$auctionRepo;
        $this->walletService=$walletService;
        $this->paymentService=$paymentService;
    }


    public function placeBid($userId,$auctionId,$amount)
    {

        return DB::transaction(function() use($userId,$auctionId,$amount){

            $joined = AuctionParticipant::where([
            'user_id'=>$userId,
            'auction_id'=>$auctionId
            ])->exists();

            if(!$joined){
            throw new Exception('يجب عليك الانضمام للمزايدة اولا');
            }
           //  lock auction row
            $auction = Auction::where('id',$auctionId)
            ->lockForUpdate()
            ->firstOrFail();

            // Auction must be open and inside its bidding window.
            if (!in_array($auction->status, ['active', 'reposted'], true)) {
               throw new Exception('لا يمكن المزايدة لانها غير نشطة');
            }

            $now = now();
            if ($auction->start_time && $now->lt($auction->start_time)) {
               throw new Exception('لم يبدأ المزاد بعد');
            }

            if (!$auction->end_time || $now->gte($auction->end_time)) {
               throw new Exception('انتهى وقت المزايدة');
            }

            if($amount <= $auction->current_price){
               throw new Exception('يجب أن يكون العرض أعلى من السعر الحالي');
            }

            $bid = $this->bidRepo->createOrUpdate($userId,$auctionId,$amount);

            $auction->update([
            'current_price'=>$amount,
            'highest_bidder_id'=>$userId
            ]);

            // Anti-sniping: extend only while the auction is still open.
            $remaining = $now->diffInSeconds($auction->end_time, false);

            if($remaining > 0 && $remaining <= 30){

            $auction->update([
            'end_time'=>$now->copy()->addSeconds(60),
            'payment_deadline'=>$now->copy()->addSeconds(60)->addDays(7),
            ]);

            event(new AuctionExtendedEvent($auction));

            }
            event(new BidPlacedEvent($auction,$bid,$userId));

            return $bid;

            });

    }

    public function getBids($auctionId)
    {
       return $this->bidRepo->getAuctionBids($auctionId);
    }

    public function getUserBids($userId, $auctionId)
    {
       return $this->bidRepo->getUserBids($userId,$auctionId);

    }

    public function getUserParticipatedAuctions($userId)
    {
        return $this->bidRepo->getUserParticipatedAuctions($userId);
    }

}