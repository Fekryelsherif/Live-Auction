<?php

namespace Tests\Integration;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

use App\Models\User;
use App\Models\Auction;
use App\Models\AuctionParticipant;
use App\Services\BidService;
use App\Services\PayAuctionService;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;

class FullAuctionFlowTest extends TestCase
{
 use RefreshDatabase;

 public function test_full_flow()
 {

  Event::fake();
  Notification::fake();

  $user1 = User::factory()->create();
  $user2 = User::factory()->create();

  $auction = Auction::factory()->create([
   'status'=>'active',
   'entry_fee'=>50,
   'current_price'=>100
  ]);

  // join
  AuctionParticipant::create([
   'user_id'=>$user1->id,
   'auction_id'=>$auction->id,
   'paid_entry_fee'=>50
  ]);

  AuctionParticipant::create([
   'user_id'=>$user2->id,
   'auction_id'=>$auction->id,
   'paid_entry_fee'=>50
  ]);

  // bids
  app(BidService::class)->placeBid($user1->id,$auction->id,200);
  app(BidService::class)->placeBid($user2->id,$auction->id,300);

  Event::assertDispatched(\App\Events\BidPlacedEvent::class);

  // close auction
  $auction->update([
   'status'=>'closed',
   'winner_id'=>$user2->id
  ]);

  // pay
  app(PayAuctionService::class)->payAuction($auction->id,$user2->id);

  $this->assertDatabaseHas('auctions',[
   'id'=>$auction->id,
   'payment_status'=>'paid'
  ]);

  // refund entry fee automatically by schedule command
  $this->assertDatabaseHas('auction_participants',[
   'user_id'=>$user1->id,
   'auction_id'=>$auction->id,
   'paid_entry_fee'=>0
  ]);

  //if user2 not paid throw the time , entry_fee for user1 will be revaled

  $this->assertDatabaseHas('auction_participants',[
   'user_id'=>$user1->id,
   'auction_id'=>$auction->id,
   'paid_entry_fee'=>50
  ]);

 }
}
