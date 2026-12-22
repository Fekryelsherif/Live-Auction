<?php

namespace App\Services;

use App\Contracts\Repositories\AuctionRepositoryInterface;
use App\Contracts\Services\AuctionServiceInterface;
use App\Contracts\Services\PaymentServiceInterface;
use App\Events\AuctionDeleted;
use App\Events\AuctionJoined;
use App\Models\Auction;
use App\Models\AuctionParticipant;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;

class AuctionService implements AuctionServiceInterface
{

    protected $repo;
    protected $paymentService;

    public function __construct(AuctionRepositoryInterface $repo,PaymentServiceInterface $paymentService)
    {
       $this->repo=$repo;
       $this->paymentService=$paymentService;
    }

    public function list()
    {
       return $this->repo->paginate();
    }

    public function show($id)
    {
       return $this->repo->find($id);
    }

    public function store(array $data)
{
    return DB::transaction(function () use ($data) {

        $data['current_price'] = $data['start_price'];
        $data['entry_fee'] = $data['start_price'] * 0.25;

        if (isset($data['image']) && $data['image'] instanceof \Illuminate\Http\UploadedFile) {
            $data['image'] = $data['image']->store('auctions', 'public');
        } else {
            unset($data['image']);
        }

        $data['payment_deadline'] = Carbon::parse($data['end_time'])->addDays(7);

        $data['status'] = Carbon::parse($data['start_time'])->isFuture() ? 'pending' : 'active';

        $data['created_by'] = auth()->id() ?? config('app.admin_id');

        $auction = $this->repo->create($data);

        return $auction->fresh();
    });
}

    public function update($id,array $data)
    {
        if(isset($data['end_time'])) {
          $data['payment_deadline'] = Carbon::parse($data['end_time'])->addDays(7);
        }

        if(isset($data['start_price'])){
            $data['entry_fee'] = $data['start_price'] * 0.25;
            $data['current_price']=$data['start_price'];
        }

       return $this->repo->update($id,$data);
    }

    public function delete($id)
{
    return DB::transaction(function () use ($id) {

        $auction = Auction::findOrFail($id);

        $participants = AuctionParticipant::where('auction_id', $id)->get();

        foreach ($participants as $participant) {

            if ($participant->user_id == config('app.admin_id')) {
                continue;
            }

            if ($participant->paid_entry_fee > 0) {

                $this->paymentService->transfer(
                    config('app.admin_id'),
                    $participant->user_id,
                    $participant->paid_entry_fee
                );
            }

            event(new AuctionDeleted($participant->user, $auction));
        }

        AuctionParticipant::where('auction_id', $id)->delete();

        return $this->repo->delete($id);
    });
}

    public function active()
    {
       return $this->repo->active();
    }

    public function upcoming()
    {
       return $this->repo->upcoming();
    }

    public function closed()
    {
       return $this->repo->closed();
    }

    public function reposted()
    {
    return $this->repo->reposted();
    }

    public function paid()
    {
    return $this->repo->paid();
    }


    public function search($query)
    {
       return $this->repo->search($query);
    }

    public function filter($filters)
    {
    return $this->repo->filter($filters);
    }

    public function joinAuction($auctionId,$user)
        {

        return DB::transaction(function() use($auctionId,$user){

            $auction = Auction::lockForUpdate()->findOrFail($auctionId);

            if (!in_array($auction->status, ['active', 'reposted'], true)) {
              throw new Exception('لا يمكن الانضمام لان المزاد غير نشط');
            }

            $now = now();
            if ($auction->start_time && $now->lt($auction->start_time)) {
              throw new Exception('لم يبدأ المزاد بعد');
            }

            if (!$auction->end_time || $now->gte($auction->end_time)) {
              throw new Exception('انتهى وقت الانضمام للمزاد');
            }

            // check already joined
            $exists = AuctionParticipant::where([
                'user_id'=>$user->id,
                'auction_id'=>$auctionId
            ])->exists();

            if($exists){
              throw new Exception('لقد قمت بالانضمام بالفعل');
            }

            //  دفع 25%
            $this->paymentService->transfer(
                $user->id,
                config('app.admin_id'),
                $auction->entry_fee
            );

            // save participant
            AuctionParticipant::create([
                'user_id'=>$user->id,
                'auction_id'=>$auctionId,
                'paid_entry_fee'=>$auction->entry_fee
            ]);

            // event

            event(new AuctionJoined($user,$auction));

            return true;

      });
    }

}
